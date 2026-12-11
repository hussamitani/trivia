<?php

namespace App\Models;

use App\Enums\ScoringStrategy;
use Database\Factories\QuizFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property ScoringStrategy $scoring_strategy
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Attempt> $attempts
 * @property-read int|null $attempts_count
 * @property-read Collection<int, Question> $questions
 * @property-read int|null $questions_count
 *
 * @method static QuizFactory factory($count = null, $state = [])
 * @method static Builder<static>|Quiz newModelQuery()
 * @method static Builder<static>|Quiz newQuery()
 * @method static Builder<static>|Quiz query()
 * @method static Builder<static>|Quiz whereCreatedAt($value)
 * @method static Builder<static>|Quiz whereDescription($value)
 * @method static Builder<static>|Quiz whereId($value)
 * @method static Builder<static>|Quiz whereTitle($value)
 * @method static Builder<static>|Quiz whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Quiz extends Model
{
    /** @use HasFactory<QuizFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'scoring_strategy',
    ];

    protected $casts = [
        'scoring_strategy' => ScoringStrategy::class,
    ];

    protected $attributes = [
        'scoring_strategy' => 'no_penalty',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    /** Highest possible score under every strategy: one point per correct option. Needs questions.options loaded. */
    public function maxScore(): int
    {
        return $this->questions->sum(fn (Question $question) => $question->maxPoints());
    }
}
