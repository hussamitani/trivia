<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileAttemptGroupsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_repeated_quiz_is_one_collapsed_group_showing_latest_score_and_count(): void
    {
        $user = User::factory()->create();
        $quiz = $this->quiz('Capitals');
        $older = $this->attempt($user, $quiz, 1, now()->subDays(2));
        $newer = $this->attempt($user, $quiz, 2, now()->subDay());

        $html = $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSee('title="2 attempts"', false)
            // Summary shows the newest score, then the expanded rows list newest first.
            ->assertSeeInOrder(['Capitals', '2 / 2', 'Show attempts', '2 / 2', '1 / 2'])
            ->assertSee(route('attempt.view', $older))
            ->assertSee(route('attempt.view', $newer))
            ->getContent();

        $this->assertSame(1, substr_count($html, '<details class="v10-attemptgroup">'), 'one group for the quiz');
        $this->assertStringNotContainsString('<details class="v10-attemptgroup" open', $html, 'collapsed by default');
    }

    public function test_quiz_played_once_is_also_collapsed_without_a_count(): void
    {
        $user = User::factory()->create();
        $attempt = $this->attempt($user, $this->quiz('Rivers'), 2, now()->subHour());

        $html = $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSeeInOrder(['Rivers', '2 / 2', 'Show attempts'])
            ->assertSee(route('attempt.view', $attempt))
            ->assertDontSee('v10-attemptgroup-count" title', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, '<details class="v10-attemptgroup">'));
    }

    public function test_groups_are_ordered_by_their_latest_attempt(): void
    {
        $user = User::factory()->create();
        $capitals = $this->quiz('Capitals');
        $rivers = $this->quiz('Rivers');
        $this->attempt($user, $capitals, 1, now()->subDays(5));
        $this->attempt($user, $rivers, 1, now()->subDays(3));
        $this->attempt($user, $capitals, 2, now()->subDay());

        $this->actingAs($user)->get('/profile')->assertSeeInOrder(['Capitals', 'Rivers']);
    }

    private function quiz(string $title): Quiz
    {
        $quiz = Quiz::factory()->create(['title' => $title]);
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
