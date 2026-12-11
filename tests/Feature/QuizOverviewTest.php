<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizOverviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_card_shows_only_the_name_for_an_untried_quiz(): void
    {
        $this->quiz('Capitals', 'A long description nobody needs here');

        $this->actingAs(User::factory()->create())->get('/quizzes')
            ->assertOk()
            ->assertSee('Capitals')
            ->assertDontSee('A long description nobody needs here')
            ->assertDontSee('1 question')
            ->assertDontSee('title="Score of your last attempt"', false);
    }

    public function test_card_shows_the_score_of_the_most_recent_attempt(): void
    {
        $user = User::factory()->create();
        $quiz = $this->quiz('Capitals');
        $this->attempt($user, $quiz, 1, now()->subDays(2));
        $this->attempt($user, $quiz, 2, now()->subDay());
        $this->attempt(User::factory()->create(), $quiz, 0, now()); // someone else's, newer

        $this->actingAs($user)->get('/quizzes')
            ->assertOk()
            ->assertSeeInOrder(['Capitals', 'title="Score of your last attempt"', '2 / 2'], false)
            ->assertDontSee('1 / 2')
            ->assertDontSee('0 / 2');
    }

    public function test_guests_see_names_only(): void
    {
        $quiz = $this->quiz('Capitals');
        $this->attempt(User::factory()->create(), $quiz, 2, now());

        $this->get('/quizzes')
            ->assertOk()
            ->assertSee('Capitals')
            ->assertDontSee('2 / 2');
    }

    private function quiz(string $title, ?string $description = null): Quiz
    {
        $quiz = Quiz::factory()->create(['title' => $title, 'description' => $description]);
        // Two correct options: one point each, so the quiz is worth 2.
        $question = $quiz->questions()->create(['text' => 'Q?', 'type' => QuestionType::MULTIPLE_CHOICE]);
        $question->options()->create(['text' => 'Right', 'is_correct' => true]);
        $question->options()->create(['text' => 'Right too', 'is_correct' => true]);
        $question->options()->create(['text' => 'Wrong', 'is_correct' => false]);

        return $quiz;
    }

    private function attempt(User $user, Quiz $quiz, int $score, \DateTimeInterface $startedAt): Attempt
    {
        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => $startedAt,
            'ended_at' => (clone $startedAt)->modify('+3 minutes'),
        ]);
        $attempt->forceFill(['final_score' => $score])->save();

        return $attempt;
    }
}
