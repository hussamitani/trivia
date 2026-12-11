{{--
    "Flag for review" toggle for the question on screen.
    $class: the design's own button classes; $row: extra classes for the wrapper (e.g. qa-flag-row--center).
--}}
<div class="qa-flag-row {{ $row ?? '' }}">
    <button type="button" class="qa-flag {{ $class ?? '' }}"
            aria-pressed="{{ $questionFlagged ? 'true' : 'false' }}"
            wire:click="toggleFlag({{ $question->id }})" wire:target="toggleFlag" wire:loading.attr="disabled">
        <svg class="qa-flag-icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M3.5 14.5V2m0 .5h9l-2 3.5 2 3.5h-9" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" stroke-linecap="round"/></svg>
        <span>{{ $questionFlagged ? 'Flagged' : 'Flag for review' }}</span>
    </button>
</div>
