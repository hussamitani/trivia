<?php

namespace App\Services\Scoring;

/** +1 per correct pick, -1 per wrong pick; questions may go negative, only the total is floored at 0. */
class PenaltyPerQuizScorer extends AbstractScorer
{
    protected function scoreQuestion(int $correct, int $wrong): int
    {
        return $correct - $wrong;
    }

    protected function total(array $questionScores): int
    {
        return max(0, array_sum($questionScores));
    }
}
