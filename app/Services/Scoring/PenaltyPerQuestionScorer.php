<?php

namespace App\Services\Scoring;

/** +1 per correct pick, -1 per wrong pick; a question never drops below 0. */
class PenaltyPerQuestionScorer extends AbstractScorer
{
    protected function scoreQuestion(int $correct, int $wrong): int
    {
        return max(0, $correct - $wrong);
    }

    protected function total(array $questionScores): int
    {
        return array_sum($questionScores);
    }
}
