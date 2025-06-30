<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $id
 * @property int $flashcard_id
 * @property int $user_id
 * @property int $progress
 * @property int $streak
 * @property string $last_reviewed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Flashcard $flashcard
 * @property-read \App\Models\User $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereFlashcardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereLastReviewedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereProgress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereStreak($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FlashcardProgress whereUserId($value)
 *
 * @mixin \Eloquent
 */
class FlashcardProgress extends Pivot
{
    protected $fillable = [
        'flashcard_id',
        'user_id',
        'progress',
        'streak',
        'last_reviewed_at',
    ];

    public function flashcard(): BelongsTo
    {
        return $this->belongsTo(Flashcard::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deck(): BelongsTo
    {
        return $this->flashcard->deck();
    }
}
