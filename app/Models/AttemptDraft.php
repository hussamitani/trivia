<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * An unsubmitted quiz attempt. Turned into an {@see Attempt} on submit and then deleted.
 * Deliberately not exposed through any Filament resource.
 *
 * @property int $id
 * @property int $quiz_id
 * @property int $user_id
 * @property array<int, int|array<int>|null> $answers question id => selected option id(s); null for an unanswered single-choice question
 * @property array<int, int>|null $flagged ids of the questions flagged for review
 * @property int $current_question
 * @property Carbon $started_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Quiz $quiz
 * @property-read User $user
 */
class AttemptDraft extends Model
{
    protected $fillable = [
        'quiz_id',
        'user_id',
        'answers',
        'flagged',
        'current_question',
        'started_at',
    ];

    protected $casts = [
        'answers' => 'array',
        'flagged' => 'array',
        'current_question' => 'integer',
        'started_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /** Number of questions that have a non-empty answer. */
    public function answeredCount(): int
    {
        return collect($this->answers)
            ->filter(fn ($selected) => $selected !== null && $selected !== [])
            ->count();
    }
}
