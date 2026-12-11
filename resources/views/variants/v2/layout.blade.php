<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=atkinson-hyperlegible:400,700|caveat:600,700&display=swap">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        :root {
            --v2-wall:  #4A2C22; /* pub wall, oxblood-brown */
            --v2-wood:  #6B4428; /* board frame, bar wood */
            --v2-board: #24332D; /* chalkboard slate */
            --v2-chalk: #ECEDE4; /* chalk white */
            --v2-paper: #FBF6D6; /* answer sheet, legal-pad yellow */
            --v2-rule:  #B9CBE0; /* ruled lines */
            --v2-ink:   #1F3A8A; /* team's biro */
            --v2-red:   #B1232B; /* quizmaster's red pen */
            --v2-text:  #2A2620;
            --v2-hand:  'Caveat', 'Comic Sans MS', cursive;
            --v2-body:  'Atkinson Hyperlegible', system-ui, sans-serif;
        }
        .v2-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--v2-wall);
            color: var(--v2-text);
            font-family: var(--v2-body);
            font-size: 1.0625rem;
            line-height: 1.5;
        }
        .v2-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 1rem;
            max-width: 72rem;
            width: 100%;
            margin: 0 auto;
            padding: 1.25rem 1rem .75rem;
            box-sizing: border-box;
            color: var(--v2-chalk);
        }
        .v2-brand { font-weight: 700; font-size: 1.125rem; letter-spacing: .01em; }
        .v2-top a {
            color: var(--v2-chalk);
            text-decoration: underline;
            text-decoration-thickness: 1px;
            text-underline-offset: 4px;
            border-radius: 3px;
        }
        .v2-top a:hover { text-decoration-thickness: 2px; }
        .v2-main {
            flex: 1;
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: .5rem 1rem 5.5rem; /* room for the variant switcher */
            box-sizing: border-box;
        }

        /* Focus: yellow chalk on dark surfaces, biro blue on paper */
        .v2-body :focus-visible { outline: 3px solid #F2C94C; outline-offset: 3px; }
        .v2-sheet :focus-visible { outline: 3px solid var(--v2-ink); outline-offset: 2px; }

        /* ---------- Chalkboard ---------- */
        .v2-board {
            position: relative;
            background:
                radial-gradient(ellipse at 20% 30%, rgba(236,237,228,.06), transparent 55%),
                radial-gradient(ellipse at 80% 75%, rgba(236,237,228,.045), transparent 50%),
                var(--v2-board);
            color: var(--v2-chalk);
            border: 12px solid var(--v2-wood);
            border-radius: 6px;
            box-shadow: inset 0 0 0 2px rgba(0,0,0,.25), 0 6px 0 rgba(0,0,0,.25);
            padding: 1.25rem 1.5rem 1.75rem;
        }
        .v2-board-meta {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 1rem;
            font-size: .95rem;
            color: rgba(236,237,228,.82);
            border-bottom: 2px dashed rgba(236,237,228,.25);
            padding-bottom: .6rem;
            margin-bottom: 1rem;
        }
        .v2-clock { font-variant-numeric: tabular-nums; }
        .v2-question { font-size: clamp(1.2rem, 1.05rem + .8vw, 1.55rem); font-weight: 400;
            line-height: 1.3;
            margin: 0;
            max-width: 64ch;
            text-wrap: pretty;
        }
        .v2-hint {
            margin: .75rem 0 0;
            font-family: var(--v2-hand);
            font-size: 1.5rem;
            line-height: 1.1;
            color: #F2C94C;
        }

        /* ---------- Answer sheet ---------- */
        .v2-sheet {
            position: relative;
            margin: -.5rem .75rem 0;
            background:
                linear-gradient(90deg, transparent 2.75rem, rgba(177,35,43,.55) 2.75rem, rgba(177,35,43,.55) calc(2.75rem + 2px), transparent calc(2.75rem + 2px)),
                var(--v2-paper);
            color: var(--v2-text);
            border-radius: 2px;
            box-shadow: 0 2px 0 rgba(0,0,0,.18), 0 10px 22px rgba(0,0,0,.28);
            padding: 1.25rem 1.25rem 1.25rem 3.5rem;
            transform: rotate(-.4deg);
        }
        .v2-sheet::before { /* tape holding the sheet under the board */
            content: "";
            position: absolute;
            top: -12px; left: 50%;
            width: 88px; height: 22px;
            transform: translateX(-50%) rotate(2deg);
            background: rgba(236,237,228,.6);
            box-shadow: 0 1px 2px rgba(0,0,0,.15);
        }
        .v2-options { list-style: none; margin: 0; padding: 0; }
        .v2-options li { border-bottom: 1px solid var(--v2-rule); }
        .v2-options li:first-child { border-top: 1px solid var(--v2-rule); }

        .v2-opt {
            all: unset;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            gap: .9rem;
            width: 100%;
            min-height: 3.25rem;
            padding: .6rem .5rem;
            cursor: pointer;
            font-family: var(--v2-body);
            font-size: 1.0625rem;
            line-height: 1.4;
            color: var(--v2-text);
        }
        .v2-opt:hover:not(.is-disabled) { background: rgba(31,58,138,.06); }
        .v2-box {
            flex: none;
            position: relative;
            width: 1.4rem; height: 1.4rem;
            border: 2px solid var(--v2-text);
            background: #fff;
        }
        .v2-opt--single .v2-box { border-radius: 50%; }
        .v2-opt--multi  .v2-box { border-radius: 3px; }
        .v2-opt.is-selected { color: var(--v2-ink); font-weight: 400; }
        .v2-opt.is-selected .v2-box { border-color: var(--v2-ink); }
        /* biro dot for single choice */
        .v2-opt--single.is-selected .v2-box::after {
            content: ""; position: absolute; inset: 3px;
            border-radius: 50%; background: var(--v2-ink);
        }
        /* biro tick for multiple choice, overshooting the box like a real pen */
        .v2-opt--multi.is-selected .v2-box::after {
            content: ""; position: absolute;
            left: 4px; top: -6px; width: 8px; height: 18px;
            border: solid var(--v2-ink); border-width: 0 3.5px 3.5px 0;
            border-radius: 0 0 3px 0;
            transform: rotate(40deg);
        }
        .v2-opt.is-disabled { cursor: not-allowed; color: #8A8474; }
        .v2-opt.is-disabled .v2-box { border-style: dashed; border-color: #A39D8B; background: transparent; }
        .v2-opt.is-disabled .v2-opt-text { text-decoration: line-through; text-decoration-color: rgba(138,132,116,.6); }

        .v2-nav {
            display: flex;
            justify-content: space-between;
            gap: .75rem;
            margin-top: 1.25rem;
        }
        .v2-btn {
            all: unset;
            box-sizing: border-box;
            cursor: pointer;
            padding: .7rem 1.2rem;
            font-family: var(--v2-body);
            font-weight: 700;
            font-size: 1rem;
            border-radius: 4px;
            text-align: center;
        }
        .v2-btn--ghost { border: 2px solid var(--v2-text); color: var(--v2-text); }
        .v2-btn--ghost:hover:not(:disabled) { background: rgba(42,38,32,.07); }
        .v2-btn--go { background: var(--v2-ink); color: #fff; border: 2px solid var(--v2-ink); }
        .v2-btn--go:hover { background: #172C6B; }
        .v2-btn--hand-in { background: var(--v2-red); border-color: var(--v2-red); }
        .v2-btn--hand-in:hover { background: #8E1B22; }
        .v2-btn:disabled { cursor: not-allowed; border-style: dashed; color: #8A8474; border-color: #A39D8B; }

        /* ---------- Results: the marked sheet ---------- */
        .v2-scorecard { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem 1.5rem; }
        .v2-scorecard h1 { margin: 0 0 .35rem; font-size: clamp(1.35rem, 1.1rem + 1vw, 1.8rem); line-height: 1.25; }
        .v2-scorecard dl { margin: 0; display: grid; grid-template-columns: auto 1fr; gap: .15rem .75rem; color: rgba(236,237,228,.85); }
        .v2-scorecard dt { font-weight: 400; }
        .v2-scorecard dd { margin: 0; color: var(--v2-chalk); font-weight: 700; font-variant-numeric: tabular-nums; }
        .v2-total {
            font-family: var(--v2-hand);
            font-weight: 700;
            font-size: 2.6rem;
            line-height: 1;
            color: var(--v2-chalk);
            padding: .55rem 1.1rem .45rem;
            border: 3px solid #F2C94C;
            border-radius: 52% 46% 55% 44% / 50% 56% 44% 50%;
            transform: rotate(-4deg);
            white-space: nowrap;
        }
        .v2-total small { display: block; font-family: var(--v2-body); font-size: .8rem; font-weight: 400; text-align: center; color: rgba(236,237,228,.8); margin-bottom: .2rem; }

        .v2-round { padding: 1.25rem 0 1.5rem; border-bottom: 2px solid var(--v2-rule); }
        .v2-round:last-child { border-bottom: 0; padding-bottom: .25rem; }
        .v2-round-head { display: flex; justify-content: space-between; gap: 1rem; font-size: .95rem; color: #5E584A; margin-bottom: .35rem; }
        .v2-round-q { margin: 0 0 .75rem; font-size: 1.2rem; font-weight: 400; line-height: 1.35; text-wrap: pretty; }
        .v2-mark-row {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .25rem .75rem;
            padding: .55rem .25rem;
            min-height: 2.75rem;
            border-bottom: 1px solid var(--v2-rule);
        }
        .v2-mark-row .v2-box { width: 1.2rem; height: 1.2rem; border-radius: 3px; }
        .v2-mark-row.is-picked .v2-box { border-color: var(--v2-ink); }
        .v2-mark-row.is-picked .v2-box::after {
            content: ""; position: absolute; inset: 3px; background: var(--v2-ink); border-radius: 1px;
        }
        .v2-mark-text { flex: 1 1 12rem; }
        .v2-mark-row.is-picked .v2-mark-text { color: var(--v2-ink); font-weight: 400; }
        .v2-pts { font-size: .9rem; color: #5E584A; font-weight: 400; }
        /* the quizmaster's red pen, in the margin */
        .v2-pen {
            position: absolute;
            left: -3.05rem; top: 50%;
            width: 2.1rem; height: 2.1rem;
            transform: translateY(-50%);
            color: var(--v2-red);
        }
        .v2-pen svg { width: 100%; height: 100%; display: block; }
        .v2-verdict {
            font-family: var(--v2-hand);
            font-weight: 700;
            font-size: 1.35rem;
            line-height: 1;
            color: var(--v2-red);
            white-space: nowrap;
        }
        /* correct answer the team missed: red ring drawn round it */
        .v2-mark-row.is-missed .v2-mark-text span:first-child {
            border: 2px solid var(--v2-red);
            border-radius: 48% 52% 46% 54% / 60% 45% 55% 40%;
            padding: .05rem .45rem;
            margin-left: -.45rem;
        }
        .v2-mark-row.is-wrong .v2-mark-text span:first-child {
            text-decoration: line-through;
            text-decoration-color: var(--v2-red);
            text-decoration-thickness: 2px;
        }
        .v2-actions { margin-top: 1.25rem; }
        .v2-link-btn { display: inline-block; text-decoration: none; }

        @media (prefers-reduced-motion: no-preference) {
            .v2-pen path { stroke-dasharray: 60; stroke-dashoffset: 60; animation: v2-draw .45s ease-out forwards; }
            .v2-opt .v2-box::after { animation: v2-pop .12s ease-out; }
        }
        @keyframes v2-draw { to { stroke-dashoffset: 0; } }
        @keyframes v2-pop { from { opacity: 0; } to { opacity: 1; } }

        @media (max-width: 480px) {
            .v2-board { border-width: 8px; padding: 1rem 1rem 1.5rem; }
            .v2-sheet { margin: -.5rem .25rem 0; padding: 1rem .75rem 1rem 3rem; transform: none; background:
                linear-gradient(90deg, transparent 2.3rem, rgba(177,35,43,.55) 2.3rem, rgba(177,35,43,.55) calc(2.3rem + 2px), transparent calc(2.3rem + 2px)),
                var(--v2-paper); }
            .v2-pen { left: -2.75rem; width: 1.8rem; height: 1.8rem; }
            .v2-nav .v2-btn { flex: 1; }
        }
    
        /* Long questions (over 120 characters) drop to a reading size: easier on the eyes than display type. */
        .v2-question.v2-question--long { font-size: clamp(1.0625rem, 1rem + .3vw, 1.2rem); line-height: 1.55; max-width: 65ch; }
    </style>
</head>
<body class="v2-body">
<header class="v2-top">
    <span class="v2-brand">Quiz night</span>
    <a href="/quizzes">All quizzes</a>
</header>
<main class="v2-main">
    @yield('content')
</main>
@include('variants._switcher')
@livewireScripts
</body>
</html>
