<?php

namespace App\Listeners;

use App\Events\QuizAttemptSubmitted;

class CalculateAttemptPointsListener // implements ShouldQueue
{
    /**
     * Score the attempt with the quiz's scoring strategy.
     */
    public function handle(QuizAttemptSubmitted $event): void
    {
        $attempt = $event->attempt;
        $attempt->loadMissing(['quiz.questions.options', 'choices']);

        /** @var array<int, array<int>|null> $selections question id => selected option ids */
        $selections = $attempt->choices->pluck('selected_options', 'question_id')->all();

        $attempt->update([
            'final_score' => $attempt->quiz->scoring_strategy->scorer()->score($attempt->quiz, $selections),
        ]);
    }
}
