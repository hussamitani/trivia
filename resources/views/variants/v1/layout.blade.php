<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=anybody:400,700,800,900|atkinson-hyperlegible:400,700|dotgothic16:400&display=swap">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        :root {
            --v1-set: #0A2E38;      /* studio backdrop, petrol */
            --v1-panel: #0F4350;    /* unlit answer panel */
            --v1-rim: #3E95A3;      /* panel rim light */
            --v1-cream: #FFF1DE;    /* stage-light white, body text */
            --v1-muted: #A9CDD2;    /* secondary text */
            --v1-lamp: #FF8A3D;     /* tangerine lamp: lit panels, countdown digits */
            --v1-lamp-ink: #2A1200;
            --v1-good: #5BD6A0;     /* correct */
            --v1-good-ink: #04261A;
            --v1-bad: #FF6B6B;      /* wrong */
            --v1-bad-ink: #2B0505;
            --v1-display: 'Anybody', 'Arial Narrow', sans-serif;
            --v1-body: 'Atkinson Hyperlegible', system-ui, sans-serif;
            --v1-dots: 'DotGothic16', ui-monospace, monospace;
        }

        .v1-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--v1-cream);
            font-family: var(--v1-body);
            font-size: 1.0625rem;
            line-height: 1.5;
            background-color: var(--v1-set);
            /* Two overhead spots and a floor wash: the stage lighting */
            background-image:
                radial-gradient(ellipse 38% 55% at 22% -8%, rgba(255, 241, 222, .13), transparent 70%),
                radial-gradient(ellipse 38% 55% at 78% -8%, rgba(255, 241, 222, .13), transparent 70%),
                radial-gradient(ellipse 70% 30% at 50% 108%, rgba(255, 138, 61, .10), transparent 70%);
            background-attachment: fixed;
        }

        .v1-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            max-width: 72rem;
            width: 100%;
            margin: 0 auto;
            padding: 1.25rem 1.25rem .5rem;
            box-sizing: border-box;
        }
        .v1-brand {
            font-family: var(--v1-display);
            font-weight: 900;
            font-stretch: 125%;
            font-size: 1.25rem;
            letter-spacing: .01em;
            color: var(--v1-cream);
            text-decoration: none;
        }
        .v1-navlink {
            color: var(--v1-cream);
            font-weight: 700;
            text-decoration: none;
            padding: .4rem .9rem;
            border: 2px solid var(--v1-rim);
            border-radius: 999px;
        }
        .v1-navlink:hover { background: var(--v1-panel); }

        .v1-main {
            flex: 1;
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: 1rem 1.25rem 6rem;
            box-sizing: border-box;
        }

        .v1-footer {
            text-align: center;
            color: var(--v1-muted);
            font-size: .875rem;
            padding: 1rem 1rem 4.5rem;
        }

        /* Focus: visible everywhere */
        .v1-body a:focus-visible,
        .v1-body button:focus-visible {
            outline: 3px solid var(--v1-cream);
            outline-offset: 3px;
        }

        /* ---------- Studio countdown display (the memorable element) ---------- */
        .v1-clock {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: .5rem auto 1.75rem;
        }
        .v1-clock-housing {
            position: relative;
            padding: .55rem 1.4rem .45rem;
            background: #041A20;
            border: 3px solid #1E5F6C;
            border-radius: 14px;
            box-shadow:
                inset 0 0 0 3px #062229,
                inset 0 0 22px rgba(255, 138, 61, .18),
                0 0 40px rgba(255, 138, 61, .12);
        }
        /* dot-matrix grid laid over the digits */
        .v1-clock-housing::after {
            content: '';
            position: absolute;
            inset: 6px;
            border-radius: 8px;
            pointer-events: none;
            background-image: radial-gradient(circle, transparent 55%, rgba(4, 26, 32, .55) 56%);
            background-size: 4px 4px;
        }
        .v1-clock-digits {
            display: block;
            font-family: var(--v1-dots);
            font-size: clamp(2.4rem, 9vw, 3.6rem);
            line-height: 1;
            letter-spacing: .08em;
            font-variant-numeric: tabular-nums;
            color: var(--v1-lamp);
            text-shadow: 0 0 6px rgba(255, 138, 61, .85), 0 0 18px rgba(255, 138, 61, .45);
        }
        .v1-clock-small .v1-clock-digits { font-size: clamp(1.8rem, 6vw, 2.4rem); }
        .v1-clock-caption {
            margin-top: .5rem;
            color: var(--v1-muted);
            font-size: .9375rem;
        }
        @media (prefers-reduced-motion: no-preference) {
            .v1-clock-housing { animation: v1-power-on .9s steps(6, end) 1; }
        }
        @keyframes v1-power-on {
            0% { opacity: .2; }
            40% { opacity: 1; }
            55% { opacity: .5; }
            100% { opacity: 1; }
        }

        /* ---------- Question ---------- */
        .v1-question { font-family: var(--v1-display); font-weight: 400;
            font-stretch: 90%;
            font-size: clamp(1.5rem, 4.2vw, 2.25rem);
            line-height: 1.2;
            text-align: center;
            max-width: 56ch;
            margin: 0 auto .75rem;
            text-wrap: balance;
            overflow-wrap: anywhere;
        }
        .v1-hint {
            text-align: center;
            color: var(--v1-muted);
            margin: 0 0 1.5rem;
        }

        /* ---------- Answer panels ---------- */
        .v1-panels {
            display: grid;
            grid-template-columns: 1fr;
            gap: .85rem;
            margin-top: 1.5rem;
        }
        @media (min-width: 640px) {
            .v1-panels { grid-template-columns: 1fr 1fr; }
        }
        .v1-panel {
            display: flex;
            align-items: center;
            gap: .9rem;
            width: 100%;
            min-height: 4rem;
            padding: .85rem 1.1rem;
            text-align: left;
            font: inherit;
            font-weight: 400;
            color: var(--v1-cream);
            background: linear-gradient(180deg, #13505F 0%, var(--v1-panel) 100%);
            border: 2px solid var(--v1-rim);
            border-radius: 6px 22px 6px 22px;
            box-shadow: inset 0 1px 0 rgba(255, 241, 222, .12);
            cursor: pointer;
            overflow-wrap: anywhere;
        }
        .v1-panel:hover:not(.is-disabled) {
            border-color: var(--v1-cream);
            background: linear-gradient(180deg, #186172 0%, #11495A 100%);
        }
        .v1-panel.is-selected {
            color: var(--v1-lamp-ink);
            background: linear-gradient(180deg, #FFA466 0%, var(--v1-lamp) 100%);
            border-color: #FFD2B0;
            box-shadow: 0 0 0 3px rgba(255, 138, 61, .25), 0 0 28px rgba(255, 138, 61, .45);
        }
        .v1-panel.is-selected:hover { background: linear-gradient(180deg, #FFB07A 0%, #FF964F 100%); }
        .v1-panel.is-disabled {
            cursor: not-allowed;
            color: rgba(169, 205, 210, .75);
            background: #0C3742;
            border-style: dashed;
            border-color: rgba(62, 149, 163, .55);
            box-shadow: none;
        }
        @media (prefers-reduced-motion: no-preference) {
            .v1-panel { transition: background-color .15s, box-shadow .2s, border-color .15s; }
        }

        /* radio / checkbox lamp */
        .v1-lamp {
            flex: none;
            display: grid;
            place-items: center;
            width: 1.4rem;
            height: 1.4rem;
            border: 2px solid currentColor;
            box-sizing: border-box;
        }
        .v1-lamp-radio { border-radius: 50%; }
        .v1-lamp-check { border-radius: 4px; }
        .v1-panel.is-selected .v1-lamp-radio::after {
            content: '';
            width: .6rem;
            height: .6rem;
            border-radius: 50%;
            background: currentColor;
        }
        .v1-panel.is-selected .v1-lamp-check::after {
            content: '';
            width: .35rem;
            height: .7rem;
            margin-top: -.15rem;
            border: solid currentColor;
            border-width: 0 3px 3px 0;
            transform: rotate(45deg);
        }

        /* ---------- Controls ---------- */
        .v1-controls {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 2.25rem;
        }
        .v1-btn {
            font: inherit;
            font-weight: 700;
            padding: .8rem 1.4rem;
            border-radius: 999px;
            cursor: pointer;
            border: 2px solid var(--v1-rim);
            color: var(--v1-cream);
            background: transparent;
        }
        .v1-btn:hover:not(:disabled) { background: var(--v1-panel); }
        .v1-btn-go {
            color: var(--v1-set);
            background: var(--v1-cream);
            border-color: var(--v1-cream);
        }
        .v1-btn-go:hover:not(:disabled) { background: #FFFFFF; }
        .v1-btn:disabled {
            cursor: not-allowed;
            color: rgba(169, 205, 210, .6);
            border-style: dashed;
            border-color: rgba(62, 149, 163, .5);
        }

        /* ---------- Results ---------- */
        .v1-title {
            font-family: var(--v1-display);
            font-weight: 900;
            font-stretch: 115%;
            font-size: clamp(1.75rem, 5vw, 2.75rem);
            line-height: 1.1;
            text-align: center;
            margin: .25rem 0 .5rem;
            text-wrap: balance;
        }
        .v1-contestant {
            text-align: center;
            color: var(--v1-muted);
            margin: 0 0 1.5rem;
        }
        .v1-board {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem 1.5rem;
            margin-bottom: 3rem;
        }
        .v1-board .v1-clock { margin: 0; }
        .v1-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .5rem 1.25rem;
            color: var(--v1-muted);
            font-size: .9375rem;
            margin: 0 0 2.5rem;
            padding: 0;
            list-style: none;
        }
        .v1-legend li { display: flex; align-items: center; gap: .4rem; }

        .v1-round { margin-bottom: 2.75rem; }
        .v1-round-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 1rem;
            color: var(--v1-muted);
            border-bottom: 2px solid #1E5F6C;
            padding-bottom: .4rem;
            margin-bottom: .9rem;
        }
        .v1-round-head strong { color: var(--v1-cream); }
        .v1-round-q { font-family: var(--v1-display); font-weight: 400;
            font-stretch: 90%;
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            line-height: 1.25;
            margin: 0 0 1rem;
            max-width: 60ch;
            overflow-wrap: anywhere;
        }
        .v1-results-list { display: flex; flex-direction: column; gap: .6rem; }
        .v1-result {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: .4rem .9rem;
            padding: .75rem 1rem;
            border: 2px solid rgba(62, 149, 163, .55);
            border-radius: 6px 18px 6px 18px;
            background: #0C3742;
            color: var(--v1-muted);
            cursor: default;
            overflow-wrap: anywhere;
        }
        .v1-result-text { flex: 1 1 14rem; }
        .v1-result-pts { font-size: .875rem; white-space: nowrap; }
        .v1-result-tag {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-weight: 700;
            font-size: .875rem;
            white-space: nowrap;
        }
        .v1-sym {
            display: inline-grid;
            place-items: center;
            width: 1.4rem;
            height: 1.4rem;
            border-radius: 50%;
            font-size: .85rem;
            font-weight: 700;
            line-height: 1;
            flex: none;
        }
        /* selected + correct: solid mint, filled tick */
        .v1-result-hit { background: var(--v1-good); border-color: var(--v1-good); color: var(--v1-good-ink); font-weight: 400; }
        .v1-result-hit .v1-sym { background: var(--v1-good-ink); color: var(--v1-good); }
        /* correct but missed: mint dashed outline, hollow tick */
        .v1-result-miss { background: transparent; border: 2px dashed var(--v1-good); color: var(--v1-cream); }
        .v1-result-miss .v1-sym { border: 2px solid var(--v1-good); color: var(--v1-good); }
        /* selected but wrong: coral, striped, cross */
        .v1-result-wrong {
            border-color: var(--v1-bad);
            color: var(--v1-bad-ink);
            font-weight: 400;
            background: repeating-linear-gradient(135deg, var(--v1-bad) 0 12px, #F45A5A 12px 24px);
        }
        .v1-result-wrong .v1-sym { background: var(--v1-bad-ink); color: var(--v1-bad); }
        /* legend swatches reuse the same treatments */
        .v1-legend .v1-sym { width: 1.2rem; height: 1.2rem; font-size: .75rem; }
        .v1-sym-hit { background: var(--v1-good); color: var(--v1-good-ink); }
        .v1-sym-miss { border: 2px solid var(--v1-good); color: var(--v1-good); }
        .v1-sym-wrong { background: var(--v1-bad); color: var(--v1-bad-ink); }

        @media (max-width: 420px) {
            .v1-header, .v1-main { padding-left: .9rem; padding-right: .9rem; }
            .v1-btn { padding: .75rem 1.05rem; }
            .v1-clock-housing { padding: .5rem .9rem .4rem; }
        }
    
        /* Long questions (over 120 characters) drop to a reading size: easier on the eyes than display type. */
        .v1-question { font-size: clamp(1.35rem, 1.1rem + .9vw, 1.75rem); line-height: 1.3; }
        .v1-question.v1-question--long { font-family: var(--v1-body, 'Atkinson Hyperlegible', sans-serif); font-stretch: 100%; font-size: clamp(1.0625rem, 1rem + .3vw, 1.25rem); line-height: 1.55; text-align: left; max-width: 65ch; text-wrap: pretty; }
    </style>
</head>
<body class="v1-body">
<header class="v1-header">
    <a href="/quizzes" class="v1-brand">Quiz App</a>
    <nav aria-label="Main">
        <a href="/quizzes" class="v1-navlink">All quizzes</a>
    </nav>
</header>
<main class="v1-main">
    @yield('content')
</main>
<footer class="v1-footer">
    &copy; {{ date('Y') }} Quiz App
</footer>
@include('variants._switcher')
@livewireScripts
</body>
</html>
