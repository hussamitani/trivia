<?php

namespace App\Filament\Resources\Quizzes\RelationManagers;

use App\Events\QuizAttemptSubmitted;
use App\Models\Attempt;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class AttemptsRelationManager extends RelationManager
{
    protected static string $relationship = 'attempts';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('attempt.plural_model_label');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('started_at')
                    ->label(__('attempt.fields.started_at'))
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label(__('attempt.fields.user')),
                TextEntry::make('started_at')
                    ->label(__('attempt.fields.started_at'))
                    ->date('d.m.Y H:i'),
                RepeatableEntry::make('choices')
                    ->label(__('attempt.fields.choices'))
                    ->schema([
                        TextEntry::make('question.text')
                            ->label(__('attempt.fields.question')),
                        TextEntry::make('selected_options')
                            ->label(__('attempt.fields.selected_options')),
                    ])
                    ->columns(2)
                    ->columnSpan(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modelLabel(__('attempt.model_label'))
            ->pluralModelLabel(__('attempt.plural_model_label'))
            ->recordTitleAttribute('started_at')
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('attempt.fields.user')),
                TextColumn::make('started_at')
                    ->label(__('attempt.fields.started_at')),
                TextColumn::make('final_score')
                    ->label(__('attempt.fields.final_score')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                Action::make('calculate')
                    ->label(__('attempt.actions.calculate'))
                    ->action(fn (Attempt $record) => event(new QuizAttemptSubmitted($record))),
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
