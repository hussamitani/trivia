{{--
    The question navigator in the left column, shared by every design (replaces the board squares v10 used to have).
    One numbered square per question: filled = answered, flag badge = flagged for review, ring = current question.
    Every square jumps to its question. On narrow screens the grid folds behind a "Questions" toggle.
    Colours come from --qa-nav-* variables, set per design at the bottom of this file.
    Expects $quiz, $answered, $flags, $currentQuestion, $answeredCount, $total; $design is the design number (0 = original).
--}}
<nav class="qa-nav" aria-label="Questions" x-data="{ open: false }">
    <button type="button" class="qa-nav-toggle" x-on:click="open = !open" x-bind:aria-expanded="open" aria-controls="qa-nav-grid">
        <span>Questions</span>
        <span class="qa-nav-progress">{{ $answeredCount }} / {{ $total }}</span>
        <svg class="qa-nav-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <p class="qa-nav-heading" aria-hidden="true">
        <span>Questions</span>
        <span class="qa-nav-progress">{{ $answeredCount }} / {{ $total }}</span>
    </p>

    <ol id="qa-nav-grid" class="qa-nav-grid" x-bind:class="{ 'is-open': open }">
        @foreach($quiz->questions as $i => $q)
            <li wire:key="nav-{{ $q->id }}">
                <button type="button"
                        class="qa-nav-q {{ $answered[$i] ? 'is-answered' : '' }} {{ $i === $currentQuestion ? 'is-current' : '' }}"
                        wire:click="goTo({{ $i + 1 }})"
                        wire:target="goTo, skip, submit"
                        wire:loading.attr="disabled"
                        x-on:click="open = false"
                        aria-label="Question {{ $i + 1 }}, {{ $answered[$i] ? 'answered' : 'unanswered' }}{{ $flags[$i] ? ', flagged' : '' }}"
                        @if($i === $currentQuestion) aria-current="step" @endif>
                    @if($design === 10 && $i === $currentQuestion)
                        {{-- v10 keeps its pawn on the current square. --}}
                        <svg class="v10-pawn" viewBox="0 0 28 40" aria-hidden="true">
                            <ellipse cx="14" cy="37.5" rx="11" ry="2.5" fill="#1C2140" opacity=".22"/>
                            <circle cx="14" cy="8" r="6.5" fill="#D93A4A"/>
                            <path d="M9.5 14h9l3.5 17h-16z" fill="#D93A4A"/>
                            <rect x="3.5" y="29" width="21" height="7" rx="3.5" fill="#D93A4A"/>
                            <circle cx="11.6" cy="5.8" r="2" fill="#fff" opacity=".55"/>
                        </svg>
                    @else
                        <span aria-hidden="true">{{ $i + 1 }}</span>
                    @endif
                    @if($flags[$i])
                        {{-- A flag shape, so "flagged" isn't shown by colour alone. --}}
                        <svg class="qa-nav-flag" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 11V1.5h7l-1.6 2.6 1.6 2.6h-7" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"/></svg>
                    @endif
                </button>
            </li>
        @endforeach
    </ol>
</nav>

<style>
    .qa-shell { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; }
    .qa-main { min-width: 0; }

    .qa-nav {
        --qa-nav-bg: #fff; --qa-nav-ink: #312e81; --qa-nav-muted: rgba(49, 46, 129, .7);
        --qa-nav-q: #eef2ff; --qa-nav-q-ink: #3730a3; --qa-nav-q-border: transparent;
        --qa-nav-done: #4f46e5; --qa-nav-done-ink: #fff;
        --qa-nav-here: #f59e0b; --qa-nav-here-ink: #1f2937;
        --qa-nav-flag: #dc2626; --qa-nav-flag-bg: #fff;
        --qa-nav-radius: .5rem; --qa-nav-panel-radius: 1rem; --qa-nav-font: inherit;
        background: var(--qa-nav-bg);
        color: var(--qa-nav-ink);
        border-radius: var(--qa-nav-panel-radius);
        padding: .75rem;
        font-family: var(--qa-nav-font);
    }
    .qa-nav-toggle {
        display: flex; align-items: center; gap: .6rem; width: 100%;
        background: none; border: 0; padding: .25rem; color: inherit; font: inherit; font-weight: 600; cursor: pointer;
    }
    .qa-nav-progress { margin-left: auto; font-weight: 400; font-size: .85em; color: var(--qa-nav-muted); font-variant-numeric: tabular-nums; }
    .qa-nav-chevron { width: .9rem; height: .9rem; transition: transform .15s; }
    .qa-nav-toggle[aria-expanded="true"] .qa-nav-chevron { transform: rotate(180deg); }
    .qa-nav-heading { display: none; }

    .qa-nav-grid {
        list-style: none; margin: 0; padding: 0;
        display: none; grid-template-columns: repeat(auto-fill, minmax(2.25rem, 1fr)); gap: .45rem;
    }
    .qa-nav-grid.is-open { display: grid; padding-top: .75rem; }

    .qa-nav-q {
        position: relative; width: 100%; aspect-ratio: 1; display: grid; place-items: center;
        border: 2px solid var(--qa-nav-q-border); border-radius: var(--qa-nav-radius);
        background: var(--qa-nav-q); color: var(--qa-nav-q-ink);
        font: inherit; font-size: .78rem; font-weight: 600; font-variant-numeric: tabular-nums;
        padding: 0; cursor: pointer; transition: transform .08s;
    }
    .qa-nav-q:hover:not(.is-current):not(:disabled) { transform: translateY(-2px); }
    .qa-nav-q:focus-visible { outline: 3px solid var(--qa-nav-ink); outline-offset: 2px; }
    .qa-nav-q.is-answered { background: var(--qa-nav-done); color: var(--qa-nav-done-ink); border-color: var(--qa-nav-done); }
    .qa-nav-q.is-current { background: var(--qa-nav-here); color: var(--qa-nav-here-ink); border-color: var(--qa-nav-here); box-shadow: 0 0 0 2px var(--qa-nav-bg), 0 0 0 4px var(--qa-nav-here); }
    .qa-nav-flag {
        position: absolute; top: -.4rem; right: -.4rem; width: 1.05rem; height: 1.05rem; padding: .15rem;
        border-radius: 50%; color: var(--qa-nav-flag); background: var(--qa-nav-flag-bg); box-shadow: 0 0 0 2px var(--qa-nav-bg);
    }

    /* Wide screens: the navigator is a sticky column on the left, always open. */
    @media (min-width: 64rem) {
        .qa-shell { grid-template-columns: 13rem minmax(0, 1fr); gap: 1.75rem; align-items: start; }
        .qa-nav { position: sticky; top: 1rem; max-height: calc(100dvh - 2rem); overflow-y: auto; padding: 1rem; }
        .qa-nav-toggle { display: none; }
        .qa-nav-heading { display: flex; gap: .5rem; margin: 0 0 .85rem; font-weight: 600; }
        .qa-nav-grid, .qa-nav-grid.is-open { display: grid; padding: .4rem 0 0; }
    }

    /* ---------- per design ---------- */
    .qa-shell[data-design="1"] .qa-nav {
        --qa-nav-bg: var(--v1-panel); --qa-nav-ink: var(--v1-cream); --qa-nav-muted: var(--v1-muted);
        --qa-nav-q: var(--v1-set); --qa-nav-q-ink: var(--v1-cream); --qa-nav-q-border: var(--v1-rim);
        --qa-nav-done: var(--v1-good); --qa-nav-done-ink: var(--v1-good-ink);
        --qa-nav-here: var(--v1-lamp); --qa-nav-here-ink: var(--v1-lamp-ink);
        --qa-nav-flag: var(--v1-bad-ink); --qa-nav-flag-bg: var(--v1-bad);
        --qa-nav-radius: .35rem; --qa-nav-font: var(--v1-body);
    }
    .qa-shell[data-design="1"] .qa-nav-q { font-family: var(--v1-dots); font-weight: 400; }
    .qa-shell[data-design="2"] .qa-nav {
        --qa-nav-bg: var(--v2-board); --qa-nav-ink: var(--v2-chalk); --qa-nav-muted: rgba(236, 237, 228, .75);
        --qa-nav-q: transparent; --qa-nav-q-ink: var(--v2-chalk); --qa-nav-q-border: rgba(236, 237, 228, .55);
        --qa-nav-done: var(--v2-chalk); --qa-nav-done-ink: var(--v2-board);
        --qa-nav-here: var(--v2-paper); --qa-nav-here-ink: var(--v2-text);
        --qa-nav-flag: var(--v2-red); --qa-nav-flag-bg: var(--v2-paper);
        --qa-nav-radius: .3rem; --qa-nav-panel-radius: .4rem; --qa-nav-font: var(--v2-body);
        box-shadow: inset 0 0 0 .5rem var(--v2-wood);
        padding: 1.2rem;
    }
    .qa-shell[data-design="2"] .qa-nav-heading, .qa-shell[data-design="2"] .qa-nav-toggle { font-family: var(--v2-hand); font-size: 1.35rem; }
    .qa-shell[data-design="3"] .qa-nav {
        --qa-nav-bg: var(--v3-stock); --qa-nav-ink: var(--v3-ink); --qa-nav-muted: var(--v3-ink);
        --qa-nav-q: #fff; --qa-nav-q-ink: var(--v3-ink); --qa-nav-q-border: var(--v3-ink);
        --qa-nav-done: var(--v3-mark); --qa-nav-done-ink: #fff;
        --qa-nav-here: var(--v3-focus); --qa-nav-here-ink: #fff;
        --qa-nav-flag: #fff; --qa-nav-flag-bg: var(--v3-pen);
        --qa-nav-radius: 50%; --qa-nav-panel-radius: .25rem;
        border: 1.5px solid var(--v3-ink);
    }
    .qa-shell[data-design="4"] .qa-nav {
        --qa-nav-bg: var(--v4-paper); --qa-nav-ink: var(--v4-ink); --qa-nav-muted: var(--v4-ink-soft);
        --qa-nav-q: transparent; --qa-nav-q-ink: var(--v4-ink); --qa-nav-q-border: var(--v4-rule);
        --qa-nav-done: var(--v4-ink); --qa-nav-done-ink: var(--v4-paper);
        --qa-nav-here: var(--v4-high); --qa-nav-here-ink: var(--v4-ink);
        --qa-nav-flag: var(--v4-paper); --qa-nav-flag-bg: var(--v4-red-ink);
        --qa-nav-radius: .2rem; --qa-nav-panel-radius: .2rem; --qa-nav-font: 'Courier Prime', 'Courier New', monospace;
        box-shadow: 0 10px 24px -12px rgba(0, 0, 0, .55);
    }
    .qa-shell[data-design="7"] .qa-nav {
        --qa-nav-bg: var(--v7-cabinet); --qa-nav-ink: #fff; --qa-nav-muted: var(--v7-muted);
        --qa-nav-q: transparent; --qa-nav-q-ink: var(--v7-muted); --qa-nav-q-border: #4C43A8;
        --qa-nav-done: var(--v7-cyan); --qa-nav-done-ink: var(--v7-cabinet);
        --qa-nav-here: var(--v7-gold); --qa-nav-here-ink: var(--v7-cabinet);
        --qa-nav-flag: var(--v7-cabinet); --qa-nav-flag-bg: var(--v7-pink);
        --qa-nav-radius: 0; --qa-nav-panel-radius: 0;
        border: 3px solid #4C43A8;
    }
    .qa-shell[data-design="7"] .qa-nav-q, .qa-shell[data-design="7"] .qa-nav-heading, .qa-shell[data-design="7"] .qa-nav-toggle { font-family: 'Press Start 2P', ui-monospace, monospace; font-size: .6rem; font-weight: 400; }
    .qa-shell[data-design="7"] .qa-nav-flag { border-radius: 0; }
    .qa-shell[data-design="9"] .qa-nav {
        --qa-nav-bg: var(--v9-paper); --qa-nav-ink: var(--v9-deep); --qa-nav-muted: var(--v9-deep);
        --qa-nav-q: transparent; --qa-nav-q-ink: var(--v9-deep); --qa-nav-q-border: var(--v9-blue);
        --qa-nav-done: var(--v9-blue); --qa-nav-done-ink: #fff;
        --qa-nav-here: var(--v9-pink); --qa-nav-here-ink: var(--v9-night);
        --qa-nav-flag: #fff; --qa-nav-flag-bg: var(--v9-red);
        --qa-nav-radius: 50%; --qa-nav-panel-radius: 0;
        border: 2px solid var(--v9-deep);
    }
    .qa-shell[data-design="10"] .qa-nav {
        --qa-nav-bg: var(--v10-violet); --qa-nav-ink: #fff; --qa-nav-muted: rgba(255, 255, 255, .8);
        --qa-nav-q: rgba(28, 33, 64, .28); --qa-nav-q-ink: #fff;
        --qa-nav-done: var(--v10-surface); --qa-nav-done-ink: var(--v10-violet);
        --qa-nav-here: var(--v10-sun); --qa-nav-here-ink: var(--v10-ink);
        --qa-nav-flag: var(--v10-coral); --qa-nav-flag-bg: #fff;
        --qa-nav-radius: .8rem; --qa-nav-panel-radius: 1.5rem; --qa-nav-font: var(--v10-text);
    }
    .qa-shell[data-design="10"] .qa-nav-q { font-family: var(--v10-display); font-weight: 500; }
    .qa-shell[data-design="10"] .qa-nav-q.is-current { box-shadow: none; }
</style>
