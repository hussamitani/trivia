<?php

return [
    'model_label' => 'Attempt',
    'plural_model_label' => 'Attempts',

    'fields' => [
        'user' => 'User',
        'started_at' => 'Started at',
        'final_score' => 'Score',
        'choices' => 'Answers given',
        'question' => 'Question',
        'selected_options' => 'Selected answers',
    ],

    'actions' => [
        'calculate' => 'Recalculate score',
    ],
];
