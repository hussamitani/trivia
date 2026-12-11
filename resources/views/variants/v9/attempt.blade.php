<div class="v9-attempt qa-stage" data-qa-stage>
    @include('livewire.attempt.support')

    <div class="v9-meta">
        <div class="v9-pos" aria-hidden="true">Question {{ $currentQuestion + 1 }} of {{ $total }}</div>
        <div class="v9-timer" role="timer" aria-label="Time elapsed">@include('livewire.attempt.clock')</div>
    </div>

    <article aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
        <div class="v9-qhead">
            <div class="v9-qnum v9-display v9-misreg" data-ink="{{ $currentQuestion + 1 }}" aria-hidden="true"><span>{{ $currentQuestion + 1 }}</span></div>
            <div>
                <h1 id="qa-question" data-question-heading tabindex="-1"
                    class="v9-qtext {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v9-qtext--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h1>
                @if($isMultiple)
                    <div class="v9-hint" id="qa-hint">Select a maximum of {{$correctCount}}</div>
                @endif
                @include('livewire.attempt.flag', ['class' => 'v9-btn'])
            </div>
        </div>

        <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
            <div class="v9-options">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                        $isDisabled = $selectionLimitReached && ! $isSelected;
                    @endphp
                    <label wire:key="option-{{ $option->id }}"
                           class="qa-option v9-opt {{ $isSelected ? 'is-selected' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                        @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                        @if($isMultiple)
                            <span class="v9-mark" aria-hidden="true">@if($isSelected)✓@endif</span>
                        @else
                            <span class="v9-mark v9-mark--radio" aria-hidden="true">@if($isSelected)<span class="v9-dot"></span>@endif</span>
                        @endif
                        <span>{{ $option->text }}</span>
                        @include('livewire.attempt.key', ['n' => $loop->iteration])
                    </label>
                @endforeach
            </div>
        </fieldset>
    </article>

    <div class="v9-nav qa-sticky" style="--qa-sticky-bg: var(--v9-paper)">
        @if($currentQuestion === 0)
            <button type="button" class="v9-btn" disabled>Previous</button>
        @else
            <button type="button" class="v9-btn"
                    data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Previous</button>
        @endif
        <div class="qa-moves-end">
            <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
            @if($currentQuestion < $total - 1)
                <button type="button" class="v9-btn"
                        wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                <button type="button" class="v9-btn v9-btn--go" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                        wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next question</button>
            @else
                <button type="button" class="v9-btn v9-btn--go"
                        x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Submit answers</button>
            @endif
        </div>
    </div>
</div>
