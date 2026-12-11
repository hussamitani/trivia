<?php

namespace App\Services\Scoring;

use App\Models\Quiz;

/**
 * Counts correct and wrong picks per question; subclasses decide what they are worth.
 * Picks that don't belong to the question are ignored, duplicates count once.
 */
abstract class AbstractScorer implements Scorer
{
    public function score(Quiz $quiz, array $selections): int
    {
        $questionScores = [];

        foreach ($quiz->questions as $question) {
            $picked = array_unique(array_map('intval', (array) ($selections[$question->id] ?? [])));

            if ($picked === []) {
                $questionScores[] = 0; // unanswered

                continue;
            }

            $options = $question->options->whereIn('id', $picked);
            $correct = $options->where('is_correct', true)->count();
            $wrong = $options->where('is_correct', false)->count();

            $questionScores[] = $this->scoreQuestion($correct, $wrong);
        }

        return $this->total($questionScores);
    }

    abstract protected function scoreQuestion(int $correct, int $wrong): int;

    /** @param  array<int, int>  $questionScores */
    abstract protected function total(array $questionScores): int;
}
