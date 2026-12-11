<?php

use App\Enums\QuestionType;

return [
    'model_label' => 'Frage',
    'plural_model_label' => 'Fragen',

    'fields' => [
        'type' => 'Typ',
        'text' => 'Frage',
    ],

    'actions' => [
        'add' => 'Frage hinzufügen',
    ],

    // Labels of the QuestionType enum (see App\Enums\Traits\ToLabels).
    'type' => [
        QuestionType::BOOLEAN->value => 'Wahr oder falsch',
        QuestionType::SINGLE_CHOICE->value => 'Eine richtige Antwort',
        QuestionType::MULTIPLE_CHOICE->value => 'Mehrere richtige Antworten',
    ],
];
