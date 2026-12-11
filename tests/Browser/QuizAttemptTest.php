<?php

namespace Tests\Browser;

use App\Enums\QuestionType;
use App\Models\AttemptDraft;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Real-browser checks for the quiz-taking page (default design, v10).
 * Runs against the app served by Herd at APP_URL from .env.dusk.local, with its own SQLite database.
 */
class QuizAttemptTest extends DuskTestCase
{
    use DatabaseMigrations;

    private User $user;

    private Quiz $quiz;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->quiz = Quiz::factory()->create(['title' => 'Browser quiz']);

        foreach (['First question?', 'Second question?', 'Third question?'] as $text) {
            $question = $this->quiz->questions()->create(['text' => $text, 'type' => QuestionType::SINGLE_CHOICE]);
            foreach (['Alpha', 'Bravo', 'Charlie', 'Delta'] as $i => $option) {
                $question->options()->create(['text' => $option, 'is_correct' => $i === 0, 'points' => $i === 0 ? 1 : 0]);
            }
        }
    }

    /** The original bug: answer, then click Next twice quickly. It must land on question 2, not 3. */
    public function test_double_click_on_next_after_answering_advances_exactly_one_question(): void
    {
        $this->browse(function (Browser $browser) {
            $this->open($browser)
                ->click('[data-option-key="1"] + *') // the visible option label content
                ->script("const n = document.querySelector('[data-nav=next]'); n.click(); n.click();");

            $browser->waitForTextIn('#qa-question', 'Second question?')
                ->pause(800) // give a wrongly queued second request time to land
                ->assertSeeIn('#qa-question', 'Second question?')
                ->assertQueryStringHas('q', '2');
        });
    }

    public function test_keyboard_only_answer_and_double_enter(): void
    {
        $this->browse(function (Browser $browser) {
            $this->open($browser)
                ->keys('#qa-question', '2')
                ->waitUntil("document.querySelector('[data-option-key=\"2\"]').checked")
                ->keys('#qa-question', '{enter}', '{enter}')
                ->waitForTextIn('#qa-question', 'Second question?')
                ->pause(800)
                ->assertSeeIn('#qa-question', 'Second question?')
                ->assertFocused('#qa-question')
                ->assertSeeIn('.qa-count', '1 / 3 answered');
        });

        $this->assertNotNull(AttemptDraft::query()->sole()->answers[$this->quiz->questions[0]->id] ?? null);
    }

    public function test_arrow_keys_navigate_and_only_digits_change_answers(): void
    {
        $this->browse(function (Browser $browser) {
            $this->open($browser)
                ->keys('#qa-question', '1')
                ->waitUntil("document.querySelector('[data-option-key=\"1\"]').checked")
                // Focus is on the chosen radio now: arrows must navigate, not change the answer.
                ->keys('[data-option-key="1"]', '{arrow_right}')
                ->waitForTextIn('#qa-question', 'Second question?')
                ->keys('#qa-question', '{arrow_left}')
                ->waitForTextIn('#qa-question', 'First question?')
                ->assertScript("document.querySelector('[data-option-key=\"1\"]').checked", true)
                // Letters no longer pick options.
                ->keys('#qa-question', 'b')
                ->pause(300)
                ->assertScript("document.querySelector('[data-option-key=\"2\"]').checked", false);
        });
    }

    public function test_reload_and_back_forward_keep_position_and_answers(): void
    {
        $this->browse(function (Browser $browser) {
            $this->open($browser)
                ->keys('#qa-question', '3')
                ->waitUntil("document.querySelector('[data-option-key=\"3\"]').checked")
                ->click('[data-nav=next]')
                ->waitForTextIn('#qa-question', 'Second question?')
                ->refresh()
                ->waitForTextIn('#qa-question', 'Second question?')
                ->assertQueryStringHas('q', '2')
                ->back()
                ->waitForTextIn('#qa-question', 'First question?')
                ->assertScript("document.querySelector('[data-option-key=\"3\"]').checked", true);
        });
    }

    public function test_skip_for_now_flags_the_question_and_the_dialog_lists_it(): void
    {
        $this->browse(function (Browser $browser) {
            $this->open($browser)
                ->press('Skip for now')
                ->waitForTextIn('#qa-question', 'Second question?')
                ->assertAttribute('.qa-nav-grid li:first-child button', 'aria-label', 'Question 1, unanswered, flagged')
                ->visit("/quizzes/{$this->quiz->id}/attempt?q=3")
                ->waitFor('#qa-question')
                ->press('Submit answers')
                ->waitFor('#qa-confirm[open]')
                ->assertSeeIn('#qa-confirm', 'Flagged for review')
                ->press('Keep answering')
                ->assertMissing('#qa-confirm[open]');
        });
    }

    private function open(Browser $browser): Browser
    {
        return $browser->loginAs($this->user)
            ->visit("/quizzes/{$this->quiz->id}/attempt?variant=10")
            ->waitFor('#qa-question');
    }
}
