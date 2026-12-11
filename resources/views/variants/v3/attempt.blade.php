<div class="qa-stage" data-qa-stage>
    @include('livewire.attempt.support')

    <div class="v3-fieldrow">
        <div class="v3-field" style="flex-grow: 3">
            <span class="v3-field-label">Quiz</span>
            <span class="v3-field-box">{{ $quiz->title }}</span>
        </div>
        <div class="v3-field" aria-hidden="true">
            <span class="v3-field-label">Position</span>
            <span class="v3-field-box">Question {{ $currentQuestion + 1 }} of {{ $total }}</span>
        </div>
        <div class="v3-field">
            <span class="v3-field-label" id="qa-time-label">Time elapsed</span>
            <span class="v3-field-box" role="timer" aria-labelledby="qa-time-label">@include('livewire.attempt.clock')</span>
        </div>
    </div>

    <article aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
        <h1 id="qa-question" data-question-heading tabindex="-1"
            class="v3-question {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v3-question--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h1>
        @if($isMultiple)
            <p class="v3-hint" id="qa-hint">Fill the square boxes. Select a maximum of {{$correctCount}}</p>
        @else
            <p class="v3-hint" id="qa-hint">Fill one round bubble.</p>
        @endif
        @include('livewire.attempt.flag', ['class' => 'v3-btn'])

        <fieldset class="qa-fieldset" aria-labelledby="qa-question" aria-describedby="qa-hint">
            <div class="v3-options">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                        $isDisabled = $selectionLimitReached && ! $isSelected;
                        $letter = chr(65 + $loop->index);
                    @endphp
                    <label wire:key="option-{{ $option->id }}"
                           class="qa-option v3-option {{ $isSelected ? 'is-selected' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                        @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                        <span class="v3-bubble {{ $isMultiple ? 'v3-square' : '' }}" aria-hidden="true">{{ $letter }}</span>
                        <span class="v3-option-text">{{ $option->text }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    </article>

    <div class="v3-nav qa-sticky" style="--qa-sticky-bg: var(--v3-stock)">
        @if($currentQuestion === 0)
            <button type="button" class="v3-btn" disabled>Previous question</button>
        @else
            <button type="button" class="v3-btn"
                    data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Previous question</button>
        @endif
        <div class="qa-moves-end">
            <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
            @if($currentQuestion < $total - 1)
                <button type="button" class="v3-btn"
                        wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                <button type="button" class="v3-btn v3-btn-primary" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                        wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next question</button>
            @else
                <button type="button" class="v3-btn v3-btn-primary"
                        x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Submit answers</button>
            @endif
        </div>
    </div>
</div>
