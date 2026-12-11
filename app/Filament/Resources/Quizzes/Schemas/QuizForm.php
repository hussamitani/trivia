<?php

namespace App\Filament\Resources\Quizzes\Schemas;

use App\Enums\QuestionType;
use App\Enums\ScoringStrategy;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuizForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label(__('quiz.fields.title'))
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label(__('quiz.fields.description'))
                    ->columnSpanFull(),
                Select::make('scoring_strategy')
                    ->label(__('quiz.fields.scoring_strategy'))
                    ->helperText(__('quiz.scoring_strategy_help'))
                    ->options(fn () => ScoringStrategy::labels())
                    ->default(ScoringStrategy::NO_PENALTY->value)
                    ->selectablePlaceholder(false)
                    ->required(),
                Repeater::make('questions')
                    ->label(__('question.plural_model_label'))
                    ->addActionLabel(__('question.actions.add'))
                    ->relationship('questions')
                    ->orderColumn('sort_order')
                    ->collapsible()
                    ->schema([
                        Select::make('type')
                            ->label(__('question.fields.type'))
                            ->options(fn () => QuestionType::labels()),
                        TextInput::make('text')
                            ->label(__('question.fields.text'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Repeater::make('options')
                            ->label(__('option.plural_model_label'))
                            ->addActionLabel(__('option.actions.add'))
                            ->columns(2)
                            ->relationship('options')
                            ->orderColumn('sort_order')
                            ->schema([
                                TextInput::make('text')
                                    ->label(__('option.fields.text'))
                                    ->required()
                                    ->columnSpan(2)
                                    ->maxLength(255),
                                Toggle::make('is_correct')
                                    ->label(__('option.fields.is_correct'))
                                    ->inline(false)
                                    ->required(),
                            ]),
                    ]),
            ])
            ->columns(1);
    }
}
