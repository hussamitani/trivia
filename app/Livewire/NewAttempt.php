<?php

namespace App\Livewire;

use App\Events\QuizAttemptSubmitted;
use App\Models\Attempt;
use App\Models\AttemptDraft;
use App\Models\Question;
use App\Models\Quiz;
use App\Support\OptionOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

class NewAttempt extends Component
{
    public int $quiz_id;

    public Quiz $quiz;

    public Carbon $started_at;

    /**
     * The question on screen, 1-based, mirrored in the URL as ?q=N so a question can be linked,
     * reloaded and reached with back/forward. Typed loosely because the URL can hold anything;
     * clampQuestionNumber() turns it into a valid int before it is used.
     * Back/forward via `history: true` verified on Livewire 4 (tests/Browser/QuizAttemptTest).
     */
    #[Url(as: 'q', history: true)]
    public int|string $questionNumber = 1;

    /** questionId => optionId (single choice) or [optionId, ...] (multiple choice). */
    public array $answers = [];

    /**
     * Ids of the questions flagged for review. Draft-only: never copied to the attempt.
     * Locked so it only changes through toggleFlag() and skip(), which validate the ids.
     */
    #[Locked]
    public array $flagged = [];

    /** Whether this attempt was restored from a saved draft. */
    public bool $resumed = false;

    public function mount()
    {
        $this->started_at = Carbon::now();
        $this->quiz = Quiz::query()->find($this->quiz_id)
            ->load('questions.options')
            ->load(['attempts' => function ($query) {
                $query->where('user_id', auth()->user()->id);
            }]);

        $draft = $this->findDraft();
        if ($draft) {
            $this->resumed = true;
            $this->started_at = $draft->started_at;
            $this->answers = $draft->answers ?? [];
            $this->flagged = $this->validQuestionIds($draft->flagged ?? []);

            // An explicit ?q= in the link wins; otherwise resume where the user left off.
            if (! request()->has('q')) {
                $this->questionNumber = $draft->current_question + 1;
            }
        }

        // Checkbox groups bound with wire:model need an array to push into; a missing key would
        // make the first checkbox store `true` instead of a list of option ids.
        foreach ($this->quiz->questions as $question) {
            if ($this->isMultiple($question) && ! is_array($this->answers[$question->id] ?? null)) {
                $this->answers[$question->id] = [];
            }
        }

        $this->clampQuestionNumber();
    }

    public function render()
    {
        // Also clamps values that arrived through the URL or a tampered update.
        $this->clampQuestionNumber();

        $index = $this->questionNumber - 1;
        $question = $this->quiz->questions[$index];
        // Per-user answer order. Only the displayed relation is reordered; validation and scoring use ids.
        $question->setRelation('options', OptionOrder::for($question->options, auth()->id(), $this->quiz->getKey(), $question->getKey()));
        $isMultiple = $this->isMultiple($question);
        $selected = $this->answers[$question->id] ?? ($isMultiple ? [] : null);
        $correctCount = $question->options->where('is_correct', true)->count();

        $answered = $this->quiz->questions
            ->map(fn (Question $q) => $this->isAnswered($q))
            ->values();

        $flags = $this->quiz->questions
            ->map(fn (Question $q) => in_array($q->id, $this->flagged, true))
            ->values();

        return view('livewire.new-attempt', [
            'currentQuestion' => $index,
            'question' => $question,
            'isMultiple' => $isMultiple,
            'selected' => $selected,
            'correctCount' => $correctCount,
            'selectionLimitReached' => $isMultiple && is_array($selected) && count($selected) >= $correctCount,
            'total' => $this->quiz->questions->count(),
            'answered' => $answered,
            'answeredCount' => $answered->filter()->count(),
            // 1-based numbers of the questions without an answer, for the submit confirmation.
            'unansweredNumbers' => $answered->reject(fn ($a) => $a)->keys()->map(fn ($i) => $i + 1)->values(),
            // Per-index flags and the 1-based numbers of the flagged questions, like `answered` above.
            'flags' => $flags,
            'questionFlagged' => $flags[$index],
            'flaggedNumbers' => $flags->filter()->keys()->map(fn ($i) => $i + 1)->values(),
            'time' => now()->diff($this->started_at)->format('%H:%I:%S'),
        ]);
    }

    /**
     * Show question $number (1-based). Absolute on purpose: if the same click is queued twice
     * behind a slow request, both requests ask for the same question, so nothing gets skipped.
     */
    public function goTo(int $number): void
    {
        $before = $this->questionNumber;
        $this->questionNumber = $number;
        $this->clampQuestionNumber();

        if ($this->questionNumber !== $before) {
            $this->saveDraft();
            $this->dispatch('question-changed');
        }
    }

    /** Flag or unflag a question for review. Ids that aren't part of this quiz are ignored. */
    public function toggleFlag(int $questionId): void
    {
        if (! $this->quiz->questions->contains('id', $questionId)) {
            return;
        }

        $this->flagged = in_array($questionId, $this->flagged, true)
            ? array_values(array_diff($this->flagged, [$questionId]))
            : [...$this->flagged, $questionId];

        $this->saveDraft();
    }

    /**
     * "Skip for now": flag question $number (1-based) and show the next one. Adds rather than
     * toggles and takes absolute numbers, so two queued clicks from the same render skip once.
     */
    public function skip(int $number): void
    {
        $question = $this->quiz->questions[$number - 1] ?? null;
        $added = $question && ! in_array($question->id, $this->flagged, true);
        if ($added) {
            $this->flagged[] = $question->id;
        }

        $before = $this->questionNumber;
        $this->goTo($number + 1);

        // goTo() only autosaves when the position changed.
        if ($added && $this->questionNumber === $before) {
            $this->saveDraft();
        }
    }

    /** Back/forward in the browser changes ?q= directly. */
    public function updatedQuestionNumber(): void
    {
        $this->clampQuestionNumber();
        $this->saveDraft();
        $this->dispatch('question-changed');
    }

    /**
     * Answers are bound with wire:model.live on native radios and checkboxes. Livewire calls this
     * after each change; it removes anything that isn't an option of that question and enforces
     * the "select a maximum of N" limit, then autosaves.
     */
    public function updatedAnswers($value, $key = null): void
    {
        // Livewire 3 sent "answers.<questionId>"; the Livewire 4 client sends the whole "answers" array
        // ($key === null). Handle both, so every changed answer is validated and saved.
        $questionIds = $key === null
            ? array_keys($this->answers)
            : [(int) explode('.', (string) $key)[0]];

        foreach ($questionIds as $questionId) {
            $question = $this->quiz->questions->firstWhere('id', (int) $questionId);

            if (! $question) {
                unset($this->answers[$questionId]);

                continue;
            }

            $this->answers[$question->id] = $this->normalizeAnswer($question, $this->answers[$questionId] ?? null);
        }

        $this->saveDraft();
    }

    /** Programmatic toggle with the same rules as the form controls. */
    public function toggleOption($questionId, $optionId)
    {
        $question = $this->quiz->questions->firstWhere('id', $questionId);
        if (! $question || ! $question->options->contains('id', $optionId)) {
            return;
        }

        if ($this->isMultiple($question)) {
            $selected = $this->answers[$questionId] ?? [];
            $value = in_array($optionId, $selected)
                ? array_diff($selected, [$optionId])
                : array_merge($selected, [$optionId]);
        } else {
            $value = $optionId;
        }

        $this->answers[$questionId] = $this->normalizeAnswer($question, $value);
        $this->saveDraft();
    }

    public function submit(): void
    {
        // Ensure all questions are present in answers
        foreach ($this->quiz->questions as $question) {
            if (! array_key_exists($question->id, $this->answers)) {
                $this->answers[$question->id] = [];
            }
        }

        $attempt = DB::transaction(function () {
            $attempt = Attempt::create([
                'quiz_id' => $this->quiz->id,
                'user_id' => auth()->user()->id,
                'started_at' => $this->started_at,
                'ended_at' => now(),
            ]);

            foreach ($this->answers as $questionId => $selected) {
                // $selected is either an int (single), array (multiple), or empty array (skipped)
                $attempt->choices()->create([
                    'question_id' => $questionId,
                    'selected_options' => match (true) {
                        is_array($selected) => $selected,
                        $selected === null => [],
                        default => [$selected],
                    },
                ]);
            }

            $this->findDraft()?->delete();

            return $attempt;
        });

        event(new QuizAttemptSubmitted($attempt));
        $this->redirect(route('attempt.view', $attempt->id));
    }

    private function clampQuestionNumber(): void
    {
        $total = max(1, $this->quiz->questions->count());
        $number = is_numeric($this->questionNumber) ? (int) $this->questionNumber : 1;

        $this->questionNumber = min(max($number, 1), $total);
    }

    private function isMultiple(Question $question): bool
    {
        return $question->type->value === 'multiple';
    }

    private function isAnswered(Question $question): bool
    {
        $value = $this->answers[$question->id] ?? null;

        return $value !== null && $value !== '' && $value !== [];
    }

    /** Option ids as ints, only options of this question, and at most N for "select a maximum of N". */
    private function normalizeAnswer(Question $question, mixed $value): int|array|null
    {
        $validIds = $question->options->pluck('id')->all();

        if ($this->isMultiple($question)) {
            $ids = array_values(array_unique(array_map('intval', array_filter((array) $value, 'is_numeric'))));
            $ids = array_values(array_intersect($ids, $validIds));
            $limit = $question->options->where('is_correct', true)->count();

            return array_slice($ids, 0, max(1, $limit));
        }

        $id = is_numeric($value) ? (int) $value : null;

        return in_array($id, $validIds, true) ? $id : null;
    }

    /** @return array<int, int> the given ids that belong to this quiz, as unique ints */
    private function validQuestionIds(array $ids): array
    {
        $valid = $this->quiz->questions->pluck('id')->all();
        $ids = array_map('intval', array_filter($ids, 'is_numeric'));

        return array_values(array_unique(array_intersect($ids, $valid)));
    }

    private function findDraft(): ?AttemptDraft
    {
        return AttemptDraft::query()
            ->where('user_id', auth()->id())
            ->where('quiz_id', $this->quiz->id)
            ->first();
    }

    private function saveDraft(): void
    {
        AttemptDraft::query()->updateOrCreate(
            ['user_id' => auth()->id(), 'quiz_id' => $this->quiz->id],
            [
                'answers' => $this->answers,
                'flagged' => $this->flagged,
                'current_question' => $this->questionNumber - 1,
                'started_at' => $this->started_at,
            ],
        );
    }
}
