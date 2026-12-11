<div>
    {{-- Livewire needs this plain root <div> on the first line: it stamps wire:id onto the first tag that starts a line. --}}
    @php $design = (int) ($quizVariant ?? 0); @endphp
    {{-- Every design: question navigator on the left, the design's own question view on the right. --}}
    <div class="qa-shell" data-design="{{ $design }}">
    {{-- First focusable element, so keyboard users don't have to tab through every navigator square. --}}
    <a href="#qa-question" class="qa-skip-link">Skip to question</a>
    @include('livewire.attempt.navigator')
    <div class="qa-main">
    @if($design)
        @include("variants.v{$design}.attempt")
    @else
    <div class="qa-stage" data-qa-stage>
        @include('livewire.attempt.support')

        <h1 class="mb-1 text-2xl font-bold text-center text-indigo-700">{{ $quiz->title }}</h1>
        <div class="mb-4 text-xs text-center text-gray-500">
            @if($resumed)
                Welcome back — your saved progress was restored.
            @endif
            Your progress is saved automatically.
            <a href="{{ route('profile') }}" class="underline hover:text-indigo-600">My profile</a>
        </div>
        <div class="mb-2 text-right text-gray-500" role="timer" aria-label="Time elapsed">
            @include('livewire.attempt.clock')
        </div>
        <div class="mb-4 text-gray-600 text-center" aria-hidden="true">
            Question {{ $currentQuestion + 1 }} of {{ $total }}
        </div>
        <article class="mb-6" aria-labelledby="qa-question" wire:key="question-{{ $question->id }}">
            <h2 id="qa-question" data-question-heading tabindex="-1" class="font-semibold mb-4 text-center text-3xl"><span class="qa-sr">Question {{ $currentQuestion + 1 }} of {{ $total }}: </span>{{ $question->text }}</h2>
            @if($isMultiple)
                <div class="text-sm font-light text-center" id="qa-hint">
                    Select a maximum of {{$correctCount}}
                </div>
            @endif
            @include('livewire.attempt.flag', ['class' => 'px-4 py-2 bg-gray-200 rounded hover:bg-gray-300', 'row' => 'qa-flag-row--center'])
            <br>
            <fieldset class="qa-fieldset" aria-labelledby="qa-question" @if($isMultiple) aria-describedby="qa-hint" @endif>
                <div class="flex flex-col gap-3">
                    @foreach($question->options as $option)
                        @php
                            $isSelected = $isMultiple ? in_array($option->id, $selected ?? []) : ($selected == $option->id);
                            $isDisabled = $selectionLimitReached && ! $isSelected;
                        @endphp
                        <label wire:key="option-{{ $option->id }}"
                               class="qa-option qa-orig-option w-full px-4 py-2 rounded border text-left
                               {{ $isSelected ? 'bg-blue-600 text-white border-blue-700' : 'bg-white text-gray-800 border-gray-300 hover:bg-blue-50' }}
                               {{ $isDisabled ? 'is-disabled' : '' }}">
                            @include('livewire.attempt.input', ['n' => $loop->iteration, 'disabled' => $isDisabled])
                            <span>{{ $option->text }}</span>
                            @include('livewire.attempt.key', ['n' => $loop->iteration])
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </article>
        <div class="flex justify-between qa-sticky" style="--qa-sticky-bg: #fff">
            @if($currentQuestion === 0)
                <button type="button" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300" disabled>Previous</button>
            @else
                <button type="button" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
                        data-nav="prev" aria-keyshortcuts="ArrowLeft" wire:click="goTo({{ $currentQuestion }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Previous</button>
            @endif
            <div class="qa-moves-end">
                <p class="qa-count">{{ $answeredCount }} / {{ $total }} answered{{ $flaggedNumbers->isNotEmpty() ? ' · '.$flaggedNumbers->count().' flagged' : '' }}</p>
                @if($currentQuestion < $total - 1)
                    <button type="button" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
                            wire:click="skip({{ $currentQuestion + 1 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Skip for now</button>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                            data-nav="next" aria-keyshortcuts="ArrowRight Enter"
                            wire:click="goTo({{ $currentQuestion + 2 }})" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Next</button>
                @else
                    <button type="button" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
                            x-on:click="$dispatch('qa-submit')" wire:target="goTo, skip, submit" wire:loading.attr="disabled">Submit</button>
                @endif
            </div>
        </div>
        <style>
            .qa-orig-option { display: flex; align-items: center; gap: .75rem; cursor: pointer; }
            .qa-orig-option.is-disabled { opacity: .5; }
        </style>
    </div>
    @endif
    </div>
    </div>
</div>
