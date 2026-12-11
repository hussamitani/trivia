<div class="qa-stage" data-qa-stage>
    @include('livewire.attempt.support')

    <div class="v7-marquee">
        <div class="v7-pixel v7-pos" aria-hidden="true">
            Question <strong>{{ $currentQuestion + 1 }}</strong> of {{ $total }}
        </div>
        <div class="v7-pixel v7-clock v7-pixbox" role="timer" aria-label="Time elapsed">
            <span class="v7-clock-label" aria-hidden="true">Time</span>@include('livewire.attempt.clock')
        </div>
        <div class="v7-meter v7-pixbox" aria-hidden="true">
            <div class="v7-meter-fill" style="width: {{ ($currentQuestion + 1) / max(1, $total) * 100 }}%"></div>
        </div>
    </div>

    <article aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
        <h1 id="qa-question" data-question-heading tabindex="-1"
            class="v7-question {{ \Illuminate\Support\Str::length($question->text) > 120 ? 'v7-question--long' : '' }}"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h1>
        @if($isMultiple)
            <p class="v7-pixel v7-hint" id="qa-hint">Select a maximum of {{$correctCount}}</p>
        @endif
        @include('livewire.attempt.flag', ['class' => 'v7-btn'])

        <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
            <div class="v7-options">
                @foreach($question->options as $option)
                    @php
                        $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                        $isDisabled = $selectionLimitReached && ! $isSelected;
                    @endphp
                    <label wire:key="option-{{ $option->id }}"
                           class="qa-option v7-opt {{ $isSelected ? 'is-selected' : '' }} {{ $isDisabled ? 'is-disabled' : '' }}">
                        @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                        <span class="v7-cursor" aria-hidden="true"></span>
                        @if($isMultiple)
                            <span class="v7-mark v7-mark-multi" aria-hidden="true"><span class="v7-mark-check">&#10003;</span></span>
                        @else
                            <span class="v7-mark v7-mark-single" aria-hidden="true"></span>
                        @endif
                        <span class="v7-opt-text">{{ $option->text }}</span>
                        @include('livewire.attempt.key', ['n' => $loop->iteration])
                    </label>
                @endforeach
            </div>
        </fieldset>
    </article>

    <div class="v7-controls qa-sticky" style="--qa-sticky-bg: var(--v7-screen)">
        @if($currentQuestion === 0)
            <button type="button" class="v7-btn" disabled>Back</button>
        @else
            <button type="button" class="v7-btn"
                    data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Back</button>
        @endif
        <div class="qa-moves-end">
            <p class="qa-count v7-pixel">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
            @if($currentQuestion < $total - 1)
                <button type="button" class="v7-btn"
                        wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                <button type="button" class="v7-btn v7-btn-go" data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                        wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next</button>
            @else
                <button type="button" class="v7-btn v7-btn-submit"
                        x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Submit answers</button>
            @endif
        </div>
    </div>
</div>
