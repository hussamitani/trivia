<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Enums\ScoringStrategy;
use App\Events\QuizAttemptSubmitted;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** The results page shows one point per correct option and only labels wrong picks when they cost a point. */
class ResultsScoringDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** @return array<string, array{int}> */
    public static function variants(): array
    {
        return collect([0, 1, 2, 3, 4, 7, 9, 10])->mapWithKeys(fn (int $v) => ["design {$v}" => [$v]])->all();
    }

    #[DataProvider('variants')]
    public function test_no_penalty_quiz_does_not_label_wrong_picks(int $variant): void
    {
        [$user, $attempt] = $this->submittedAttempt(ScoringStrategy::NO_PENALTY);

        $this->actingAs($user)->get("/attempt/{$attempt->id}?variant={$variant}")
            ->assertOk()
            ->assertSee('1 / 2')
            ->assertSee('(+1 point)')
            ->assertSee('(1 point missed)')
            ->assertDontSee('(-1 point)')
            ->assertSee(ScoringStrategy::NO_PENALTY->hint());
    }

    #[DataProvider('variants')]
    public function test_penalty_quiz_labels_wrong_picks(int $variant): void
    {
        [$user, $attempt] = $this->submittedAttempt(ScoringStrategy::PENALTY_PER_QUIZ);

        $this->actingAs($user)->get("/attempt/{$attempt->id}?variant={$variant}")
            ->assertOk()
            ->assertSee('0 / 2')
            ->assertSee('(-1 point)')
            ->assertSee(ScoringStrategy::PENALTY_PER_QUIZ->hint());
    }

    /**
     * One multiple-choice question, 2 of 4 options correct; the player picks one correct and one wrong.
     *
     * @return array{User, Attempt}
     */
    private function submittedAttempt(ScoringStrategy $strategy): array
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['scoring_strategy' => $strategy]);
        $question = $quiz->questions()->create(['text' => 'Pick the even numbers', 'type' => QuestionType::MULTIPLE_CHOICE]);
        $two = $question->options()->create(['text' => 'Two', 'is_correct' => true]);
        $question->options()->create(['text' => 'Four', 'is_correct' => true]);
        $three = $question->options()->create(['text' => 'Three', 'is_correct' => false]);
        $question->options()->create(['text' => 'Five', 'is_correct' => false]);

        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => now()->subMinutes(2),
            'ended_at' => now(),
        ]);
        $attempt->choices()->create(['question_id' => $question->id, 'selected_options' => [$two->id, $three->id]]);
        event(new QuizAttemptSubmitted($attempt));

        return [$user, $attempt];
    }
}
