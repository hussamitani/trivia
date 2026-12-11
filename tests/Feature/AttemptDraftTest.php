<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Livewire\NewAttempt;
use App\Models\Attempt;
use App\Models\AttemptDraft;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AttemptDraftTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_answering_autosaves_a_draft_and_no_attempt(): void
    {
        [$user, $quiz] = [User::factory()->create(), $this->setupQuiz()];
        $question = $quiz->questions->first();
        $correct = $question->options->firstWhere('is_correct', true);

        Livewire::actingAs($user)
            ->test(NewAttempt::class, ['quiz_id' => $quiz->id])
            ->call('toggleOption', $question->id, $correct->id)
            ->call('goTo', 2);

        $draft = AttemptDraft::query()->sole();
        $this->assertSame([$question->id => $correct->id], $draft->answers);
        $this->assertSame(1, $draft->current_question);
        $this->assertSame(0, Attempt::query()->count());
    }

    public function test_reopening_the_quiz_restores_the_draft(): void
    {
        [$user, $quiz] = [User::factory()->create(), $this->setupQuiz()];
        $question = $quiz->questions->first();
        $startedAt = now()->subHour()->startOfSecond();

        AttemptDraft::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'answers' => [$question->id => $question->options->first()->id],
            'current_question' => 1,
            'started_at' => $startedAt,
        ]);

        $component = Livewire::actingAs($user)
            ->test(NewAttempt::class, ['quiz_id' => $quiz->id])
            ->assertSet('resumed', true)
            ->assertSet('questionNumber', 2)
            ->assertSet('answers', [$question->id => $question->options->first()->id]);

        $this->assertTrue($component->get('started_at')->equalTo($startedAt));
    }

    public function test_submit_creates_attempt_and_deletes_draft(): void
    {
        [$user, $quiz] = [User::factory()->create(), $this->setupQuiz()];
        $question = $quiz->questions->first();
        $correct = $question->options->firstWhere('is_correct', true);

        Livewire::actingAs($user)
            ->test(NewAttempt::class, ['quiz_id' => $quiz->id])
            ->call('toggleOption', $question->id, $correct->id)
            ->call('submit')
            ->assertRedirect();

        $this->assertSame(0, AttemptDraft::query()->count());
        $attempt = Attempt::query()->sole();
        $this->assertSame([$correct->id], $attempt->choices()->where('question_id', $question->id)->sole()->selected_options);
        $this->assertEquals(1, $attempt->fresh()->final_score);
    }

    public function test_drafts_are_per_user(): void
    {
        $quiz = $this->setupQuiz();
        $question = $quiz->questions->first();
        [$alice, $bob] = User::factory()->count(2)->create();

        Livewire::actingAs($alice)
            ->test(NewAttempt::class, ['quiz_id' => $quiz->id])
            ->call('toggleOption', $question->id, $question->options->first()->id);

        Livewire::actingAs($bob)
            ->test(NewAttempt::class, ['quiz_id' => $quiz->id])
            ->assertSet('resumed', false)
            ->assertSet('answers', []);
    }

    public function test_profile_lists_drafts_and_finished_attempts_of_current_user_only(): void
    {
        $quiz = $this->setupQuiz();
        $otherQuiz = Quiz::factory()->create(['title' => 'Other users quiz']);
        [$user, $other] = User::factory()->count(2)->create();

        AttemptDraft::create([
            'user_id' => $user->id, 'quiz_id' => $quiz->id,
            'answers' => [], 'current_question' => 0, 'started_at' => now(),
        ]);
        $finished = Attempt::create([
            'user_id' => $user->id, 'quiz_id' => $quiz->id,
            'started_at' => now()->subMinutes(3), 'ended_at' => now(),
        ]);
        Attempt::create([
            'user_id' => $other->id, 'quiz_id' => $otherQuiz->id,
            'started_at' => now()->subMinutes(3), 'ended_at' => now(),
        ]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('In progress')
            ->assertSee(route('quiz.attempt', $quiz->id))
            ->assertSee(route('attempt.view', $finished))
            ->assertDontSee('Other users quiz');

        $this->actingAs($user)->get('/quizzes')
            ->assertOk()
            ->assertSee('Saved progress, pick up where you left off');
    }

    public function test_users_cannot_view_other_users_attempts(): void
    {
        $quiz = $this->setupQuiz();
        [$owner, $intruder] = User::factory()->count(2)->create();
        $attempt = Attempt::create([
            'user_id' => $owner->id, 'quiz_id' => $quiz->id,
            'started_at' => now()->subMinute(), 'ended_at' => now(),
        ]);

        $this->actingAs($intruder)->get(route('attempt.view', $attempt))->assertForbidden();
        $this->actingAs($owner)->get(route('attempt.view', $attempt))->assertOk();
    }

    private function setupQuiz(): Quiz
    {
        $quiz = Quiz::factory()->create();

        foreach (['What is 2+2' => ['4', '5'], 'What is 3+3' => ['6', '7']] as $text => [$right, $wrong]) {
            $question = $quiz->questions()->create(['text' => $text, 'type' => QuestionType::SINGLE_CHOICE]);
            $question->options()->create(['text' => $right, 'is_correct' => true, 'points' => '1']);
            $question->options()->create(['text' => $wrong, 'is_correct' => false, 'points' => '0']);
        }

        return $quiz->load('questions.options');
    }
}
