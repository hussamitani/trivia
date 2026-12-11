<?php

namespace App\Models;

use Database\Factories\ChoiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $question_id
 * @property int $attempt_id
 * @property array<array-key, mixed> $selected_options
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Attempt $attempt
 * @property-read Question $question
 *
 * @method static ChoiceFactory factory($count = null, $state = [])
 * @method static Builder<static>|Choice newModelQuery()
 * @method static Builder<static>|Choice newQuery()
 * @method static Builder<static>|Choice query()
 * @method static Builder<static>|Choice whereAttemptId($value)
 * @method static Builder<static>|Choice whereCreatedAt($value)
 * @method static Builder<static>|Choice whereId($value)
 * @method static Builder<static>|Choice whereQuestionId($value)
 * @method static Builder<static>|Choice whereSelectedOptions($value)
 * @method static Builder<static>|Choice whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Choice extends Model
{
    /** @use HasFactory<ChoiceFactory> */
    use HasFactory;

    protected $fillable = [
        'question_id',
        'user_id',
        'selected_options',
    ];

    protected $casts = [
        'selected_options' => 'array',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }
}
