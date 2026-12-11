<?php

namespace App\Services\Scoring;

use App\Models\Quiz;

interface Scorer
{
    /**
     * Score a set of picks against a quiz. Needs questions.options loaded on the quiz.
     *
     * @param  array<int, array<int>|int|null>  $selections  question id => selected option id(s); missing or empty means unanswered
     */
    public function score(Quiz $quiz, array $selections): int;
}
