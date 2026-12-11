<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Http\Middleware\SetQuizVariant;
use App\Livewire\NewAttempt;
use App\Models\Attempt;
use App\Models\AttemptDraft;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Tests\TestCase;

class AttemptFlagSkipTest extends TestCase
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

    protected function tearDown(): void
    {
        View::share('quizVariant', null);
        parent::tearDown();
    }

    // --- Flag for review --------------------------------------------------------------------

    public function test_toggle_flag_persists_to_the_draft_and_is_restored_on_mount(): void
    {
        [$first, $second] = $this->quiz->questions;

        $this->attempt()
            ->call('toggleFlag', $first->id)
            ->call('toggleFlag', $second->id)
            ->call('toggleFlag', $first->id)
            ->assertSet('flagged', [$second->id]);

        $this->assertSame([$second->id], AttemptDraft::query()->sole()->flagged);

        $this->attempt()
            ->assertSet('resumed', true)
            ->assertSet('flagged', [$second->id]);
    }

    public function test_flags_from_another_quiz_are_ignored(): void
    {
        $other = Quiz::factory()->create();
        $foreign = $other->questions()->create(['text' => 'Elsewhere', 'type' => QuestionType::SINGLE_CHOICE]);

        $this->attempt()
            ->call('toggleFlag', $foreign->id)
            ->call('toggleFlag', 999999)
            ->assertSet('flagged', []);

        $this->assertSame(0, AttemptDraft::query()->count());
    }

    public function test_invalid_ids_in_a_saved_draft_are_dropped_on_mount(): void
    {
        $first = $this->quiz->questions->first();
        AttemptDraft::create([
            'user_id' => $this->user->id, 'quiz_id' => $this->quiz->id,
            'answers' => [], 'flagged' => [$first->id, 999999, 'x', (string) $first->id],
            'current_question' => 0, 'started_at' => now(),
        ]);

        $this->attempt()->assertSet('flagged', [$first->id]);
    }

    public function test_flagged_cannot_be_set_from_the_client(): void
    {
        $this->expectException(CannotUpdateLockedPropertyException::class);

        $this->attempt()->set('flagged', [999999]);
    }

    public function test_flags_are_not_copied_to_the_attempt(): void
    {
        $this->attempt()
            ->call('toggleFlag', $this->quiz->questions->first()->id)
            ->call('submit');

        $this->assertSame(1, Attempt::query()->count());
        $this->assertSame(0, AttemptDraft::query()->count());
    }

    // --- Skip for now -----------------------------------------------------------------------

    public function test_skip_flags_the_question_and_advances(): void
    {
        $first = $this->quiz->questions->first();

        $this->attempt()
            ->call('skip', 1)
            ->assertSet('questionNumber', 2)
            ->assertSet('flagged', [$first->id])
            ->assertDispatched('question-changed');

        $draft = AttemptDraft::query()->sole();
        $this->assertSame([$first->id], $draft->flagged);
        $this->assertSame(1, $draft->current_question);
    }

    public function test_two_queued_skip_clicks_from_the_same_render_skip_once(): void
    {
        $first = $this->quiz->questions->first();

        $component = $this->attempt();
        $component->assertSeeHtml('wire:click="skip(1)"');

        $component->call('skip', 1)->call('skip', 1)
            ->assertSet('questionNumber', 2)
            ->assertSet('flagged', [$first->id])
            ->assertSeeHtml('wire:click="skip(2)"');
    }

    public function test_skip_keeps_an_existing_flag(): void
    {
        $first = $this->quiz->questions->first();

        $this->attempt()
            ->call('toggleFlag', $first->id)
            ->call('skip', 1)
            ->assertSet('flagged', [$first->id]);
    }

    public function test_skip_is_not_offered_on_the_last_question(): void
    {
        Livewire::withQueryParams(['q' => 3])->actingAs($this->user)
            ->test(NewAttempt::class, ['quiz_id' => $this->quiz->id])
            ->assertDontSee('Skip for now');
    }

    // --- Markup -----------------------------------------------------------------------------

    public function test_every_design_renders_the_flag_button_skip_button_and_skip_link(): void
    {
        $variants = collect(range(1, SetQuizVariant::MAX))
            ->filter(fn ($v) => View::exists("variants.v{$v}.attempt"))
            ->prepend(null); // the original design

        $first = $this->quiz->questions->first();

        foreach ($variants as $variant) {
            View::share('quizVariant', $variant);
            $label = $variant ? "design {$variant}" : 'original design';
            AttemptDraft::query()->delete(); // start every design without flags

            $component = $this->attempt();
            $html = $component->html();

            $this->assertStringContainsString('<a href="#qa-question" class="qa-skip-link">Skip to question</a>', $html, $label);
            $this->assertStringContainsString('aria-pressed="false"', $html, "{$label}: flag toggle");
            $this->assertStringContainsString('wire:click="toggleFlag('.$first->id.')"', $html, $label);
            $this->assertStringContainsString('Flag for review', $html, $label);
            $this->assertStringContainsString('wire:click="skip(1)" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now', $html, $label);
            $this->assertStringNotContainsString('wire:target="goTo, submit"', $html, "{$label}: skip in every nav target");

            $html = $component->call('toggleFlag', $first->id)->html();
            $this->assertStringContainsString('aria-pressed="true"', $html, $label);
            $this->assertStringContainsString('Flagged', $html, $label);
            $this->assertStringContainsString('0 / 3 answered · 1 flagged', $html, $label);

            // The skip link is the first focusable element of the component.
            $this->assertMatchesRegularExpression('/^[^<]*(<(?!a |button|input|select|textarea)[^>]*>[^<]*)*<a href="#qa-question"/s', $html, $label);
        }
    }

    public function test_navigator_marks_flagged_questions(): void
    {
        View::share('quizVariant', 3);

        $this->attempt()
            ->call('skip', 1)
            ->assertSeeHtml('aria-label="Question 1, unanswered, flagged"')
            ->assertSeeHtml('aria-label="Question 2, unanswered"')
            ->assertSeeHtml('class="qa-nav-flag"');

        View::share('quizVariant', null);
    }

    public function test_dialog_lists_flagged_questions_and_opens_for_flags_alone(): void
    {
        $component = $this->attempt()
            ->call('toggleFlag', $this->quiz->questions[2]->id)
            ->assertSeeHtml('data-flagged="1"')
            ->assertSee('Flagged for review')
            ->assertSeeHtml('<span class="qa-sr">Go to flagged question </span>3');

        // Answer everything: the dialog still has something to show, the flags.
        foreach ($this->quiz->questions as $question) {
            $component->call('toggleOption', $question->id, $question->options->first()->id);
        }

        $component
            ->assertSeeHtml('data-unanswered="0"')
            ->assertSee('1 question flagged for review')
            ->assertDontSee('Not answered');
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
