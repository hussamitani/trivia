<?php

use App\Enums\ScoringStrategy;

return [
    'model_label' => 'Quiz',
    'plural_model_label' => 'Quizze',
    'navigation_label' => 'Quizze',

    'fields' => [
        'title' => 'Titel',
        'description' => 'Beschreibung',
        'scoring_strategy' => 'Wertung',
        'questions_count' => 'Fragen',
        'attempts_count' => 'Versuche',
        'created_at' => 'Erstellt am',
        'updated_at' => 'Geändert am',
    ],

    // Labels des ScoringStrategy-Enums (siehe App\Enums\Traits\ToLabels).
    'scoring_strategies' => [
        ScoringStrategy::NO_PENALTY->value => 'Ohne Abzug: +1 pro richtiger Antwort',
        ScoringStrategy::PENALTY_PER_QUESTION->value => 'Mit Abzug: +1 / −1, jede Frage mindestens 0',
        ScoringStrategy::PENALTY_PER_QUIZ->value => 'Mit Abzug: +1 / −1, nur die Summe mindestens 0',
    ],

    'scoring_strategy_help' => 'Jede richtige Antwort zählt 1 Punkt. Mit Abzug kostet jede gewählte falsche Antwort 1 Punkt.',

    // Wird Spielenden während und nach einem Versuch angezeigt.
    'scoring_hints' => [
        ScoringStrategy::NO_PENALTY->value => 'Jede richtige Antwort bringt 1 Punkt. Falsche Antworten kosten nichts.',
        ScoringStrategy::PENALTY_PER_QUESTION->value => 'Jede richtige Antwort bringt 1 Punkt, jede falsche kostet 1. Eine Frage zählt nie weniger als 0.',
        ScoringStrategy::PENALTY_PER_QUIZ->value => 'Jede richtige Antwort bringt 1 Punkt, jede falsche kostet 1, auch unter 0 pro Frage. Die Gesamtpunktzahl fällt nie unter 0.',
    ],

    'actions' => [
        'play' => 'Los geht’s',
    ],
];
