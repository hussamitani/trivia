<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Livewire\NewAttempt;
use App\Models\Attempt;
use App\Models\Option;
use App\Models\Quiz;
use App\Models\User;
use App\Support\OptionOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OptionOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_user_and_question_always_get_the_same_order(): void
    {
        $options = $this->makeOptions(6);

        $first = OptionOrder::for($options, 7, 3, 11)->modelKeys();

        for ($i = 0; $i < 5; $i++) {
            $this->assertSame($first, OptionOrder::for($options, 7, 3, 11)->modelKeys());
        }
    }

    public function test_input_order_does_not_matter(): void
    {
        $options = $this->makeOptions(5);

        $this->assertSame(
            OptionOrder::for($options, 7, 3, 11)->modelKeys(),
            OptionOrder::for($options->reverse()->values(), 7, 3, 11)->modelKeys(),
        );
    }

    public function test_every_permutation_occurs_and_roughly_evenly(): void
    {
        // 4 options have 24 orders. Across 4,800 users each should appear about 200 times.
        $options = $this->makeOptions(4);
        $counts = [];

        for ($user = 1; $user <= 4800; $user++) {
            $key = implode(',', OptionOrder::for($options, $user, 1, 1)->modelKeys());
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        $this->assertCount(24, $counts, 'all 24 orders are reachable');
        $this->assertGreaterThan(140, min($counts), 'no order is starved');
        $this->assertLessThan(260, max($counts), 'no order dominates');
    }

    public function test_it_is_not_a_rotation(): void
    {
        // A "shift by user id" scheme can only produce n of the n! orders; with 3 options that's 3 of 6.
        $options = $this->makeOptions(3);
        $orders = collect(range(1, 200))
            ->map(fn ($user) => implode(',', OptionOrder::for($options, $user, 1, 1)->modelKeys()))
            ->unique();

        $this->assertCount(6, $orders);
    }

    public function test_uuid_ids_work(): void
    {
        $options = $this->makeOptions(4);

        $order = OptionOrder::for($options, '9b2f6c1e-3a4d-4e5f-8a9b-0c1d2e3f4a5b', 'quiz-uuid', 'question-uuid');

        $this->assertEqualsCanonicalizing($options->modelKeys(), $order->modelKeys());
    }

    public function test_quiz_page_and_results_page_show_the_same_order(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create();
        $question = $quiz->questions()->create(['text' => 'Pick one', 'type' => QuestionType::SINGLE_CHOICE]);
        foreach (range(1, 6) as $n) {
            $question->options()->create(['text' => "Answer {$n}", 'is_correct' => $n === 1, 'points' => $n === 1 ? 1 : 0]);
        }

        $expected = OptionOrder::for($question->options()->get(), $user->id, $quiz->id, $question->id)
            ->map(fn (Option $o) => $o->text)->all();

        Livewire::actingAs($user)->test(NewAttempt::class, ['quiz_id' => $quiz->id])
            ->assertSeeInOrder($expected);

        $attempt = Attempt::create(['quiz_id' => $quiz->id, 'user_id' => $user->id, 'started_at' => now()->subMinute(), 'ended_at' => now()]);
        $this->actingAs($user)->get(route('attempt.view', $attempt))->assertOk()->assertSeeInOrder($expected);
    }

    /** @return Collection<int, Option> */
    private function makeOptions(int $count): Collection
    {
        return new Collection(array_map(function (int $id) {
            $option = new Option(['text' => "Option {$id}"]);
            $option->id = $id;

            return $option;
        }, range(1, $count)));
    }
}
