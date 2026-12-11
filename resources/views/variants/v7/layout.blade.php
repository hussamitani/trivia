<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=press-start-2p:400|atkinson-hyperlegible:400,700&display=swap">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        :root {
            --v7-cabinet: #1B1446;
            --v7-screen: #2A2466;
            --v7-screen-deep: #221D57;
            --v7-gold: #FFC93C;
            --v7-cyan: #5CE1E6;
            --v7-pink: #FF5C9E;
            --v7-white: #F3F0FF;
            --v7-muted: #BDB5EE;
            --v7-px: 4px;
        }
        .v7-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(ellipse at 50% -10%, #3A2F8A 0%, transparent 60%),
                var(--v7-cabinet);
            color: var(--v7-white);
            font-family: 'Atkinson Hyperlegible', system-ui, sans-serif;
            font-size: 1.0625rem;
            line-height: 1.5;
        }
        .v7-pixel {
            font-family: 'Press Start 2P', ui-monospace, monospace;
            font-weight: 400;
            letter-spacing: 0;
            line-height: 1.6;
        }

        /* Pixel border: stepped corners built from box-shadows */
        .v7-pixbox {
            --v7-edge: var(--v7-muted);
            box-shadow:
                0 calc(var(--v7-px) * -1) 0 0 var(--v7-edge),
                0 var(--v7-px) 0 0 var(--v7-edge),
                calc(var(--v7-px) * -1) 0 0 0 var(--v7-edge),
                var(--v7-px) 0 0 0 var(--v7-edge);
        }

        /* Header */
        .v7-header { padding: 1.25rem 1rem .5rem; }
        .v7-header-inner {
            max-width: 72rem; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .v7-brand { font-size: .8rem; color: var(--v7-gold); text-shadow: 3px 3px 0 #000a; }
        .v7-navlink {
            font-size: .65rem; color: var(--v7-white); text-decoration: none;
            padding: .6rem .8rem; background: var(--v7-screen);
            --v7-edge: var(--v7-cyan);
        }
        .v7-navlink:hover { background: var(--v7-screen-deep); color: var(--v7-cyan); }

        .v7-main { flex: 1; padding: 1.5rem 1rem 5rem; }
        .v7-screen {
            max-width: 72rem; margin: 0 auto;
            background: var(--v7-screen);
            --v7-edge: #4C43A8;
            padding: 1.5rem;
        }
        @media (min-width: 640px) { .v7-screen { padding: 2rem 2.25rem; } }

        .v7-footer { text-align: center; padding: 1rem 1rem 4.5rem; color: var(--v7-muted); font-size: .55rem; }

        /* Focus */
        .v7-body a:focus-visible,
        .v7-body button:focus-visible {
            outline: 3px solid var(--v7-cyan);
            outline-offset: 8px;
        }

        /* Marquee bar */
        .v7-marquee {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: .75rem 1rem;
            padding-bottom: 1rem; margin-bottom: 1.5rem;
            border-bottom: 4px dashed #4C43A8;
        }
        .v7-pos { font-size: .7rem; color: var(--v7-muted); }
        .v7-pos strong { color: var(--v7-white); font-weight: 400; }
        .v7-clock {
            font-size: .85rem; color: var(--v7-gold);
            background: var(--v7-screen-deep); padding: .5rem .7rem;
            --v7-edge: var(--v7-gold);
        }
        .v7-clock-label { color: var(--v7-muted); font-size: .55rem; margin-right: .5rem; }
        .v7-meter {
            flex-basis: 100%; height: 12px; background: var(--v7-screen-deep);
            --v7-edge: #4C43A8; margin: 0 var(--v7-px);
        }
        .v7-meter-fill {
            height: 100%;
            background: repeating-linear-gradient(90deg, var(--v7-cyan) 0 8px, transparent 8px 12px);
        }

        /* Question */
        .v7-question { font-size: 1.5rem; font-weight: 400; line-height: 1.3; max-width: 60ch; margin: 0 0 .5rem; overflow-wrap: anywhere;
        }
        @media (min-width: 640px) { .v7-question { font-size: 1.75rem; } }
        .v7-hint { font-size: .6rem; color: var(--v7-cyan); margin: .75rem 0 0; }

        /* Options */
        .v7-options { display: flex; flex-direction: column; gap: 1.1rem; margin: 1.75rem var(--v7-px) 0; }
        .v7-opt {
            position: relative;
            display: flex; align-items: center; gap: .9rem;
            width: 100%; text-align: left;
            padding: .85rem 1rem .85rem 2.4rem;
            background: var(--v7-screen-deep); color: var(--v7-white);
            font: inherit; font-size: 1.05rem; line-height: 1.35;
            cursor: pointer;
            --v7-edge: var(--v7-muted);
            box-shadow:
                0 calc(var(--v7-px) * -1) 0 0 var(--v7-edge),
                0 var(--v7-px) 0 0 var(--v7-edge),
                calc(var(--v7-px) * -1) 0 0 0 var(--v7-edge),
                var(--v7-px) 0 0 0 var(--v7-edge),
                0 calc(var(--v7-px) * 2) 0 0 #0E0A2E;
        }
        .v7-opt:hover:not(.is-disabled) { background: #332C78; --v7-edge: var(--v7-white); }
        .v7-opt:active:not(.is-disabled) { transform: translateY(var(--v7-px)); }
        .v7-opt-text { overflow-wrap: anywhere; }
        .v7-cursor {
            position: absolute; left: .8rem; top: 50%; transform: translateY(-50%);
            width: 0; height: 0;
            border-top: 7px solid transparent; border-bottom: 7px solid transparent;
            border-left: 9px solid var(--v7-cabinet);
            visibility: hidden;
        }
        .v7-mark { flex: none; width: 22px; height: 22px; display: grid; place-items: center; }
        .v7-mark-multi { background: var(--v7-cabinet); box-shadow: inset 0 0 0 3px currentColor; }
        .v7-mark-check { display: none; font-family: 'Press Start 2P', monospace; font-size: 10px; line-height: 1; color: var(--v7-gold); }
        .v7-mark-single {
            --v7-oct: polygon(30% 0,70% 0,70% 15%,85% 15%,85% 30%,100% 30%,100% 70%,85% 70%,85% 85%,70% 85%,70% 100%,30% 100%,30% 85%,15% 85%,15% 70%,0 70%,0 30%,15% 30%,15% 15%,30% 15%);
            background: currentColor; clip-path: var(--v7-oct);
        }
        .v7-mark-single::before { content: ''; width: 14px; height: 14px; background: var(--v7-cabinet); clip-path: var(--v7-oct); }

        .v7-opt.is-selected {
            background: var(--v7-gold); color: var(--v7-cabinet); font-weight: 400;
            --v7-edge: #FFF1C2;
        }
        .v7-opt.is-selected:hover:not(.is-disabled) { background: #FFD666; --v7-edge: #FFF1C2; }
        .v7-opt.is-selected .v7-cursor { visibility: visible; }
        .v7-opt.is-selected .v7-mark-check { display: block; }
        .v7-opt.is-selected .v7-mark-single::before { width: 8px; height: 8px; background: var(--v7-gold); clip-path: none; box-shadow: 0 0 0 3px var(--v7-cabinet); }

        .v7-opt.is-disabled {
            cursor: not-allowed; color: #8F88C4;
            background: repeating-linear-gradient(135deg, var(--v7-screen-deep) 0 6px, #1C1849 6px 12px);
            --v7-edge: #4C43A8;
            box-shadow:
                0 calc(var(--v7-px) * -1) 0 0 var(--v7-edge),
                0 var(--v7-px) 0 0 var(--v7-edge),
                calc(var(--v7-px) * -1) 0 0 0 var(--v7-edge),
                var(--v7-px) 0 0 0 var(--v7-edge);
            transform: translateY(var(--v7-px));
        }

        /* Nav buttons */
        .v7-controls { display: flex; justify-content: space-between; gap: 1rem; margin-top: 2.5rem; padding: 0 var(--v7-px); }
        .v7-btn {
            font-family: 'Press Start 2P', monospace; font-size: .7rem; line-height: 1.4;
            padding: .9rem 1.1rem; cursor: pointer; border: 0;
            --v7-edge: var(--v7-muted);
            background: var(--v7-screen-deep); color: var(--v7-white);
            box-shadow:
                0 calc(var(--v7-px) * -1) 0 0 var(--v7-edge),
                0 var(--v7-px) 0 0 var(--v7-edge),
                calc(var(--v7-px) * -1) 0 0 0 var(--v7-edge),
                var(--v7-px) 0 0 0 var(--v7-edge),
                0 calc(var(--v7-px) * 2) 0 0 #0E0A2E;
        }
        .v7-btn:hover:not(:disabled) { background: #332C78; }
        .v7-btn:active:not(:disabled) { transform: translateY(var(--v7-px)); }
        .v7-btn-go { background: var(--v7-cyan); color: var(--v7-cabinet); --v7-edge: #C8F7F9; }
        .v7-btn-go:hover:not(:disabled) { background: #8BEBEE; }
        .v7-btn-submit { background: var(--v7-gold); color: var(--v7-cabinet); --v7-edge: #FFF1C2; }
        .v7-btn-submit:hover:not(:disabled) { background: #FFD666; }
        .v7-btn:disabled {
            cursor: not-allowed; color: #7D76B5; background: transparent;
            --v7-edge: #4C43A8;
            box-shadow:
                0 calc(var(--v7-px) * -1) 0 0 var(--v7-edge),
                0 var(--v7-px) 0 0 var(--v7-edge),
                calc(var(--v7-px) * -1) 0 0 0 var(--v7-edge),
                var(--v7-px) 0 0 0 var(--v7-edge);
        }

        /* Results: high-score board */
        .v7-board { text-align: center; padding-bottom: 1.75rem; margin-bottom: 2rem; border-bottom: 4px dashed #4C43A8; }
        .v7-board-title { font-size: .75rem; color: var(--v7-pink); margin: 0 0 1rem; }
        .v7-board-quiz { font-size: 1.5rem; font-weight: 700; line-height: 1.3; margin: 0 0 1.75rem; overflow-wrap: anywhere; }
        .v7-board-table { width: 100%; max-width: 30rem; margin: 0 auto; border-collapse: collapse; }
        .v7-board-table th, .v7-board-table td { padding: .6rem .25rem; font-size: .7rem; text-align: left; vertical-align: baseline; }
        .v7-board-table th { color: var(--v7-muted); font-weight: 400; width: 6.5rem; }
        .v7-board-table td { color: var(--v7-white); text-align: right; overflow-wrap: anywhere; }
        .v7-board-table tr + tr { border-top: 2px dotted #4C43A8; }
        .v7-board-score td { color: var(--v7-gold); font-size: 1.1rem; }
        @media (max-width: 420px) { .v7-board-score td { font-size: .85rem; } }

        .v7-review { margin-bottom: 2.5rem; }
        .v7-review-head { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .5rem; font-size: .6rem; color: var(--v7-muted); margin-bottom: .75rem; }
        .v7-review-head .v7-pts { color: var(--v7-cyan); }
        .v7-review-q { font-size: 1.2rem; font-weight: 400; line-height: 1.35; margin: 0 0 1rem; overflow-wrap: anywhere; }
        .v7-rlist { list-style: none; margin: 0 var(--v7-px); padding: 0; display: flex; flex-direction: column; gap: .9rem; }
        .v7-ropt {
            display: flex; flex-wrap: wrap; align-items: center; gap: .4rem .9rem;
            padding: .7rem .9rem; background: var(--v7-screen-deep); color: var(--v7-white);
            --v7-edge: #4C43A8;
        }
        .v7-ropt-icon { flex: none; font-family: 'Press Start 2P', monospace; font-size: .7rem; width: 1.5rem; text-align: center; }
        .v7-ropt-body { flex: 1 1 12rem; overflow-wrap: anywhere; }
        .v7-ropt-pts { font-size: .85rem; opacity: .9; }
        .v7-ropt-tag { font-family: 'Press Start 2P', monospace; font-size: .55rem; line-height: 1.5; padding: .35rem .5rem; margin-left: auto; }
        .v7-ropt.is-hit { background: var(--v7-cyan); color: var(--v7-cabinet); --v7-edge: #C8F7F9; font-weight: 400; }
        .v7-ropt.is-hit .v7-ropt-tag { background: var(--v7-cabinet); color: var(--v7-cyan); }
        .v7-ropt.is-missed { --v7-edge: var(--v7-cyan); outline: 2px dashed var(--v7-cyan); outline-offset: -8px; }
        .v7-ropt.is-missed .v7-ropt-icon, .v7-ropt.is-missed .v7-ropt-tag { color: var(--v7-cyan); }
        .v7-ropt.is-missed .v7-ropt-tag { border: 2px solid var(--v7-cyan); }
        .v7-ropt.is-wrong { background: var(--v7-pink); color: var(--v7-cabinet); --v7-edge: #FFC2DA; font-weight: 400; }
        .v7-ropt.is-wrong .v7-ropt-body { text-decoration: line-through; text-decoration-thickness: 2px; }
        .v7-ropt.is-wrong .v7-ropt-pts { text-decoration: none; display: inline-block; }
        .v7-ropt.is-wrong .v7-ropt-tag { background: var(--v7-cabinet); color: var(--v7-pink); }
        .v7-ropt.is-neutral { color: var(--v7-muted); }

        /* CRT: faint scanlines + vignette + rare flicker. Removed entirely for reduced motion. */
        .v7-crt::before {
            content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 50;
            background: repeating-linear-gradient(0deg, rgba(0,0,0,.14) 0 1px, transparent 1px 3px);
            mix-blend-mode: multiply;
        }
        .v7-crt::after {
            content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 51;
            background: radial-gradient(ellipse at center, transparent 60%, rgba(8,4,30,.45) 100%);
            animation: v7-flicker 7s steps(1) infinite;
        }
        @keyframes v7-flicker {
            0%, 96%, 100% { opacity: 1; }
            97% { opacity: .82; }
            98% { opacity: 1; }
        }
        @media (prefers-reduced-motion: reduce) {
            .v7-crt::before, .v7-crt::after { display: none; animation: none; }
            .v7-opt:active:not(.is-disabled), .v7-btn:active:not(:disabled) { transform: none; }
        }
    
        /* Desktop: answers in two columns to use the wider page. */
        @media (min-width: 64rem) {
            .v7-options { display: grid; grid-template-columns: 1fr 1fr; align-items: stretch; }
        }
    
        /* Long questions (over 120 characters) drop to a reading size: easier on the eyes than display type. */
        .v7-question.v7-question--long { font-size: clamp(1.0625rem, 1rem + .3vw, 1.2rem); line-height: 1.55; max-width: 65ch; }
    </style>
</head>
<body class="v7-body v7-crt">
<header class="v7-header">
    <div class="v7-header-inner">
        <div class="v7-pixel v7-brand">Quiz arcade</div>
        <nav aria-label="Main">
            <a href="/quizzes" class="v7-pixel v7-navlink v7-pixbox">All quizzes</a>
        </nav>
    </div>
</header>
<main class="v7-main">
    <div class="v7-screen v7-pixbox">
        @yield('content')
    </div>
</main>
<footer class="v7-footer v7-pixel">
    &copy; {{ date('Y') }} Quiz App. Insert coin to continue.
</footer>
@include('variants._switcher')
@livewireScripts
</body>
</html>
