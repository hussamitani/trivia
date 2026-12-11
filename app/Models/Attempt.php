<?php

namespace App\Models;

use Database\Factories\AttemptFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $quiz_id
 * @property int $user_id
 * @property Carbon $started_at
 * @property Carbon|null $ended_at
 * @property int|null $final_score
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Choice> $choices
 * @property-read int|null $choices_count
 * @property-read Quiz $quiz
 * @property-read User $user
 * @property-read int $max_score highest possible score of the quiz
 * @property-read int|null $score_percent final score as 0–100 of max_score, null when unscored
 *
 * @method static AttemptFactory factory($count = null, $state = [])
 * @method static Builder<static>|Attempt newModelQuery()
 * @method static Builder<static>|Attempt newQuery()
 * @method static Builder<static>|Attempt query()
 * @method static Builder<static>|Attempt whereCreatedAt($value)
 * @method static Builder<static>|Attempt whereEndedAt($value)
 * @method static Builder<static>|Attempt whereFinalScore($value)
 * @method static Builder<static>|Attempt whereId($value)
 * @method static Builder<static>|Attempt whereQuizId($value)
 * @method static Builder<static>|Attempt whereStartedAt($value)
 * @method static Builder<static>|Attempt whereUpdatedAt($value)
 * @method static Builder<static>|Attempt whereUserId($value)
 *
 * @mixin \Eloquent
 */
class Attempt extends Model
{
    /** @use HasFactory<AttemptFactory> */
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'user_id',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    /** @return Attribute<int, never> Needs quiz.questions.options loaded. */
    protected function maxScore(): Attribute
    {
        return Attribute::make(get: fn (): int => $this->quiz->maxScore());
    }

    /** @return Attribute<int|null, never> Needs quiz.questions.options loaded. */
    protected function scorePercent(): Attribute
    {
        return Attribute::make(get: function (): ?int {
            $max = $this->max_score;

            if ($this->final_score === null || $max <= 0) {
                return null;
            }

            return (int) round(max(0, min(1, $this->final_score / $max)) * 100);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class);
    }
}
