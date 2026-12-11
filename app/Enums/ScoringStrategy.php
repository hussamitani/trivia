<?php

namespace App\Enums;

use App\Enums\Traits\ToLabels;
use App\Enums\Traits\ToOptions;
use App\Services\Scoring\NoPenaltyScorer;
use App\Services\Scoring\PenaltyPerQuestionScorer;
use App\Services\Scoring\PenaltyPerQuizScorer;
use App\Services\Scoring\Scorer;

/**
 * How a quiz turns an attempt's picks into a score. Every correct option is worth 1 point;
 * the strategies differ only in what a wrong pick costs and where the score is floored at 0.
 */
enum ScoringStrategy: string
{
    use ToLabels, ToOptions;

    private const label = 'quiz.scoring_strategies';

    /** +1 per correct pick, wrong picks cost nothing. */
    case NO_PENALTY = 'no_penalty';

    /** +1 per correct pick, -1 per wrong pick, each question floored at 0. */
    case PENALTY_PER_QUESTION = 'penalty_per_question';

    /** +1 per correct pick, -1 per wrong pick, questions may go negative, the total is floored at 0. */
    case PENALTY_PER_QUIZ = 'penalty_per_quiz';

    /** Whether a wrong pick costs a point (before any floor). */
    public function penalizesWrongPicks(): bool
    {
        return $this !== self::NO_PENALTY;
    }

    /** One line for players, explaining what a wrong pick costs. */
    public function hint(): string
    {
        return trans('quiz.scoring_hints.'.$this->value);
    }

    public function scorer(): Scorer
    {
        return app(match ($this) {
            self::NO_PENALTY => NoPenaltyScorer::class,
            self::PENALTY_PER_QUESTION => PenaltyPerQuestionScorer::class,
            self::PENALTY_PER_QUIZ => PenaltyPerQuizScorer::class,
        });
    }
}
