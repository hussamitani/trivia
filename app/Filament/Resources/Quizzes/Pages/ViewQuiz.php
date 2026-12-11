<?php

namespace App\Filament\Resources\Quizzes\Pages;

use App\Filament\Resources\Quizzes\QuizResource;
use App\Models\Quiz;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Quiz $record
 */
class ViewQuiz extends ViewRecord
{
    protected static string $resource = QuizResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('play')
                ->label(__('quiz.actions.play'))
                ->color(Color::Blue)
                ->icon(Heroicon::Bolt)
                ->url(route('quiz.attempt', $this->record)),
            EditAction::make(),
        ];
    }
}
