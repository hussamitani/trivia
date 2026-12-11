<?php

use App\Enums\ScoringStrategy;

return [
    'model_label' => 'Quiz',
    'plural_model_label' => 'Quizzes',
    'navigation_label' => 'Quizzes',

    'fields' => [
        'title' => 'Title',
        'description' => 'Description',
        'scoring_strategy' => 'Scoring',
        'questions_count' => 'Questions',
        'attempts_count' => 'Attempts',
        'created_at' => 'Created at',
        'updated_at' => 'Updated at',
    ],

    // Labels of the ScoringStrategy enum (see App\Enums\Traits\ToLabels).
    'scoring_strategies' => [
        ScoringStrategy::NO_PENALTY->value => 'No penalty: +1 per correct answer',
        ScoringStrategy::PENALTY_PER_QUESTION->value => 'Penalty: +1 / −1, each question at least 0',
        ScoringStrategy::PENALTY_PER_QUIZ->value => 'Penalty: +1 / −1, only the total at least 0',
    ],

    'scoring_strategy_help' => 'Every correct answer is worth 1 point. With a penalty, every wrong answer picked costs 1 point.',

    // Shown to players during and after an attempt.
    'scoring_hints' => [
        ScoringStrategy::NO_PENALTY->value => 'Each correct answer earns 1 point. Wrong answers cost nothing.',
        ScoringStrategy::PENALTY_PER_QUESTION->value => 'Each correct answer earns 1 point, each wrong answer costs 1. A question never scores below 0.',
        ScoringStrategy::PENALTY_PER_QUIZ->value => 'Each correct answer earns 1 point, each wrong answer costs 1, even below 0 on a question. Your total never drops below 0.',
    ],

    'actions' => [
        'play' => "Let's play",
    ],
];
