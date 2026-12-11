<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bagel-fat-one:400|courier-prime:400,400i,700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        /* v9: Risograph quiz zine.
           Brand inks (pink + blue) only print chrome and display type.
           State inks carry meaning: deep blue = your pick, green = correct, bright red = wrong. */
        :root {
            --v9-paper: #EDEEEA;      /* cool uncoated stock */
            --v9-pink: #FF48B0;       /* fluorescent pink: misregistered display plate + focus ring only */
            --v9-blue: #0078BF;       /* medium blue: display type */
            --v9-blue-tint: #A6CBDD;  /* blue ink at ~30% halftone: chrome tints, hover */
            --v9-deep: #002284;       /* pink x blue overprint: body text, selected answer fill (11.5:1 with paper) */
            --v9-green: #00A95C;      /* riso Green: correct */
            --v9-green-tint: #99DDBE; /* green at ~40% halftone: correct answer you missed */
            --v9-red: #F15060;        /* riso Bright Red: wrong */
            --v9-night: #00143A;      /* text printed on green (5.9:1) and red (5.2:1) */
        }

        .v9-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--v9-paper);
            color: var(--v9-deep);
            font-family: 'Courier Prime', 'Courier New', monospace;
            font-size: 1.0625rem;
            line-height: 1.55;
        }

        /* Grain: SVG noise printed over everything, multiplied like toner on paper */
        .v9-body::after {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 50;
            opacity: .22;
            mix-blend-mode: multiply;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='220' height='220'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 .1  0 0 0 0 .1  0 0 0 0 .3  0 0 0 1.4 -.45'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>");
        }

        .v9-display { font-family: 'Bagel Fat One', 'Arial Black', sans-serif; font-weight: 400; line-height: .95; }

        /* The one memorable thing: misregistered two-ink display type.
           Pink plate sits underneath, shifted; blue plate multiplies on top. */
        .v9-misreg {
            position: relative;
            display: inline-block;
            isolation: isolate;
            color: var(--v9-blue);
        }
        .v9-misreg::before {
            content: attr(data-ink);
            content: attr(data-ink) / "";
            position: absolute;
            left: 0; top: 0;
            color: var(--v9-pink);
            transform: translate(.06em, .045em);
            z-index: -1;
            animation: v9-register .7s cubic-bezier(.2,.9,.3,1.2) both;
        }
        .v9-misreg > span { position: relative; mix-blend-mode: multiply; }
        @keyframes v9-register {
            from { transform: translate(.35em, -.2em); opacity: 0; }
            to   { transform: translate(.06em, .045em); opacity: 1; }
        }

        /* Chrome */
        .v9-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            max-width: 72rem;
            width: 100%;
            margin: 0 auto;
            padding: 1.5rem 1.25rem .75rem;
            box-sizing: border-box;
        }
        .v9-brand { font-size: 2rem; text-decoration: none; }
        .v9-navlink {
            color: var(--v9-deep);
            font-weight: 700;
            text-decoration: underline;
            text-decoration-color: var(--v9-blue);
            text-decoration-thickness: 4px;
            text-underline-offset: 4px;
        }
        .v9-navlink:hover { background: var(--v9-blue-tint); }

        .v9-main {
            flex: 1;
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: .75rem 1.25rem 6rem;
            box-sizing: border-box;
        }
        .v9-sheet {
            position: relative;
            background: var(--v9-paper);
            border: 2px solid var(--v9-deep);
            padding: 1.75rem 1.5rem 1.5rem;
            box-shadow: 7px 7px 0 var(--v9-blue-tint);
        }
        @media (min-width: 640px) {
            .v9-sheet { padding: 2.25rem 2.5rem 2rem; transform: rotate(-.35deg); }
        }

        .v9-footer {
            text-align: center;
            font-size: .875rem;
            padding: 0 1rem 5rem;
        }

        /* Shared controls */
        .v9-body a:focus-visible,
        .v9-body button:focus-visible {
            outline: 3px solid var(--v9-deep);
            outline-offset: 3px;
            box-shadow: 0 0 0 7px var(--v9-pink);
        }

        .v9-btn {
            font: inherit;
            font-weight: 700;
            padding: .7rem 1.2rem;
            border: 2px solid var(--v9-deep);
            background: var(--v9-paper);
            color: var(--v9-deep);
            cursor: pointer;
            min-height: 2.75rem;
        }
        .v9-btn:hover:not(:disabled) { background: var(--v9-blue-tint); }
        .v9-btn--go {
            background: var(--v9-deep);
            color: var(--v9-paper);
            box-shadow: 4px 4px 0 var(--v9-blue);
        }
        .v9-btn--go:hover:not(:disabled) { background: var(--v9-deep); box-shadow: 6px 6px 0 var(--v9-blue); }
        .v9-btn--go:active:not(:disabled) { transform: translate(3px, 3px); box-shadow: 1px 1px 0 var(--v9-blue); }
        .v9-btn:disabled {
            cursor: not-allowed;
            border-style: dashed;
            color: #4A5A92;
            background-image: radial-gradient(var(--v9-blue-tint) 1px, transparent 1.3px);
            background-size: 6px 6px;
        }

        /* Attempt screen */
        .v9-meta { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; }
        .v9-pos { font-weight: 700; }
        .v9-timer {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            border: 2px solid var(--v9-deep);
            padding: .15rem .55rem;
            transform: rotate(1.5deg);
            background: var(--v9-blue-tint);
        }
        .v9-qhead { display: flex; gap: 1.1rem; align-items: flex-start; margin: 1.25rem 0 1.5rem; }
        .v9-qnum { font-size: clamp(4.5rem, 16vw, 7rem); flex: none; }
        .v9-qtext { font-size: clamp(1.2rem, 3.6vw, 1.5rem); font-weight: 400; line-height: 1.35; margin: .35rem 0 0; max-width: 60ch; overflow-wrap: anywhere; }
        .v9-hint {
            display: inline-block;
            margin-top: .6rem;
            padding: .05rem .45rem;
            background: var(--v9-blue-tint);
            font-size: .95rem;
        }

        .v9-options { display: flex; flex-direction: column; gap: .7rem; }
        .v9-opt {
            display: flex;
            align-items: center;
            gap: .85rem;
            width: 100%;
            text-align: left;
            font: inherit;
            font-weight: 400;
            color: var(--v9-deep);
            background: var(--v9-paper);
            border: 2px solid var(--v9-deep);
            padding: .75rem 1rem;
            cursor: pointer;
            min-height: 3rem;
            overflow-wrap: anywhere;
        }
        .v9-opt:hover:not(.is-disabled) { background: var(--v9-blue-tint); }
        .v9-mark {
            flex: none;
            width: 1.3rem; height: 1.3rem;
            border: 2px solid var(--v9-deep);
            display: grid; place-items: center;
            background: var(--v9-paper);
            font-size: .95rem; line-height: 1; font-weight: 700;
        }
        .v9-mark--radio { border-radius: 50%; }
        /* Selected: solid deep-ink slab, paper text, paper-filled marker, offset blue plate. Text weight stays 400. */
        .v9-opt.is-selected,
        .v9-opt.is-selected:hover {
            background: var(--v9-deep);
            color: var(--v9-paper);
            box-shadow: 5px 5px 0 var(--v9-blue);
        }
        .v9-opt.is-selected .v9-mark {
            background: var(--v9-paper);
            border-color: var(--v9-paper);
            color: var(--v9-deep);
            transform: scale(1.15);
        }
        .v9-mark--radio .v9-dot { width: .6rem; height: .6rem; border-radius: 50%; background: var(--v9-deep); }
        .v9-opt.is-disabled {
            cursor: not-allowed;
            border-style: dashed;
            color: #4A5A92;
            background-image: radial-gradient(var(--v9-blue-tint) 1px, transparent 1.3px);
            background-size: 6px 6px;
        }
        .v9-opt.is-disabled .v9-mark { border-style: dashed; }

        .v9-nav { display: flex; justify-content: space-between; gap: .75rem; margin-top: 2rem; flex-wrap: wrap; }

        /* Results */
        .v9-title { font-size: clamp(2rem, 7vw, 3rem); margin: 0 0 1rem; overflow-wrap: anywhere; }
        .v9-score { font-size: clamp(3.25rem, 13vw, 5.5rem); }
        .v9-stats { display: grid; grid-template-columns: auto 1fr; gap: .2rem 1rem; margin: 1.25rem 0 0; }
        .v9-stats dt { font-weight: 700; }
        .v9-stats dd { margin: 0; font-variant-numeric: tabular-nums; }
        .v9-cut {
            border: 0;
            border-top: 2px dashed var(--v9-deep);
            margin: 2rem 0;
        }
        .v9-rq + .v9-rq { margin-top: 2.25rem; }
        .v9-rq-head { display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-weight: 700; }
        .v9-pts { background: var(--v9-blue-tint); padding: 0 .4rem; font-weight: 400; }
        .v9-rq-text { font-size: 1.2rem; font-weight: 400; line-height: 1.35; margin: .5rem 0 .9rem; max-width: 60ch; overflow-wrap: anywhere; }
        .v9-res {
            display: flex;
            align-items: flex-start;
            gap: .8rem;
            border: 2px solid var(--v9-deep);
            padding: .65rem .9rem;
            font-weight: 400;
            overflow-wrap: anywhere;
        }
        .v9-res-body { flex: 1; min-width: 0; }
        .v9-res-note { display: block; font-size: .875rem; }
        .v9-res-badge { flex: none; font-size: .875rem; font-weight: 700; padding: .05rem .45rem; border: 2px solid currentColor; align-self: center; }
        .v9-res .v9-mark { margin-top: .1rem; }
        /* selected and correct: solid green ink, check mark */
        .v9-res--hit { background: var(--v9-green); border-color: var(--v9-night); color: var(--v9-night); }
        .v9-res--hit .v9-mark { border-color: var(--v9-night); background: var(--v9-paper); color: var(--v9-night); }
        .v9-res--hit .v9-res-badge { background: var(--v9-paper); }
        /* correct, missed: green halftone stripes, dashed green border, hollow ring */
        .v9-res--missed {
            border: 2px dashed var(--v9-green);
            background: repeating-linear-gradient(-45deg, var(--v9-green-tint) 0 7px, var(--v9-paper) 7px 12px);
        }
        .v9-res--missed .v9-mark { border-color: var(--v9-green); color: var(--v9-deep); }
        .v9-res--missed .v9-res-text,
        .v9-res--missed .v9-res-note,
        .v9-res--missed .v9-res-badge { background: var(--v9-paper); }
        /* selected, wrong: solid bright red ink, cross mark, heavy left bar */
        .v9-res--wrong { background: var(--v9-red); border-color: var(--v9-night); color: var(--v9-night); box-shadow: inset 6px 0 0 var(--v9-night); padding-left: 1.3rem; }
        .v9-res--wrong .v9-mark { border-color: var(--v9-night); background: var(--v9-paper); color: var(--v9-night); }
        .v9-res--wrong .v9-res-badge { background: var(--v9-paper); }
        /* neutral: unprinted, faint border */
        .v9-res--plain { border-color: var(--v9-blue-tint); }
        .v9-res--plain .v9-mark { border-color: var(--v9-blue-tint); }

        @media (max-width: 420px) {
            .v9-res { flex-wrap: wrap; }
            .v9-res-badge { margin-left: 2.1rem; }
            .v9-btn { flex: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            .v9-misreg::before { animation: none; }
            .v9-btn--go:active:not(:disabled) { transform: none; }
        }
    
        /* Desktop: answers in two columns to use the wider page. */
        @media (min-width: 64rem) {
            .v9-options { display: grid; grid-template-columns: 1fr 1fr; align-items: stretch; }
        }
    
        /* Long questions (over 120 characters) drop to a reading size: easier on the eyes than display type. */
        .v9-qtext.v9-qtext--long { font-size: clamp(1rem, .95rem + .25vw, 1.125rem); line-height: 1.6; max-width: 65ch; }
    </style>
</head>
<body class="v9-body">
<header class="v9-header">
    <a href="/quizzes" class="v9-brand v9-display v9-misreg" data-ink="Quiz App" aria-label="Quiz App, all quizzes"><span>Quiz App</span></a>
    <nav aria-label="Main">
        <a href="/quizzes" class="v9-navlink">Quizzes</a>
    </nav>
</header>
<main class="v9-main">
    <div class="v9-sheet">
        @yield('content')
    </div>
</main>
<footer class="v9-footer">
    Quiz App, printed in four riso inks, {{ date('Y') }}
</footer>
@include('variants._switcher')
@livewireScripts
</body>
</html>
