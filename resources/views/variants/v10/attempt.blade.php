<div class="qa-stage" data-qa-stage>
    @include('livewire.attempt.support')

    {{-- The board header: quiz title and timer. The squares moved to the shared navigator on the left. --}}
    <header class="v10-board">
        <div class="v10-board-top">
            <div class="v10-board-title">{{ $quiz->title }}</div>
            <div class="v10-timer" role="timer" aria-label="Time elapsed">
                <svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><circle cx="7" cy="7" r="5.75" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M7 4v3.2l2 1.3" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
                @include('livewire.attempt.clock')
            </div>
        </div>
    </header>

    {{-- The drawn card and its answer tokens: one article, one fieldset named by the question. --}}
    <article aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
        <div class="v10-cardwrap">
            <div class="v10-card">
                <p class="v10-card-meta" aria-hidden="true">Question {{ $currentQuestion + 1 }} of {{ $total }}</p>
                <h2 id="qa-question" data-question-heading tabindex="-1"
                    class="v10-question {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v10-question--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h2>
                @if($isMultiple)
                    <div class="v10-hint" id="qa-hint">
                        <svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><rect x="1" y="1" width="12" height="12" rx="3" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M4 7.2l2 1.9 4-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Select a maximum of {{$correctCount}}
                    </div>
                @endif
                @include('livewire.attempt.flag', ['class' => 'v10-hint v10-flag'])
            </div>
        </div>

        <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
            <div class="v10-tokens">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                        $isDisabled = $selectionLimitReached && ! $isSelected;
                    @endphp
                    <label wire:key="option-{{ $option->id }}"
                           class="qa-option v10-token {{ $isSelected ? 'v10-token--on' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                        @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                        <span class="v10-mark {{ $isMultiple ? 'v10-mark--chip' : 'v10-mark--coin' }}" aria-hidden="true">
                            @if($isSelected)
                                @if($isMultiple)
                                    <svg viewBox="0 0 16 16"><path d="M3 8.5l3.2 3L13 4.5" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @else
                                    <span class="v10-dot"></span>
                                @endif
                            @endif
                        </span>
                        <span>{{ $option->text }}</span>
                        @include('livewire.attempt.key', ['n' => $loop->iteration])
                    </label>
                @endforeach
            </div>
        </fieldset>
    </article>

    <div class="v10-moves qa-sticky" style="--qa-sticky-bg: var(--v10-base)">
        @if($currentQuestion === 0)
            <button type="button" class="v10-move v10-move--back" disabled>Back</button>
        @else
            <button type="button" class="v10-move v10-move--back"
                    data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Back</button>
        @endif
        <div class="qa-moves-end">
            <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
            @if($currentQuestion < $total - 1)
                <button type="button" class="v10-move v10-move--back"
                        wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                <button type="button" class="v10-move v10-move--next" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                        wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">
                    Next question
                </button>
            @else
                <button type="button" class="v10-move v10-move--done"
                        x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">
                    Submit answers
                </button>
            @endif
        </div>
    </div>
</div>
