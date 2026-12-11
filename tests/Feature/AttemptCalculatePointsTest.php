<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Enums\ScoringStrategy;
use App\Events\QuizAttemptSubmitted;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AttemptCalculatePointsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * One multiple-choice question with 6 options, 3 of them correct.
     *
     * @return array<string, array{ScoringStrategy, int, int, int}> strategy, correct picks, wrong picks, expected score
     */
    public static function multipleChoiceCases(): array
    {
        return [
            'no penalty: 3 correct' => [ScoringStrategy::NO_PENALTY, 3, 0, 3],
            'no penalty: 3 wrong' => [ScoringStrategy::NO_PENALTY, 0, 3, 0],
            'no penalty: 1 correct, 1 wrong' => [ScoringStrategy::NO_PENALTY, 1, 1, 1],
            'no penalty: all 6 picked' => [ScoringStrategy::NO_PENALTY, 3, 3, 3],

            'per question: 3 correct' => [ScoringStrategy::PENALTY_PER_QUESTION, 3, 0, 3],
            'per question: 3 wrong' => [ScoringStrategy::PENALTY_PER_QUESTION, 0, 3, 0],
            'per question: 1 correct, 1 wrong' => [ScoringStrategy::PENALTY_PER_QUESTION, 1, 1, 0],
            'per question: 2 correct, 1 wrong' => [ScoringStrategy::PENALTY_PER_QUESTION, 2, 1, 1],

            'per quiz: 3 correct' => [ScoringStrategy::PENALTY_PER_QUIZ, 3, 0, 3],
            'per quiz: 3 wrong' => [ScoringStrategy::PENALTY_PER_QUIZ, 0, 3, 0],
            'per quiz: 1 correct, 1 wrong' => [ScoringStrategy::PENALTY_PER_QUIZ, 1, 1, 0],
            'per quiz: 2 correct, 1 wrong' => [ScoringStrategy::PENALTY_PER_QUIZ, 2, 1, 1],
        ];
    }

    #[DataProvider('multipleChoiceCases')]
    public function test_multiple_choice_question(ScoringStrategy $strategy, int $correctPicks, int $wrongPicks, int $expected): void
    {
        $quiz = $this->quiz($strategy);
        $question = $this->multipleChoice($quiz, correct: 3, wrong: 3);

        $picks = [
            ...$question->options->where('is_correct', true)->take($correctPicks)->pluck('id'),
            ...$question->options->where('is_correct', false)->take($wrongPicks)->pluck('id'),
        ];

        self::assertSame($expected, $this->score($quiz, [$question->id => $picks]));
    }

    /**
     * Q1: 2 wrong picks (−2 before any floor). Q2: all 3 correct picks (+3).
     * Only the floor position separates the two penalty strategies.
     *
     * @return array<string, array{ScoringStrategy, int}>
     */
    public static function crossQuestionCases(): array
    {
        return [
            'no penalty' => [ScoringStrategy::NO_PENALTY, 3],
            'per question: Q1 floored at 0' => [ScoringStrategy::PENALTY_PER_QUESTION, 3],
            'per quiz: Q1 counts −2' => [ScoringStrategy::PENALTY_PER_QUIZ, 1],
        ];
    }

    #[DataProvider('crossQuestionCases')]
    public function test_negative_question_against_the_rest_of_the_quiz(ScoringStrategy $strategy, int $expected): void
    {
        $quiz = $this->quiz($strategy);
        $first = $this->multipleChoice($quiz, correct: 2, wrong: 2);
        $second = $this->multipleChoice($quiz, correct: 3, wrong: 3);

        $score = $this->score($quiz, [
            $first->id => $first->options->where('is_correct', false)->pluck('id')->all(),
            $second->id => $second->options->where('is_correct', true)->pluck('id')->all(),
        ]);

        self::assertSame($expected, $score);
    }

    /** @return array<string, array{ScoringStrategy, int}> */
    public static function singleChoiceWrongCases(): array
    {
        // Q1 right (+1), Q2 wrong (0 or −1), Q3 wrong (0 or −1).
        return [
            'no penalty' => [ScoringStrategy::NO_PENALTY, 1],
            'per question' => [ScoringStrategy::PENALTY_PER_QUESTION, 1],
            'per quiz: 1 − 1 − 1, floored' => [ScoringStrategy::PENALTY_PER_QUIZ, 0],
        ];
    }

    #[DataProvider('singleChoiceWrongCases')]
    public function test_single_choice_wrong_answers(ScoringStrategy $strategy, int $expected): void
    {
        $quiz = $this->quiz($strategy);
        $questions = collect(range(1, 3))->map(fn () => $this->singleChoice($quiz));

        $score = $this->score($quiz, [
            $questions[0]->id => $questions[0]->options->firstWhere('is_correct', true)->id,
            $questions[1]->id => $questions[1]->options->firstWhere('is_correct', false)->id,
            $questions[2]->id => [$questions[2]->options->firstWhere('is_correct', false)->id],
        ]);

        self::assertSame($expected, $score);
    }

    public function test_unanswered_questions_score_zero_and_foreign_or_duplicate_ids_are_ignored(): void
    {
        foreach (ScoringStrategy::cases() as $strategy) {
            $quiz = $this->quiz($strategy);
            $answered = $this->multipleChoice($quiz, correct: 2, wrong: 1);
            $empty = $this->singleChoice($quiz);
            $missing = $this->singleChoice($quiz);
            $correctId = $answered->options->firstWhere('is_correct', true)->id;

            $score = $this->score($quiz, [
                $answered->id => [$correctId, $correctId, 999_999], // duplicate and an id from nowhere
                $empty->id => [],
                // $missing has no entry at all
            ]);

            self::assertSame(1, $score, $strategy->value);
        }
    }

    public function test_max_score_is_one_point_per_correct_option(): void
    {
        $quiz = $this->quiz(ScoringStrategy::NO_PENALTY);
        $this->multipleChoice($quiz, correct: 3, wrong: 3);
        $this->singleChoice($quiz);

        $quiz->load('questions.options');

        self::assertSame(4, $quiz->maxScore());
        self::assertSame([3, 1], $quiz->questions->map->maxPoints()->all());
    }

    public function test_new_quizzes_default_to_no_penalty(): void
    {
        $quiz = Quiz::create(['title' => 'Defaults']);

        self::assertSame(ScoringStrategy::NO_PENALTY, $quiz->scoring_strategy);
        self::assertSame(ScoringStrategy::NO_PENALTY, $quiz->fresh()->scoring_strategy);
    }

    /** @return array<string, array{ScoringStrategy, int}> */
    public static function submittedAttemptCases(): array
    {
        return [
            'no penalty' => [ScoringStrategy::NO_PENALTY, 1],
            'per question' => [ScoringStrategy::PENALTY_PER_QUESTION, 0],
            'per quiz' => [ScoringStrategy::PENALTY_PER_QUIZ, 0],
        ];
    }

    #[DataProvider('submittedAttemptCases')]
    public function test_submitting_an_attempt_scores_it_with_the_quiz_strategy(ScoringStrategy $strategy, int $expected): void
    {
        $quiz = $this->quiz($strategy);
        $question = $this->multipleChoice($quiz, correct: 3, wrong: 3);

        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => User::factory()->create()->id,
            'started_at' => now()->subMinutes(5),
            'ended_at' => now(),
        ]);
        $attempt->choices()->create([
            'question_id' => $question->id,
            'selected_options' => [
                $question->options->firstWhere('is_correct', true)->id,
                $question->options->firstWhere('is_correct', false)->id,
            ],
        ]);

        event(new QuizAttemptSubmitted($attempt));

        self::assertSame($expected, $attempt->fresh()->final_score);
    }

    private function quiz(ScoringStrategy $strategy): Quiz
    {
        return Quiz::factory()->create(['scoring_strategy' => $strategy]);
    }

    private function multipleChoice(Quiz $quiz, int $correct, int $wrong): Question
    {
        $question = $quiz->questions()->create(['text' => 'Pick all that apply', 'type' => QuestionType::MULTIPLE_CHOICE]);

        foreach (range(1, $correct + $wrong) as $n) {
            $question->options()->create(['text' => "Option {$n}", 'is_correct' => $n <= $correct, 'sort_order' => $n]);
        }

        return $question->load('options');
    }

    private function singleChoice(Quiz $quiz): Question
    {
        $question = $quiz->questions()->create(['text' => 'What is 2+2', 'type' => QuestionType::SINGLE_CHOICE]);
        $question->options()->create(['text' => '4', 'is_correct' => true]);
        $question->options()->create(['text' => '5', 'is_correct' => false]);

        return $question->load('options');
    }

    /** @param  array<int, array<int>|int>  $selections */
    private function score(Quiz $quiz, array $selections): int
    {
        $quiz->load('questions.options');

        return $quiz->scoring_strategy->scorer()->score($quiz, $selections);
    }
}
