<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Http\Middleware\SetQuizVariant;
use App\Livewire\NewAttempt;
use App\Models\AttemptDraft;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Tests\TestCase;

class AttemptNavigationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Quiz $quiz;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->user = User::factory()->create();
        $this->quiz = $this->makeQuiz();
    }

    // --- The "Next skipped a question" race -------------------------------------------------

    public function test_go_to_is_idempotent(): void
    {
        $this->attempt()
            ->call('goTo', 2)
            ->call('goTo', 2)
            ->assertSet('questionNumber', 2);
    }

    public function test_two_queued_next_clicks_from_the_same_render_cannot_skip_a_question(): void
    {
        // Both clicks come from the page rendered on question 1, so both carry goTo(2).
        $component = $this->attempt();
        $component->assertSeeHtml('wire:click="goTo(2)"');

        $component->call('goTo', 2)->call('goTo', 2)
            ->assertSet('questionNumber', 2)
            ->assertSeeHtml('wire:click="goTo(3)"');
    }

    public function test_go_to_clamps_to_the_quiz(): void
    {
        $this->attempt()
            ->call('goTo', 99)->assertSet('questionNumber', 3)
            ->call('goTo', -4)->assertSet('questionNumber', 1);
    }

    public function test_navigation_saves_position_and_dispatches_focus_event(): void
    {
        $this->attempt()
            ->call('goTo', 3)
            ->assertDispatched('question-changed');

        $this->assertSame(2, AttemptDraft::query()->sole()->current_question);
    }

    // --- Per-question URL (?q=) -------------------------------------------------------------

    public function test_question_comes_from_the_url(): void
    {
        Livewire::withQueryParams(['q' => 3])->actingAs($this->user)
            ->test(NewAttempt::class, ['quiz_id' => $this->quiz->id])
            ->assertSet('questionNumber', 3)
            ->assertSee('Third question');
    }

    public function test_invalid_url_values_are_clamped(): void
    {
        foreach (['999' => 3, '0' => 1, 'abc' => 1] as $q => $expected) {
            Livewire::withQueryParams(['q' => $q])->actingAs($this->user)
                ->test(NewAttempt::class, ['quiz_id' => $this->quiz->id])
                ->assertSet('questionNumber', $expected);
        }
    }

    public function test_tampered_question_number_is_clamped_on_update(): void
    {
        $this->attempt()
            ->set('questionNumber', 50)
            ->assertSet('questionNumber', 3);
    }

    public function test_draft_position_is_used_without_url_and_url_wins_with_it(): void
    {
        AttemptDraft::create([
            'user_id' => $this->user->id, 'quiz_id' => $this->quiz->id,
            'answers' => [], 'current_question' => 2, 'started_at' => now()->subMinutes(5),
        ]);

        $this->attempt()->assertSet('questionNumber', 3);

        Livewire::withQueryParams(['q' => 1])->actingAs($this->user)
            ->test(NewAttempt::class, ['quiz_id' => $this->quiz->id])
            ->assertSet('questionNumber', 1);
    }

    // --- Native form controls bound with wire:model -----------------------------------------

    public function test_radio_binding_stores_an_int_and_autosaves(): void
    {
        [$single] = $this->quiz->questions;
        $option = $single->options->first();

        $this->attempt()->set("answers.{$single->id}", (string) $option->id)
            ->assertSet("answers.{$single->id}", $option->id);

        $this->assertSame($option->id, AttemptDraft::query()->sole()->answers[$single->id]);
    }

    public function test_whole_array_update_from_the_livewire_4_client_is_validated_and_saved(): void
    {
        [$single, $multi] = $this->quiz->questions;
        $option = $single->options->first();

        $this->attempt()
            ->set('answers', [$single->id => (string) $option->id, $multi->id => [], 99999 => '1'])
            ->assertSet("answers.{$single->id}", $option->id)
            ->assertNotSet('answers.99999', '1');

        $this->assertSame($option->id, AttemptDraft::query()->sole()->answers[$single->id]);
    }

    public function test_options_from_another_question_are_rejected(): void
    {
        [$single, $multi] = $this->quiz->questions;

        $this->attempt()
            ->set("answers.{$single->id}", (string) $multi->options->first()->id)
            ->assertSet("answers.{$single->id}", null);
    }

    public function test_checkbox_binding_enforces_the_selection_limit(): void
    {
        $multi = $this->quiz->questions[1]; // two correct options => at most two selections
        $ids = $multi->options->pluck('id')->map(fn ($id) => (string) $id)->all();

        $this->attempt()
            ->assertSet("answers.{$multi->id}", [])
            ->set("answers.{$multi->id}", $ids)
            ->assertSet("answers.{$multi->id}", array_map('intval', array_slice($ids, 0, 2)));
    }

    // --- Markup: every design renders the accessible structure ------------------------------

    public function test_every_design_renders_fieldset_native_inputs_and_navigation(): void
    {
        $variants = collect(range(1, SetQuizVariant::MAX))
            ->filter(fn ($v) => View::exists("variants.v{$v}.attempt"))
            ->prepend(null); // the original design

        foreach ($variants as $variant) {
            View::share('quizVariant', $variant);
            $label = $variant ? "design {$variant}" : 'original design';

            $html = Livewire::withQueryParams(['q' => 2])->actingAs($this->user)
                ->test(NewAttempt::class, ['quiz_id' => $this->quiz->id])
                ->html();

            $multi = $this->quiz->questions[1];
            $this->assertStringContainsString('<fieldset class="qa-fieldset" aria-labelledby="qa-question"', $html, $label);
            $this->assertStringContainsString('id="qa-question" data-question-heading tabindex="-1"', $html, $label);
            $this->assertSame(4, substr_count($html, 'type="checkbox"'), "{$label}: one checkbox per option");
            $this->assertStringContainsString('wire:model.live="answers.'.$multi->id.'"', $html, $label);
            $this->assertStringContainsString('data-option-key="1"', $html, $label);
            $this->assertStringContainsString('wire:click="goTo(1)"', $html, "{$label}: absolute Back");
            $this->assertStringContainsString('wire:click="goTo(3)"', $html, "{$label}: absolute Next");
            $this->assertStringContainsString('wire:loading.attr="disabled"', $html, $label);
            $this->assertStringContainsString('0 / 3 answered', $html, $label);
            $this->assertStringContainsString('id="qa-confirm"', $html, "{$label}: submit confirmation");
            $this->assertStringNotContainsString('wire:poll', $html, "{$label}: no per-second polling");
        }

        View::share('quizVariant', null);
    }

    public function test_every_design_has_the_question_navigator(): void
    {
        $first = $this->quiz->questions->first();
        $variants = collect(range(1, SetQuizVariant::MAX))
            ->filter(fn ($v) => View::exists("variants.v{$v}.attempt"))
            ->prepend(null);

        foreach ($variants as $variant) {
            View::share('quizVariant', $variant);

            $this->attempt()
                ->set("answers.{$first->id}", (string) $first->options->first()->id)
                ->call('goTo', 2)
                ->assertSeeHtml('class="qa-shell" data-design="'.(int) $variant.'"')
                ->assertSeeHtml('<nav class="qa-nav" aria-label="Questions"')
                ->assertSeeHtml('aria-label="Question 1, answered"')
                ->assertSeeHtml('aria-label="Question 2, unanswered"')
                ->assertSeeHtml('aria-current="step"')
                ->assertSeeHtml('wire:click="goTo(3)"')
                // Arrow keys use these two buttons.
                ->assertSeeHtml('data-nav="prev"')
                ->assertSeeHtml('data-nav="next"');
        }

        View::share('quizVariant', null);
    }

    public function test_confirmation_lists_unanswered_questions(): void
    {
        $first = $this->quiz->questions->first();

        $this->attempt()
            ->set("answers.{$first->id}", (string) $first->options->first()->id)
            ->assertSee('2 questions not answered')
            ->assertSeeHtml('wire:click="goTo(2)" x-on:click')
            ->assertSeeHtml('wire:click="goTo(3)" x-on:click');
    }

    private function attempt()
    {
        return Livewire::actingAs($this->user)->test(NewAttempt::class, ['quiz_id' => $this->quiz->id]);
    }

    private function makeQuiz(): Quiz
    {
        $quiz = Quiz::factory()->create();

        $single = $quiz->questions()->create(['text' => 'First question', 'type' => QuestionType::SINGLE_CHOICE]);
        $single->options()->create(['text' => 'Right', 'is_correct' => true, 'points' => 1]);
        $single->options()->create(['text' => 'Wrong', 'is_correct' => false, 'points' => 0]);

        $multi = $quiz->questions()->create(['text' => 'Second question', 'type' => QuestionType::MULTIPLE_CHOICE]);
        foreach ([true, true, false, false] as $i => $correct) {
            $multi->options()->create(['text' => "Option {$i}", 'is_correct' => $correct, 'points' => $correct ? 1 : 0]);
        }

        $third = $quiz->questions()->create(['text' => 'Third question', 'type' => QuestionType::SINGLE_CHOICE]);
        $third->options()->create(['text' => 'Yes', 'is_correct' => true, 'points' => 1]);
        $third->options()->create(['text' => 'No', 'is_correct' => false, 'points' => 0]);

        return $quiz->load('questions.options');
    }
}
