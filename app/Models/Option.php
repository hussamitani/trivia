<?php

namespace App\Models;

use Database\Factories\OptionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $question_id
 * @property string $text
 * @property bool $is_correct
 * @property int $sort_order
 * @property int $points
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Question $question
 *
 * @method static OptionFactory factory($count = null, $state = [])
 * @method static Builder<static>|Option newModelQuery()
 * @method static Builder<static>|Option newQuery()
 * @method static Builder<static>|Option query()
 * @method static Builder<static>|Option whereCreatedAt($value)
 * @method static Builder<static>|Option whereId($value)
 * @method static Builder<static>|Option whereIsCorrect($value)
 * @method static Builder<static>|Option wherePoints($value)
 * @method static Builder<static>|Option whereQuestionId($value)
 * @method static Builder<static>|Option whereSortOrder($value)
 * @method static Builder<static>|Option whereText($value)
 * @method static Builder<static>|Option whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Option extends Model
{
    /** @use HasFactory<OptionFactory> */
    use HasFactory;

    protected $fillable = [
        'question_id',
        'text',
        'is_correct',
        'sort_order',
        'points',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    protected $hidden = [
        // 'is_correct',
        // 'points'
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
