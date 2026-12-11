<?php

namespace App\Support;

use App\Models\Option;
use Illuminate\Database\Eloquent\Collection;
use Random\Engine\Xoshiro256StarStar;
use Random\Randomizer;

/**
 * The order in which one user sees the answer options of one question.
 *
 * Deterministic: the same user always gets the same order for a question (on every page load, after a
 * reload, on the results page), while different users get different orders. Any permutation can occur:
 * the seed is a SHA-256 of user, quiz and question (256 bits feeding a seeded Xoshiro256** engine), and
 * Randomizer::shuffleArray() is an unbiased Fisher–Yates shuffle. The ids are only hashed as strings,
 * so integer ids and UUIDs both work.
 */
final class OptionOrder
{
    /**
     * @param  Collection<int, Option>  $options
     * @return Collection<int, Option>
     */
    public static function for(Collection $options, int|string $userId, int|string $quizId, int|string $questionId): Collection
    {
        // Start from a fixed order (by id), so reordering options in the admin doesn't reshuffle them for users.
        $sorted = $options->sortBy(fn (Option $option) => (string) $option->getKey(), SORT_NATURAL)->values();

        $seed = hash('sha256', implode('|', ['option-order', $userId, $quizId, $questionId]), true);
        $randomizer = new Randomizer(new Xoshiro256StarStar($seed));

        $positions = $randomizer->shuffleArray(range(0, max(0, $sorted->count() - 1)));

        return new Collection(array_map(fn (int $i) => $sorted[$i], $sorted->isEmpty() ? [] : $positions));
    }
}
