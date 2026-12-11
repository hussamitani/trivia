{{--
    Shared behaviour for every quiz design. Include once inside the design's root element.
    - keyboard: 1–9 pick an option (the only keys that change answers); ArrowLeft/ArrowRight go to the
      previous/next question, also while an option has focus; Enter goes to the next question
    - moves focus to the question heading after navigation (screen readers announce the new question once)
    - styles for the "Skip to question" link (rendered in livewire/new-attempt, before the navigator)
    - the submit confirmation that lists unanswered and flagged questions
    - sets --qa-top so the controls row can sit at a stable position (see .qa-stage)
    Uses only Alpine + documented Livewire APIs ($wire, wire:click, wire:loading, wire:ignore.self).
    Verified on Livewire 4: wire:ignore.self keeps the dialog open, focus follows question-changed.
--}}
<div hidden
     data-unanswered="{{ $unansweredNumbers->count() }}"
     data-flagged="{{ $flaggedNumbers->count() }}"
     x-data="{
        typing(t) {
            if (!(t instanceof Element)) return false;
            return t.isContentEditable || t.matches('textarea, select, input:not([type=radio]):not([type=checkbox])');
        },
        onKey(e) {
            if (e.defaultPrevented || e.repeat || e.ctrlKey || e.metaKey || e.altKey || e.shiftKey) return;
            if (this.typing(e.target) || document.querySelector('dialog[open]')) return;

            const input = /^[1-9]$/.test(e.key) ? document.querySelector(`[data-option-key='${e.key}']`) : null;
            if (input) {
                e.preventDefault();
                if (!input.disabled) { input.click(); input.focus(); }
                return;
            }

            // Left/Right move between questions. preventDefault also stops a focused radio from changing the answer.
            if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
                e.preventDefault();
                const target = document.querySelector(e.key === 'ArrowLeft' ? '[data-nav=prev]' : '[data-nav=next]');
                if (target && !target.disabled) target.click();
                return;
            }

            // Up/Down on an option only move focus; natively they would also select the radio.
            if ((e.key === 'ArrowUp' || e.key === 'ArrowDown') && e.target instanceof Element && e.target.matches('.qa-input')) {
                e.preventDefault();
                const inputs = [...document.querySelectorAll('.qa-input')];
                const next = inputs[inputs.indexOf(e.target) + (e.key === 'ArrowDown' ? 1 : -1)];
                next?.focus();
                return;
            }

            // Enter on a button or link keeps its native meaning.
            if (e.key === 'Enter' && !(e.target instanceof Element && e.target.closest('button, a, summary'))) {
                const next = document.querySelector('[data-nav=next]');
                if (next && !next.disabled) { e.preventDefault(); next.click(); }
            }
        },
        focusQuestion() {
            this.$nextTick(() => requestAnimationFrame(() => document.querySelector('[data-question-heading]')?.focus()));
        },
        measure() {
            const stage = document.querySelector('[data-qa-stage]');
            if (stage) document.documentElement.style.setProperty('--qa-top', (stage.getBoundingClientRect().top + window.scrollY) + 'px');
        },
        requestSubmit() {
            const { unanswered, flagged } = this.$el.dataset;
            if (Number(unanswered) > 0 || Number(flagged) > 0) document.getElementById('qa-confirm').showModal();
            else this.$wire.submit();
        },
     }"
     x-init="measure()"
     x-on:resize.window.debounce.150ms="measure()"
     x-on:keydown.window="onKey($event)"
     x-on:question-changed.window="focusQuestion()"
     x-on:qa-submit.window="requestSubmit()"
></div>

{{-- wire:ignore.self keeps Livewire from removing the `open` attribute while the dialog is showing; its content still updates. --}}
<dialog id="qa-confirm" class="qa-dialog" aria-labelledby="qa-confirm-title" aria-describedby="qa-confirm-text" wire:ignore.self>
    <h2 id="qa-confirm-title" class="qa-dialog-title">
        @if($unansweredNumbers->isNotEmpty())
            {{ $unansweredNumbers->count() }} {{ \Illuminate\Support\Str::plural('question', $unansweredNumbers->count()) }} not answered
        @else
            {{ $flaggedNumbers->count() }} {{ \Illuminate\Support\Str::plural('question', $flaggedNumbers->count()) }} flagged for review
        @endif
    </h2>
    <p id="qa-confirm-text">
        @if($unansweredNumbers->isNotEmpty())
            Unanswered questions score 0 points. {{ $quiz->scoring_strategy->hint() }}
        @endif
        @if($flaggedNumbers->isNotEmpty())
            You flagged {{ $flaggedNumbers->count() === 1 ? 'a question' : 'some questions' }} to look at again.
        @endif
        Jump to one, or submit anyway.
    </p>
    @if($unansweredNumbers->isNotEmpty())
        <h3 id="qa-confirm-unanswered" class="qa-dialog-section">Not answered</h3>
        <ul class="qa-dialog-list" aria-labelledby="qa-confirm-unanswered">
            @foreach($unansweredNumbers as $number)
                <li wire:key="qa-unanswered-{{ $number }}">
                    <button type="button" class="qa-dialog-q" wire:click="goTo({{ $number }})" x-on:click="$el.closest('dialog').close()">
                        <span class="qa-sr">Go to question </span>{{ $number }}
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
    @if($flaggedNumbers->isNotEmpty())
        <h3 id="qa-confirm-flagged" class="qa-dialog-section">Flagged for review</h3>
        <ul class="qa-dialog-list" aria-labelledby="qa-confirm-flagged">
            @foreach($flaggedNumbers as $number)
                <li wire:key="qa-flagged-{{ $number }}">
                    <button type="button" class="qa-dialog-q" wire:click="goTo({{ $number }})" x-on:click="$el.closest('dialog').close()">
                        <span class="qa-sr">Go to flagged question </span>{{ $number }}
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
    <div class="qa-dialog-actions">
        <button type="button" class="qa-dialog-btn" autofocus x-on:click="$el.closest('dialog').close()">Keep answering</button>
        <button type="button" class="qa-dialog-btn qa-dialog-btn--go" wire:click="submit" wire:loading.attr="disabled">Submit anyway</button>
    </div>
</dialog>

<style>
    .qa-sr {
        position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
        overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0;
    }
    /* "Skip to question": hidden until it receives keyboard focus, then shown over the page. */
    .qa-skip-link {
        position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
        overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0;
    }
    .qa-skip-link:focus {
        position: fixed; top: .75rem; left: .75rem; z-index: 50;
        width: auto; height: auto; margin: 0; padding: .6rem 1rem; clip: auto; overflow: visible;
        font: 600 1rem/1.2 system-ui, sans-serif; color: #fff; background: #1C2140;
        border-radius: .6rem; text-decoration: underline; outline: 3px solid #FFC83D; outline-offset: 2px;
    }
    /* Flag for review: the design's own button classes plus an icon that is filled when flagged
       (shape, not only colour, shows the state; the text changes too). */
    .qa-flag-row { display: flex; margin: .75rem 0; }
    .qa-flag-row--center { justify-content: center; }
    .qa-flag { display: inline-flex; align-items: center; gap: .5em; }
    .qa-flag-icon { width: 1em; height: 1em; flex: none; }
    .qa-flag-icon path { fill: none; }
    .qa-flag[aria-pressed="true"] .qa-flag-icon path { fill: currentColor; }
    /* Native radio/checkbox, visually hidden (not display:none, so it stays focusable and in the a11y tree). */
    .qa-option { position: relative; }
    .qa-input {
        position: absolute; width: 1px; height: 1px; margin: 0; padding: 0;
        opacity: 0; overflow: hidden; clip: rect(0 0 0 0); pointer-events: none;
    }
    .qa-option:has(.qa-input:focus-visible) { outline: 3px solid currentColor; outline-offset: 3px; }
    .qa-option.is-disabled { cursor: not-allowed; }
    .qa-fieldset { border: 0; margin: 0; padding: 0; min-width: 0; }
    [data-question-heading]:focus { outline: none; }
    .qa-key {
        margin-left: auto; flex: none;
        font: 600 .72rem/1 ui-monospace, SFMono-Regular, Menlo, monospace;
        padding: .25em .45em; border: 1px solid currentColor; border-radius: .3em; opacity: .55;
    }
    .qa-count { margin: 0; font-size: .875rem; opacity: .85; font-variant-numeric: tabular-nums; }
    .qa-moves-end { display: flex; align-items: center; gap: .75rem; flex-wrap: wrap; justify-content: flex-end; }

    /* Stable controls: the stage fills the viewport below its top edge, the controls row sits at its
       bottom and sticks to the viewport bottom when the question is longer than the screen. */
    .qa-stage { display: flex; flex-direction: column; min-height: calc(100dvh - var(--qa-top, 0px)); }
    .qa-stage > .qa-sticky { margin-top: auto; }
    .qa-sticky {
        position: sticky; bottom: 0; z-index: 5;
        background: var(--qa-sticky-bg, transparent);
        padding-block: .75rem;
    }

    .qa-dialog {
        /* Some designs reset margins globally; a modal <dialog> needs margin:auto to be centred. */
        position: fixed; inset: 0; margin: auto; height: fit-content;
        max-width: min(32rem, calc(100vw - 2rem)); padding: 1.5rem; border: 0; border-radius: 1rem;
        color: #1C2140; background: #fff; box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
        font-family: system-ui, sans-serif;
    }
    .qa-dialog::backdrop { background: rgba(10, 12, 30, .55); }
    .qa-dialog-title { margin: 0 0 .5rem; font-size: 1.2rem; }
    .qa-dialog-section { margin: 0 0 .5rem; font-size: .95rem; }
    .qa-dialog p { margin: 0 0 1rem; color: #565C80; }
    .qa-dialog-list {
        list-style: none; margin: 0 0 1.25rem; padding: 0; max-height: 40vh; overflow: auto;
        display: grid; grid-template-columns: repeat(auto-fill, minmax(2.75rem, 1fr)); gap: .4rem;
    }
    .qa-dialog-q, .qa-dialog-btn {
        font: inherit; cursor: pointer; border-radius: .6rem; border: 2px solid #D6D9EC;
        background: #fff; color: inherit; padding: .45rem;
    }
    .qa-dialog-q { width: 100%; font-variant-numeric: tabular-nums; }
    .qa-dialog-q:hover, .qa-dialog-btn:hover { border-color: #5B4CF0; }
    .qa-dialog-q:focus-visible, .qa-dialog-btn:focus-visible { outline: 3px solid #1C2140; outline-offset: 2px; }
    .qa-dialog-actions { display: flex; justify-content: flex-end; gap: .5rem; flex-wrap: wrap; }
    .qa-dialog-btn { padding: .6rem 1rem; font-weight: 600; }
    .qa-dialog-btn--go { background: #1C2140; border-color: #1C2140; color: #fff; }
    .qa-dialog-btn--go:hover { background: #5B4CF0; border-color: #5B4CF0; }
</style>
