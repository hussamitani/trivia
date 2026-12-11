<?php

use App\Enums\QuestionType;

return [
    'model_label' => 'Question',
    'plural_model_label' => 'Questions',

    'fields' => [
        'type' => 'Type',
        'text' => 'Question',
    ],

    'actions' => [
        'add' => 'Add question',
    ],

    // Labels of the QuestionType enum (see App\Enums\Traits\ToLabels).
    'type' => [
        QuestionType::BOOLEAN->value => 'True or False',
        QuestionType::SINGLE_CHOICE->value => 'Single correct answer',
        QuestionType::MULTIPLE_CHOICE->value => 'Multiple correct answers',
    ],
];
