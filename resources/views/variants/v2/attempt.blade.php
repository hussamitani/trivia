<article class="v2-attempt" aria-labelledby="qa-question">
    @include('livewire.attempt.support')

    <section class="v2-board" wire:key="question-{{ $question->id }}">
        <div class="v2-board-meta">
            <span aria-hidden="true">Question {{ $currentQuestion + 1 }} of {{ $total }}</span>
            <span class="v2-clock" role="timer" aria-label="Time elapsed">@include('livewire.attempt.clock')</span>
        </div>
        <h1 id="qa-question" data-question-heading tabindex="-1"
            class="v2-question {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v2-question--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h1>
        @if($isMultiple)
            <p class="v2-hint" id="qa-hint">Select a maximum of {{$correctCount}}</p>
        @endif
    </section>

    <div class="v2-sheet qa-stage" data-qa-stage>
        @include('livewire.attempt.flag', ['class' => 'v2-btn v2-btn--ghost'])

        <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
            <ul class="v2-options">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                        $isDisabled = $selectionLimitReached && ! $isSelected;
                    @endphp
                    <li wire:key="option-{{ $option->id }}">
                        <label class="qa-option v2-opt {{ $isMultiple ? 'v2-opt--multi' : 'v2-opt--single' }} {{ $isSelected ? 'is-selected' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                            @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                            <span class="v2-box" aria-hidden="true"></span>
                            <span class="v2-opt-text">{{ $option->text }}</span>
                            @include('livewire.attempt.key', ['n' => $loop->iteration])
                        </label>
                    </li>
                @endforeach
            </ul>
        </fieldset>

        <div class="v2-nav qa-sticky" style="--qa-sticky-bg: var(--v2-paper)">
            @if($currentQuestion === 0)
                <button type="button" class="v2-btn v2-btn--ghost" disabled>Previous question</button>
            @else
                <button type="button" class="v2-btn v2-btn--ghost"
                        data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Previous question</button>
            @endif
            <div class="qa-moves-end">
                <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
                @if($currentQuestion < $total - 1)
                    <button type="button" class="v2-btn v2-btn--ghost"
                            wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                    <button type="button" class="v2-btn v2-btn--go" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                            wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next question</button>
                @else
                    <button type="button" class="v2-btn v2-btn--go v2-btn--hand-in"
                            x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Hand in answers</button>
                @endif
            </div>
        </div>
    </div>
</article>
