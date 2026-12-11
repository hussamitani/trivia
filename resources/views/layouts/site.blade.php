<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=unbounded:500,600|onest:400,500,600&display=swap">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        :root {
            /* palette */
            --v10-base: #EEF0FA;      /* page: cool periwinkle white */
            --v10-surface: #FFFFFF;   /* cards and tokens */
            --v10-ink: #1C2140;       /* text, Next button */
            --v10-muted: #565C80;     /* secondary text (AA on white and base) */
            --v10-violet: #5B4CF0;    /* board panel, selected token */
            --v10-violet-soft: #DEDBFD;
            --v10-sun: #FFC83D;       /* the current square, score token */
            --v10-mint: #0B7D5A;      /* submit, correct */
            --v10-coral: #D93A4A;     /* the pawn, wrong answer */
            --v10-line: #D6D9EC;      /* token borders */

            /* one elevation, tinted with the ink */
            --v10-lift: 0 1px 2px rgba(28, 33, 64, .06), 0 8px 20px -10px rgba(28, 33, 64, .28);

            --v10-display: 'Unbounded', 'Onest', system-ui, sans-serif;
            --v10-text: 'Onest', system-ui, sans-serif;
        }

        .v10-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: var(--v10-text);
            font-weight: 400;
            color: var(--v10-ink);
            background: var(--v10-base);
            -webkit-font-smoothing: antialiased;
        }

        .v10-sr {
            position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0;
        }

        /* ---------- chrome ---------- */
        .v10-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            max-width: 72rem;
            width: 100%;
            margin: 0 auto;
            padding: 1.25rem 1rem .75rem;
            box-sizing: border-box;
        }
        .v10-brand {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            font-family: var(--v10-display);
            font-weight: 600;
            font-size: 1.05rem;
            letter-spacing: -.01em;
        }
        .v10-brand-mark {
            width: 1.6rem; height: 1.6rem;
            border-radius: .5rem;
            background: var(--v10-violet);
            display: grid; place-items: center;
        }
        .v10-navlink {
            font-weight: 500;
            font-size: .95rem;
            color: var(--v10-ink);
            background: var(--v10-surface);
            padding: .5rem 1rem;
            border-radius: 999px;
            box-shadow: var(--v10-lift);
            text-decoration: none;
        }
        .v10-navlink:hover { color: var(--v10-violet); }
        .v10-navlink[aria-current="page"] { background: var(--v10-ink); color: #fff; }
        .v10-nav { display: flex; gap: .5rem; flex-wrap: wrap; justify-content: flex-end; }
        a.v10-brand { color: var(--v10-ink); text-decoration: none; }

        .v10-main {
            flex: 1;
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: .5rem 1rem 2.5rem;
            box-sizing: border-box;
        }

        .v10-body a:focus-visible,
        .v10-body button:focus-visible,
        .v10-body summary:focus-visible {
            outline: 3px solid var(--v10-ink);
            outline-offset: 3px;
        }

        /* ---------- board panel and track (the memorable element) ---------- */
        .v10-board {
            background: var(--v10-violet);
            color: #fff;
            border-radius: 1.75rem;
            padding: 1.1rem 1.25rem 1.25rem;
            margin-bottom: 1.75rem;
        }
        .v10-board-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
        }
        .v10-board-title {
            font-weight: 500;
            font-size: 1rem;
            line-height: 1.35;
            min-width: 0;
            overflow-wrap: anywhere;
        }
        .v10-timer {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            font-family: var(--v10-display);
            font-weight: 500;
            font-size: .85rem;
            font-variant-numeric: tabular-nums;
            color: var(--v10-ink);
            background: var(--v10-surface);
            border-radius: 999px;
            padding: .35rem .8rem;
        }
        .v10-pawn {
            position: absolute;
            left: 50%;
            bottom: 18%;
            width: 1.65rem;
            height: 2.35rem;
            transform: translateX(-50%);
            transform-origin: 50% 100%;
            pointer-events: none;
            animation: v10-land .46s cubic-bezier(.34, 1.4, .5, 1) both;
        }
        /* the one motion moment: the pawn lands on its new square */
        @keyframes v10-land {
            0%   { transform: translate(-50%, -22px) scale(.85); opacity: 0; }
            55%  { transform: translate(-50%, 2px) scale(1.06, .9); opacity: 1; }
            100% { transform: translate(-50%, 0) scale(1); }
        }

        /* ---------- the drawn card ---------- */
        .v10-card {
            position: relative;
            background: var(--v10-surface);
            border-radius: 1.5rem;
            padding: 1.5rem 1.75rem 1.75rem;
            box-shadow: var(--v10-lift);
            margin-bottom: .6rem;
        }
        /* the deck it was drawn from, peeking out underneath */
        .v10-card::after {
            content: "";
            position: absolute;
            left: 1.25rem;
            right: 1.25rem;
            bottom: -.55rem;
            height: 2rem;
            border-radius: 0 0 1.25rem 1.25rem;
            background: var(--v10-violet-soft);
            z-index: -1;
        }
        .v10-cardwrap { position: relative; z-index: 0; }
        .v10-card-meta {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-weight: 500;
            font-size: .9rem;
            color: var(--v10-violet);
            margin: 0 0 .75rem;
        }
        .v10-card-meta::before {
            content: "";
            width: .55rem; height: .55rem;
            border-radius: 50%;
            background: var(--v10-sun);
            box-shadow: 0 0 0 2px var(--v10-violet);
        }
        /* Questions are read, not glanced at: reading sizes, relaxed leading, ~65 characters per line.
           Short questions get a little more presence; long scenario questions drop to body-reading size. */
        .v10-question {
            font-family: var(--v10-text);
            font-weight: 400;
            font-size: clamp(1.25rem, 1.1rem + .5vw, 1.5rem);
            line-height: 1.4;
            margin: 0;
            max-width: 40ch;
            overflow-wrap: anywhere;
            text-wrap: pretty;
        }
        .v10-question--long {
            font-size: clamp(1.0625rem, 1rem + .25vw, 1.1875rem);
            line-height: 1.55;
            max-width: 65ch;
        }
        .v10-hint {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            margin-top: 1rem;
            font-weight: 500;
            font-size: .9rem;
            color: var(--v10-ink);
            background: var(--v10-base);
            border-radius: 999px;
            padding: .3rem .8rem;
        }

        /* Flag for review: the hint pill as a toggle; sun-yellow plus a filled flag when on. */
        .v10-flag { margin-top: 0; border: 2px solid transparent; cursor: pointer; font-family: inherit; }
        .v10-flag:hover { border-color: var(--v10-line); }
        .v10-flag[aria-pressed="true"] { background: var(--v10-sun); }
        .v10-flag:focus-visible { outline: 3px solid var(--v10-ink); outline-offset: 2px; }

        /* ---------- answer tokens ---------- */
        .v10-tokens {
            display: grid;
            grid-template-columns: 1fr;
            gap: .75rem;
            margin-top: 1.75rem;
        }
        @media (min-width: 40rem) {
            .v10-tokens { grid-template-columns: 1fr 1fr; }
        }
        .v10-token {
            display: flex;
            align-items: center;
            gap: .9rem;
            width: 100%;
            min-height: 3.75rem;
            text-align: left;
            font: 400 1.05rem/1.4 var(--v10-text);
            color: var(--v10-ink);
            background: var(--v10-surface);
            border: 2px solid transparent;
            border-radius: 1.15rem;
            padding: .8rem 1.1rem;
            box-shadow: var(--v10-lift);
            cursor: pointer;
            transition: border-color .12s, background-color .12s, color .12s, transform .08s;
            overflow-wrap: anywhere;
            box-sizing: border-box;
        }
        .v10-token:hover:not(.is-disabled) { border-color: var(--v10-violet); }
        .v10-token:active:not(.is-disabled) { transform: translateY(1px) scale(.99); }
        .v10-token--on {
            background: var(--v10-violet);
            color: #fff;
        }
        .v10-token--on:hover:not(.is-disabled) { border-color: var(--v10-ink); }
        .v10-token.is-disabled {
            cursor: not-allowed;
            color: var(--v10-muted);
            background: transparent;
            border: 2px dashed var(--v10-line);
            box-shadow: none;
        }

        /* marker: round for single choice, rounded square for multiple */
        .v10-mark {
            flex: none;
            width: 1.5rem;
            height: 1.5rem;
            display: grid;
            place-items: center;
            box-sizing: border-box;
            border: 2px solid #A9AECF;
            background: var(--v10-surface);
            color: var(--v10-violet);
        }
        .v10-mark--coin { border-radius: 50%; }
        .v10-mark--chip { border-radius: .45rem; }
        .v10-token--on .v10-mark { border-color: #fff; }
        .v10-token.is-disabled .v10-mark { background: transparent; border-color: var(--v10-line); }
        .v10-mark svg { width: .95rem; height: .95rem; }
        .v10-dot { width: .65rem; height: .65rem; border-radius: 50%; background: var(--v10-violet); }

        /* ---------- move buttons ---------- */
        .v10-moves {
            display: flex;
            justify-content: space-between;
            gap: .75rem;
            margin-top: 2rem;
        }
        .v10-move {
            font: 500 1rem/1 var(--v10-text);
            padding: .9rem 1.5rem;
            border-radius: 999px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: transform .08s, background-color .12s;
        }
        .v10-move--back { background: var(--v10-surface); color: var(--v10-ink); box-shadow: var(--v10-lift); }
        .v10-move--next { background: var(--v10-ink); color: #fff; box-shadow: var(--v10-lift); }
        .v10-move--done { background: var(--v10-mint); color: #fff; box-shadow: var(--v10-lift); }
        .v10-move--next:hover { background: #2C3363; }
        .v10-move--done:hover { background: #096A4C; }
        .v10-move:active:not(:disabled) { transform: translateY(1px); }
        .v10-move:disabled {
            cursor: not-allowed;
            background: transparent;
            color: var(--v10-muted);
            border: 2px dashed var(--v10-line);
            box-shadow: none;
        }

        /* ---------- results ---------- */
        .v10-tally {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            align-items: center;
            padding: 1.5rem 1.5rem 1.6rem;
        }
        @media (min-width: 40rem) {
            .v10-tally { grid-template-columns: 1fr auto; }
        }
        .v10-tally h1 {
            font-family: var(--v10-display);
            font-weight: 600;
            font-size: clamp(1.25rem, 1rem + 1.2vw, 1.85rem);
            line-height: 1.25;
            letter-spacing: -.015em;
            margin: 0 0 .9rem;
            max-width: 40ch;
            overflow-wrap: anywhere;
        }
        .v10-tally dl { margin: 0; display: grid; grid-template-columns: auto 1fr; gap: .3rem 1rem; }
        .v10-tally dt { color: rgba(255, 255, 255, .85); }
        .v10-tally dd { margin: 0; font-weight: 500; font-variant-numeric: tabular-nums; }
        .v10-scorechip {
            justify-self: start;
            text-align: center;
            background: var(--v10-sun);
            color: var(--v10-ink);
            border-radius: 50%;
            width: 8.5rem;
            height: 8.5rem;
            display: grid;
            place-content: center;
            box-shadow: 0 0 0 6px rgba(255, 255, 255, .22);
        }
        .v10-scorechip strong { font-family: var(--v10-display); font-weight: 600; font-size: 1.35rem; line-height: 1.1; }
        .v10-scorechip span { font-size: .85rem; font-weight: 500; margin-top: .3rem; }

        .v10-rcard {
            background: var(--v10-surface);
            border-radius: 1.5rem;
            padding: 1.35rem 1.5rem 1.5rem;
            box-shadow: var(--v10-lift);
        }
        .v10-rcard + .v10-rcard { margin-top: 1.25rem; }
        .v10-rhead {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
            font-weight: 500;
            font-size: .9rem;
            color: var(--v10-violet);
        }
        .v10-rpoints {
            color: var(--v10-ink);
            background: var(--v10-base);
            border-radius: 999px;
            padding: .2rem .7rem;
        }
        .v10-rq {
            font-family: var(--v10-text);
            font-weight: 400;
            font-size: 1.125rem;
            line-height: 1.5;
            margin: .6rem 0 1.1rem;
            max-width: 65ch;
            overflow-wrap: anywhere;
            text-wrap: pretty;
        }
        .v10-rlist { list-style: none; margin: 0; padding: 0; display: grid; gap: .55rem; }
        @media (min-width: 40rem) {
            .v10-rlist { grid-template-columns: 1fr 1fr; }
        }
        .v10-rtoken {
            display: flex;
            align-items: center;
            gap: .75rem;
            border: 2px solid transparent;
            border-radius: 1rem;
            padding: .65rem .9rem;
            overflow-wrap: anywhere;
        }
        .v10-rtext { flex: 1; min-width: 0; font-weight: 400; line-height: 1.4; }
        .v10-pts { display: block; font-size: .88rem; margin-top: .1rem; }
        .v10-rbadge {
            flex: none;
            font-size: .8rem;
            font-weight: 500;
            border-radius: 999px;
            padding: .2rem .6rem;
        }
        .v10-ricon {
            flex: none;
            width: 1.6rem; height: 1.6rem;
            display: grid; place-items: center;
            border-radius: 50%;
            box-sizing: border-box;
        }
        .v10-ricon svg { width: .95rem; height: .95rem; }

        .v10-rtoken--hit { background: var(--v10-mint); color: #fff; }
        .v10-rtoken--hit .v10-ricon { background: #fff; color: var(--v10-mint); }
        .v10-rtoken--hit .v10-rbadge { background: rgba(255, 255, 255, .2); }

        .v10-rtoken--miss { background: #E6F4EE; color: #095C43; border: 2px dashed var(--v10-mint); }
        .v10-rtoken--miss .v10-ricon { border: 2px solid var(--v10-mint); color: var(--v10-mint); }
        .v10-rtoken--miss .v10-rbadge { background: #fff; }

        .v10-rtoken--wrong {
            color: #fff;
            background:
                repeating-linear-gradient(135deg, rgba(255, 255, 255, .09) 0 7px, transparent 7px 14px),
                var(--v10-coral);
        }
        .v10-rtoken--wrong .v10-ricon { background: #fff; color: var(--v10-coral); }
        .v10-rtoken--wrong .v10-rbadge { background: rgba(28, 33, 64, .25); }

        .v10-rtoken--plain { background: #F5F6FB; color: var(--v10-ink); }
        .v10-rtoken--plain .v10-ricon { border: 2px solid var(--v10-line); }

        @media (max-width: 30rem) {
            .v10-board { border-radius: 1.4rem; padding: 1rem; }
            .v10-card { padding: 1.2rem 1.15rem 1.35rem; }
            .v10-move { padding: .85rem 1.1rem; }
            .v10-rcard { padding: 1.15rem; }
            .v10-rtoken { flex-wrap: wrap; }
        }

        /* ---------- site pages: quiz list and profile ---------- */
        .v10-page-title {
            font-family: var(--v10-display);
            font-weight: 600;
            font-size: clamp(1.5rem, 1.2rem + 1.2vw, 2rem);
            letter-spacing: -.015em;
            line-height: 1.15;
            margin: .5rem 0 1.5rem;
        }
        .v10-board .v10-page-title { margin: 0; color: #fff; }
        .v10-section-title {
            font-family: var(--v10-display);
            font-weight: 500;
            font-size: 1.1rem;
            margin: 2.25rem 0 1rem;
        }
        .v10-quizgrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(17rem, 1fr));
            gap: 1rem;
        }
        .v10-quizcard {
            display: flex;
            flex-direction: column;
            gap: .5rem;
            background: var(--v10-surface);
            border-radius: 1.5rem;
            padding: 1rem 1.2rem;
            min-height: 5.5rem;
            box-shadow: var(--v10-lift);
            color: var(--v10-ink);
            text-decoration: none;
            border: 2px solid transparent;
        }
        .v10-quizcard:hover { border-color: var(--v10-violet); }
        .v10-quizcard h2 { font-size: 1.05rem; font-weight: 500; line-height: 1.3; margin: 0; overflow-wrap: anywhere; }
        .v10-quizcard-meta {
            margin-top: auto; display: flex; flex-wrap: wrap; align-items: center; gap: .5rem;
            font-size: .85rem; color: var(--v10-muted);
        }
        .v10-quizcard-meta svg { width: 1rem; height: 1rem; flex-shrink: 0; }
        .v10-quizcard-score { display: inline-flex; align-items: center; gap: .3rem; font-variant-numeric: tabular-nums; }
        .v10-quizcard-score svg { color: var(--v10-violet); }
        .v10-quizcard-score strong { font-family: var(--v10-display); font-weight: 500; color: var(--v10-ink); }
        .v10-quizcard-badge {
            display: inline-flex; align-items: center; gap: .25rem; padding: .1rem .55rem; border-radius: 999px;
            background: var(--v10-violet-soft); color: var(--v10-violet); font-weight: 500;
        }

        .v10-stats { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 1rem; }
        .v10-stat {
            background: rgba(255, 255, 255, .14);
            border-radius: 1rem;
            padding: .65rem 1rem;
            min-width: 8rem;
        }
        .v10-stat dt { font-size: .85rem; color: rgba(255, 255, 255, .85); }
        .v10-stat dd { margin: .15rem 0 0; font-family: var(--v10-display); font-weight: 500; font-size: 1.35rem; font-variant-numeric: tabular-nums; }

        .v10-attempts { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: .75rem; }
        .v10-attempt {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 12rem auto;
            align-items: center;
            gap: 1.25rem;
            background: var(--v10-surface);
            border-radius: 1.25rem;
            padding: 1rem 1.25rem;
            box-shadow: var(--v10-lift);
        }
        .v10-attempt-title { font-size: 1.05rem; font-weight: 500; margin: 0; line-height: 1.35; overflow-wrap: anywhere; }
        .v10-attempt-meta { margin: .2rem 0 0; font-size: .875rem; color: var(--v10-muted); }
        .v10-attempt-score { font-variant-numeric: tabular-nums; }
        .v10-attempt-score strong { font-family: var(--v10-display); font-weight: 500; font-size: 1.05rem; }
        .v10-attempt-score span { color: var(--v10-muted); font-size: .875rem; }
        .v10-meter { height: .5rem; border-radius: 999px; background: var(--v10-violet-soft); margin-top: .4rem; overflow: hidden; }
        .v10-meter > span { display: block; height: 100%; border-radius: inherit; background: var(--v10-violet); }
        .v10-pillbtn {
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 500; font-size: .95rem; white-space: nowrap;
            padding: .6rem 1.1rem; border-radius: 999px;
            background: var(--v10-ink); color: #fff; text-decoration: none;
        }
        .v10-pillbtn:hover { background: var(--v10-violet); }
        button.v10-pillbtn { border: 0; font-family: inherit; cursor: pointer; }
        .v10-pillbtn--danger { gap: .45rem; background: var(--v10-surface); color: var(--v10-coral); box-shadow: var(--v10-lift); }
        .v10-pillbtn--danger:hover { background: var(--v10-surface); color: var(--v10-coral); box-shadow: 0 0 0 2px var(--v10-coral); }
        .v10-pillbtn--danger svg { width: 1.1rem; height: 1.1rem; }
        .v10-logout { margin: 3rem 0 2rem; }
        .v10-pillbtn--quiet { background: var(--v10-surface); color: var(--v10-ink); box-shadow: var(--v10-lift); }
        .v10-pillbtn--quiet:hover { background: var(--v10-surface); color: var(--v10-violet); }
        .v10-empty {
            background: var(--v10-surface);
            border-radius: 1.5rem;
            padding: 2rem 1.5rem;
            box-shadow: var(--v10-lift);
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
        }
        .v10-empty p { margin: 0; font-size: 1.05rem; }

        /* A quiz played more than once: collapsed row (latest score) that opens into every attempt. */
        .v10-attemptgroup-head {
            list-style: none; cursor: pointer;
            display: flex; align-items: center; gap: 1rem;
            background: var(--v10-surface);
            border-radius: 1.25rem;
            padding: .85rem 1rem .85rem 1.25rem;
            box-shadow: var(--v10-lift);
        }
        .v10-attemptgroup-head::-webkit-details-marker { display: none; }
        .v10-attemptgroup-head .v10-attempt-title { flex: 1; min-width: 0; display: flex; align-items: center; gap: .6rem; }
        .v10-attemptgroup-count {
            display: inline-flex; align-items: center; gap: .2rem; flex-shrink: 0;
            font-size: .8rem; font-weight: 500; color: var(--v10-muted);
        }
        .v10-attemptgroup-count svg { width: .9rem; height: .9rem; }
        .v10-attemptgroup-score { display: inline-flex; align-items: center; gap: .4rem; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .v10-attemptgroup-score svg { width: 1.15rem; height: 1.15rem; color: var(--v10-violet); }
        .v10-attemptgroup-score strong { font-family: var(--v10-display); font-weight: 500; }
        .v10-attemptgroup-toggle {
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            width: 2.25rem; height: 2.25rem; border-radius: 999px;
            background: var(--v10-base); color: var(--v10-ink);
        }
        .v10-attemptgroup-toggle svg { width: 1.1rem; height: 1.1rem; transition: transform .15s ease; }
        .v10-attemptgroup-head:hover .v10-attemptgroup-toggle { background: var(--v10-violet-soft); color: var(--v10-violet); }
        .v10-attemptgroup[open] .v10-attemptgroup-toggle svg { transform: rotate(180deg); }
        .v10-attemptgroup-list {
            list-style: none; margin: .5rem 0 0 1.25rem; padding: 0;
            display: flex; flex-direction: column; gap: .5rem;
        }
        .v10-attempt--sub { box-shadow: none; border: 1px solid var(--v10-line); padding: .75rem 1rem; }
        .v10-attempt--sub .v10-attempt-meta { margin: 0; color: var(--v10-ink); }

        @media (max-width: 40rem) {
            .v10-attempt { grid-template-columns: 1fr; gap: .75rem; }
            .v10-attempt .v10-pillbtn { justify-self: start; }
        }

        @media (prefers-reduced-motion: reduce) {
            .v10-body *, .v10-body *::before, .v10-body *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="v10-body">
<header class="v10-header">
    <a href="/quizzes" class="v10-brand">
        <span class="v10-brand-mark" aria-hidden="true">
            <svg width="12" height="16" viewBox="0 0 12 16"><circle cx="6" cy="4" r="3" fill="#FFC83D"/><path d="M3 15l1.6-7h2.8L9 15z" fill="#FFC83D"/></svg>
        </span>
        Quiz App
    </a>
    <nav aria-label="Main" class="v10-nav">
        <a href="/quizzes" class="v10-navlink" @if(request()->is('quizzes')) aria-current="page" @endif>All quizzes</a>
        @auth
            <a href="{{ route('profile') }}" class="v10-navlink" @if(request()->routeIs('profile')) aria-current="page" @endif>My profile</a>
        @endauth
    </nav>
</header>
<main class="v10-main">
    @yield('content')
</main>
@include('variants._switcher')
@livewireScripts
</body>
</html>
