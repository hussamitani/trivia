<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileAndDesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function quiz(string $title = 'Capitals'): Quiz
    {
        $quiz = Quiz::factory()->create(['title' => $title]);
        // Two correct options: one point each, so the quiz is worth 2.
        $question = $quiz->questions()->create(['text' => 'Capital of France?', 'type' => QuestionType::MULTIPLE_CHOICE]);
        $question->options()->create(['text' => 'Paris', 'is_correct' => true]);
        $question->options()->create(['text' => 'Paris too', 'is_correct' => true]);
        $question->options()->create(['text' => 'Rome', 'is_correct' => false]);

        return $quiz;
    }

    private function attempt(User $user, Quiz $quiz, ?int $score): Attempt
    {
        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => now()->subMinutes(3),
            'ended_at' => now(),
        ]);
        $attempt->forceFill(['final_score' => $score])->save();

        return $attempt;
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/profile')->assertRedirect(route('login'));
    }

    public function test_profile_lists_only_the_users_own_attempts_with_stats(): void
    {
        $user = User::factory()->create(['name' => 'Ada']);
        $quiz = $this->quiz('Capitals');
        $mine = $this->attempt($user, $quiz, 1);
        $this->attempt($user, $quiz, 2);
        $other = $this->attempt(User::factory()->create(), $this->quiz('Secret quiz'), 2);

        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSee('Ada')
            ->assertSee('Capitals')
            ->assertDontSee('Secret quiz')
            ->assertSee(route('attempt.view', $mine))
            ->assertDontSee(route('attempt.view', $other))
            ->assertSeeInOrder(['Attempts', '2', 'Quizzes played', '1', 'Average score', '75%'])
            ->assertSee('1 / 2');
    }

    public function test_profile_without_attempts_points_to_the_quizzes(): void
    {
        $this->actingAs(User::factory()->create())->get('/profile')
            ->assertOk()
            ->assertSee("You haven't finished a quiz yet", false)
            ->assertSee('Browse quizzes');
    }

    public function test_unscored_attempt_does_not_break_the_page(): void
    {
        $user = User::factory()->create();
        $this->attempt($user, $this->quiz(), null);

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Not scored yet');
    }

    public function test_design_10_is_the_default_and_others_can_still_be_picked(): void
    {
        $user = User::factory()->create();
        $quiz = $this->quiz();

        $this->actingAs($user)->get("/quizzes/{$quiz->id}/attempt")->assertOk()->assertSee('v10-board', false);
        $this->get('/quizzes')->assertOk()->assertSee('v10-quizcard', false)->assertSee('My profile');

        // Picking the original design sticks for the session.
        $this->get("/quizzes/{$quiz->id}/attempt?variant=0")->assertOk()->assertDontSee('v10-board', false);
        $this->get("/quizzes/{$quiz->id}/attempt")->assertDontSee('v10-board', false);

        // A removed design falls back to the default.
        $this->get("/quizzes/{$quiz->id}/attempt?variant=5")->assertOk()->assertSee('v10-board', false);
    }

    public function test_profile_shows_a_logout_button(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/profile')
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Log out');
    }

    public function test_logout_ends_the_session_and_goes_home(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_guests_cannot_log_out(): void
    {
        $this->post('/logout')->assertRedirect('/login');
    }
}
