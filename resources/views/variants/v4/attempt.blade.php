<div class="v4-attempt qa-stage" data-qa-stage>
    @include('livewire.attempt.support')

    <div class="v4-stack">
        {{-- One sheet per card still to come (up to five), so the pile shrinks as you go --}}
        @for($i = min($total - $currentQuestion - 1, 5); $i >= 1; $i--)
            <div class="v4-stack__sheet" style="--i: {{ $i }}; --r: {{ $i % 2 ? 0.7 : -0.5 }}" aria-hidden="true"></div>
        @endfor

        <article class="v4-card" aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
            <div class="v4-card__head">
                <span aria-hidden="true">Question {{ $currentQuestion + 1 }} of {{ $total }}</span>
                <span class="v4-time" role="timer" aria-label="Elapsed time">@include('livewire.attempt.clock')</span>
            </div>
            <div class="v4-card__ruled">
                <h1 id="qa-question" data-question-heading tabindex="-1"
                    class="v4-question {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v4-question--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h1>
                @if($isMultiple)
                    <p class="v4-hint" id="qa-hint">Select a maximum of {{$correctCount}}</p>
                @endif
                @include('livewire.attempt.flag', ['class' => 'v4-hint v4-flag'])

                <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
                    <ul class="v4-options">
                        @foreach($question->options as $option)
                            @php
                                $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                                $isDisabled = $selectionLimitReached && ! $isSelected;
                            @endphp
                            <li wire:key="option-{{ $option->id }}">
                                <label class="qa-option v4-opt {{ $isSelected ? 'is-selected' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                                    @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                                    <span class="v4-opt__tab" aria-hidden="true">
                                        <span class="v4-mark {{ $isMultiple ? 'v4-mark--check' : 'v4-mark--radio' }}">{{ $isMultiple ? '✓' : '' }}</span>
                                    </span>
                                    <span class="v4-opt__text">{{ $option->text }}</span>
                                    <span class="qa-v4-key">@include('livewire.attempt.key', ['n' => $loop->iteration])</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </fieldset>
            </div>
        </article>
    </div>

    <p class="v4-stack__count" aria-hidden="true">
        @if($currentQuestion < $total - 1)
            {{ $total - $currentQuestion - 1 }} {{ $total - $currentQuestion - 1 === 1 ? 'card' : 'cards' }} left in the stack
        @else
            Last card
        @endif
    </p>

    <div class="v4-controls qa-sticky" style="--qa-sticky-bg: var(--v4-desk)">
        @if($currentQuestion === 0)
            <button type="button" class="v4-btn v4-btn--back" disabled>Previous card</button>
        @else
            <button type="button" class="v4-btn v4-btn--back"
                    data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Previous card</button>
        @endif
        <div class="qa-moves-end">
            <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
            @if($currentQuestion < $total - 1)
                <button type="button" class="v4-btn v4-btn--back"
                        wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                <button type="button" class="v4-btn v4-btn--next" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                        wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next card</button>
            @else
                <button type="button" class="v4-btn v4-btn--submit"
                        x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Submit answers</button>
            @endif
        </div>
    </div>
    <style>
        /* v4 options stretch their tab to full height, so the key hint needs its own centred box. */
        .qa-v4-key { display: flex; align-items: center; padding-right: .75rem; margin-left: auto; }
        /* The flag toggle is written on the card like the hint, one ruled line high. */
        .v4-card__ruled .qa-flag-row { margin: 0; }
        .v4-flag { font-family: 'Kalam', cursive; font-size: 1.0625rem; line-height: var(--v4-line); background: none; border: 0; padding: 0; cursor: pointer; text-decoration: underline; text-underline-offset: 3px; }
        .v4-flag:focus-visible { outline: 2px solid var(--v4-ink); outline-offset: 2px; }
        /* The controls sit on the dark desk, not on the card: use the light text of the v4 buttons. */
        .v4-controls .qa-count { color: #fff; opacity: .9; }
    </style>
</div>
