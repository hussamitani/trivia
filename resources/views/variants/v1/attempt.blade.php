<div class="qa-stage" data-qa-stage>
    @include('livewire.attempt.support')

    <div class="v1-clock">
        <div class="v1-clock-housing" role="timer" aria-label="Time elapsed">
            <span class="v1-clock-digits">@include('livewire.attempt.clock')</span>
        </div>
        <div class="v1-clock-caption" aria-hidden="true">
            Question {{ $currentQuestion + 1 }} of {{ $total }}
        </div>
    </div>

    <article aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
        <h1 id="qa-question" data-question-heading tabindex="-1"
            class="v1-question {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v1-question--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h1>
        @if($isMultiple)
            <p class="v1-hint" id="qa-hint">Select a maximum of {{$correctCount}}</p>
        @endif
        @include('livewire.attempt.flag', ['class' => 'v1-btn', 'row' => 'qa-flag-row--center'])

        <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
            <div class="v1-panels">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                        $isDisabled = $selectionLimitReached && ! $isSelected;
                    @endphp
                    <label wire:key="option-{{ $option->id }}"
                           class="qa-option v1-panel {{ $isSelected ? 'is-selected' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                        @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                        <span class="v1-lamp {{ $isMultiple ? 'v1-lamp-check' : 'v1-lamp-radio' }}" aria-hidden="true"></span>
                        <span>{{ $option->text }}</span>
                        @include('livewire.attempt.key', ['n' => $loop->iteration])
                    </label>
                @endforeach
            </div>
        </fieldset>
    </article>

    <div class="v1-controls qa-sticky" style="--qa-sticky-bg: var(--v1-set)">
        @if($currentQuestion === 0)
            <button type="button" class="v1-btn" disabled>Previous</button>
        @else
            <button type="button" class="v1-btn"
                    data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Previous</button>
        @endif
        <div class="qa-moves-end">
            <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
            @if($currentQuestion < $total - 1)
                <button type="button" class="v1-btn"
                        wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                <button type="button" class="v1-btn v1-btn-go" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                        wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next question</button>
            @else
                <button type="button" class="v1-btn v1-btn-go"
                        x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Submit answers</button>
            @endif
        </div>
    </div>
</div>
