<?php

namespace App\Services\Scoring;

/** +1 per correct pick, wrong picks cost nothing. */
class NoPenaltyScorer extends AbstractScorer
{
    protected function scoreQuestion(int $correct, int $wrong): int
    {
        return $correct;
    }

    protected function total(array $questionScores): int
    {
        return array_sum($questionScores);
    }
}
