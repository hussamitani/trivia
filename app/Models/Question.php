<?php

namespace App\Models;

use App\Enums\QuestionType;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $quiz_id
 * @property string $text
 * @property QuestionType $type
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Choice> $choices
 * @property-read int|null $choices_count
 * @property-read Collection<int, Option> $options
 * @property-read int|null $options_count
 * @property-read Quiz $quiz
 *
 * @method static QuestionFactory factory($count = null, $state = [])
 * @method static Builder<static>|Question newModelQuery()
 * @method static Builder<static>|Question newQuery()
 * @method static Builder<static>|Question query()
 * @method static Builder<static>|Question whereCreatedAt($value)
 * @method static Builder<static>|Question whereId($value)
 * @method static Builder<static>|Question whereQuizId($value)
 * @method static Builder<static>|Question whereSortOrder($value)
 * @method static Builder<static>|Question whereText($value)
 * @method static Builder<static>|Question whereType($value)
 * @method static Builder<static>|Question whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'text',
        'type',
        'sort_order',
    ];

    protected $casts = [
        'type' => QuestionType::class,
        'sort_order' => 'int',
    ];

    /** Points this question is worth: one per correct option. Needs options loaded. */
    public function maxPoints(): int
    {
        return $this->options->where('is_correct', true)->count();
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('sort_order', 'asc');
    }

    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class);
    }
}
