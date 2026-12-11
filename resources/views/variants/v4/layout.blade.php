<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=atkinson-hyperlegible:400,700|courier-prime:400,700|kalam:400,700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        :root {
            --v4-desk: #3F5A63;
            --v4-desk-deep: #344C54;
            --v4-paper: #FDFDF8;
            --v4-paper-back: #F1F1EA;
            --v4-rule: #A9C8E8;
            --v4-margin: #D9534F;
            --v4-red-ink: #B3261E;
            --v4-ink: #1C2B4A;
            --v4-ink-soft: #4A5873;
            --v4-high: #FBE87A;
            --v4-green: #1E6B45;
            --v4-line: 2rem;
            --v4-gutter: 3.5rem;
        }
        .v4-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--v4-desk);
            background-image: radial-gradient(rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 5px 5px;
            color: var(--v4-ink);
            font-family: 'Atkinson Hyperlegible', ui-sans-serif, system-ui, sans-serif;
            font-size: 1.0625rem;
            line-height: 1.5;
        }
        .v4-top {
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: 1.25rem 1.25rem 0;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
            box-sizing: border-box;
        }
        .v4-brand {
            font-family: 'Kalam', cursive;
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff;
            text-decoration: none;
        }
        .v4-toplink {
            color: #fff;
            text-decoration: underline;
            text-decoration-color: rgba(255,255,255,.45);
            text-underline-offset: 4px;
            font-weight: 700;
            border-radius: 4px;
            padding: .25rem .375rem;
        }
        .v4-toplink:hover { text-decoration-color: var(--v4-high); }
        .v4-main {
            flex: 1;
            width: 100%;
            max-width: 72rem;
            margin: 0 auto;
            padding: 1.75rem 1.25rem 7rem;
            box-sizing: border-box;
        }

        /* Focus: navy ring with a highlighter halo, visible on paper and on the desk */
        .v4-body a:focus-visible,
        .v4-body button:focus-visible {
            outline: 3px solid var(--v4-ink);
            outline-offset: 2px;
            box-shadow: 0 0 0 7px var(--v4-high);
        }

        /* ---------- Index card ---------- */
        .v4-card {
            position: relative;
            background-color: var(--v4-paper);
            border-radius: 3px;
            box-shadow: 0 1px 1px rgba(20,30,40,.25), 0 10px 24px -8px rgba(15,25,35,.55);
            /* red margin line */
            background-image: linear-gradient(to right, transparent calc(var(--v4-gutter) - 2px), var(--v4-margin) calc(var(--v4-gutter) - 2px), var(--v4-margin) var(--v4-gutter), transparent var(--v4-gutter));
        }
        .v4-card__head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 1rem;
            padding: .875rem 1.25rem .5rem var(--v4-gutter);
            padding-left: calc(var(--v4-gutter) + .875rem);
            border-bottom: 2px solid var(--v4-margin);
            color: var(--v4-ink-soft);
            font-size: .9375rem;
        }
        .v4-card__ruled {
            padding: 0 1.25rem var(--v4-line) calc(var(--v4-gutter) + .875rem);
            background-image: repeating-linear-gradient(to bottom, transparent 0, transparent calc(var(--v4-line) - 1px), var(--v4-rule) calc(var(--v4-line) - 1px), var(--v4-rule) var(--v4-line));
            line-height: var(--v4-line);
        }
        .v4-time { font-variant-numeric: tabular-nums; font-weight: 700; color: var(--v4-ink); }
        .v4-question { margin: 0; padding-top: var(--v4-line); max-width: 64ch; font-family: 'Courier Prime', 'Courier New', monospace; font-weight: 400;
            font-size: 1.3125rem;
            line-height: var(--v4-line);
            color: var(--v4-ink);
            overflow-wrap: anywhere;
        }
        .v4-hint {
            margin: 0;
            font-family: 'Kalam', cursive;
            font-size: 1.0625rem;
            line-height: var(--v4-line);
            color: var(--v4-red-ink);
        }

        /* ---------- The stack ---------- */
        .v4-stack { position: relative; isolation: isolate; }
        .v4-stack__sheet {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: var(--v4-paper-back);
            border-radius: 3px;
            box-shadow: 0 1px 2px rgba(15,25,35,.35);
            transform: translate(calc(var(--i) * 3px), calc(var(--i) * 7px)) rotate(calc(var(--r) * 1deg));
        }
        .v4-stack__count {
            margin: 3rem 0 0;
            font-family: 'Kalam', cursive;
            font-size: 1.125rem;
            color: #fff;
            text-align: center;
        }

        /* ---------- Option tabs ---------- */
        .v4-options {
            list-style: none;
            margin: var(--v4-line) 0 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: .625rem;
            line-height: 1.4;
        }
        .v4-opt {
            width: 100%;
            display: flex;
            align-items: stretch;
            text-align: left;
            font: inherit;
            color: var(--v4-ink);
            background: #fff;
            border: 1.5px solid #C9D3DF;
            border-radius: 2px 8px 8px 2px;
            padding: 0;
            cursor: pointer;
            transition: transform .12s ease, border-color .12s ease, background-color .12s ease;
        }
        .v4-opt__tab {
            flex: none;
            width: 2.75rem;
            display: grid;
            place-items: center;
            background: #E6EEF7;
            border-right: 1.5px solid #C9D3DF;
            border-radius: 1px 0 0 1px;
        }
        .v4-mark {
            width: 1.125rem;
            height: 1.125rem;
            box-sizing: border-box;
            border: 2px solid var(--v4-ink);
            background: #fff;
            display: grid;
            place-items: center;
            font-size: .8rem;
            font-weight: 700;
            line-height: 1;
            color: transparent;
        }
        .v4-mark--radio { border-radius: 50%; }
        .v4-mark--check { border-radius: 3px; }
        .v4-opt__text { padding: .75rem 1rem; overflow-wrap: anywhere; }
        .v4-opt:hover:not(.is-disabled) { border-color: var(--v4-ink); transform: translateX(3px); }
        .v4-opt.is-selected {
            border-color: var(--v4-ink);
            background: #FFF8CF;
            font-weight: 400;
        }
        .v4-opt.is-selected .v4-opt__tab { background: var(--v4-high); border-right-color: var(--v4-ink); }
        .v4-opt.is-selected .v4-mark { background: var(--v4-ink); color: #fff; }
        .v4-opt.is-selected .v4-mark--radio { box-shadow: inset 0 0 0 3px #fff; }
        .v4-opt.is-disabled {
            cursor: not-allowed;
            color: #6B7385;
            border-style: dashed;
            background: repeating-linear-gradient(135deg, #fff 0 6px, #F1F3F6 6px 12px);
        }
        .v4-opt.is-disabled .v4-opt__tab { background: #EEF0F3; }
        .v4-opt.is-disabled .v4-mark { border-color: #9AA3B2; border-style: dashed; }

        /* ---------- Desk controls ---------- */
        .v4-controls {
            display: flex;
            justify-content: space-between;
            gap: .75rem;
            margin-top: 1.25rem;
        }
        .v4-btn {
            font: inherit;
            font-weight: 700;
            border-radius: 6px;
            padding: .75rem 1.25rem;
            min-height: 2.875rem;
            cursor: pointer;
            border: 2px solid transparent;
            transition: background-color .12s ease, transform .12s ease;
        }
        .v4-btn--back { background: transparent; color: #fff; border-color: rgba(255,255,255,.6); }
        .v4-btn--back:hover:not(:disabled) { background: rgba(255,255,255,.1); }
        .v4-btn--next { background: var(--v4-paper); color: var(--v4-ink); }
        .v4-btn--next:hover { background: #fff; transform: translateY(-1px); }
        .v4-btn--submit { background: var(--v4-high); color: var(--v4-ink); border-color: var(--v4-ink); }
        .v4-btn--submit:hover { background: #FFF09A; transform: translateY(-1px); }
        .v4-btn:disabled {
            cursor: not-allowed;
            color: rgba(255,255,255,.55);
            border-style: dashed;
            border-color: rgba(255,255,255,.3);
        }

        /* ---------- Results ---------- */
        .v4-results {
            display: flex;
            flex-direction: column;
            counter-reset: v4-got v4-review;
        }
        .v4-results__score { order: 0; }
        .v4-results__legend { order: 1; }
        .v4-results__deck { order: 2; }
        .v4-title {
            margin: 0;
            padding-top: var(--v4-line);
            font-family: 'Courier Prime', 'Courier New', monospace;
            font-weight: 700;
            font-size: 1.5rem;
            line-height: var(--v4-line);
            overflow-wrap: anywhere;
        }
        .v4-facts {
            margin: var(--v4-line) 0 0;
            display: grid;
            grid-template-columns: auto 1fr;
            column-gap: 1rem;
        }
        .v4-facts dt { color: var(--v4-ink-soft); }
        .v4-facts dd { margin: 0; font-weight: 700; font-variant-numeric: tabular-nums; }
        .v4-grade {
            display: inline-block;
            font-family: 'Kalam', cursive;
            font-weight: 700;
            font-size: 1.375rem;
            color: var(--v4-red-ink);
            padding: 0 .625rem;
            border: 2px solid var(--v4-red-ink);
            border-radius: 50% 46% 52% 44% / 60% 50% 56% 48%;
            line-height: 1.6;
            transform: rotate(-2deg);
        }
        .v4-results__legend {
            display: flex;
            justify-content: space-between;
            margin: 2.25rem 0 .75rem;
            font-family: 'Kalam', cursive;
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
        }
        .v4-pile--got::after { content: " (" counter(v4-got) ")"; }
        .v4-pile--review::after { content: " (" counter(v4-review) ")"; }
        .v4-results__deck {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .v4-rcard {
            width: 86%;
            counter-increment: v4-got;
            transform: rotate(-.6deg);
            animation: v4-deal-left .5s cubic-bezier(.2,.7,.3,1) both;
        }
        .v4-rcard:has(.v4-ropt--missed, .v4-ropt--wrong) {
            counter-increment: v4-review;
            margin-left: auto;
            transform: rotate(.6deg);
            animation-name: v4-deal-right;
        }
        @keyframes v4-deal-left { from { transform: translateX(8%) rotate(0); opacity: 0; } }
        @keyframes v4-deal-right { from { transform: translateX(-8%) rotate(0); opacity: 0; } }
        .v4-stamp {
            font-family: 'Kalam', cursive;
            font-weight: 700;
            font-size: 1.0625rem;
            white-space: nowrap;
        }
        .v4-stamp--got { color: var(--v4-green); }
        .v4-stamp--review { color: var(--v4-red-ink); display: none; }
        .v4-rcard:has(.v4-ropt--missed, .v4-ropt--wrong) .v4-stamp--got { display: none; }
        .v4-rcard:has(.v4-ropt--missed, .v4-ropt--wrong) .v4-stamp--review { display: inline; }
        .v4-pts { font-family: 'Kalam', cursive; color: var(--v4-ink-soft); }

        .v4-ropt {
            display: flex;
            align-items: stretch;
            background: #fff;
            border: 1.5px solid #C9D3DF;
            border-radius: 2px 8px 8px 2px;
            color: var(--v4-ink-soft);
        }
        .v4-ropt .v4-opt__tab { background: #EEF2F7; font-weight: 700; font-size: 1.125rem; }
        .v4-ropt__body {
            flex: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            column-gap: 1rem;
            padding: .625rem 1rem;
            overflow-wrap: anywhere;
        }
        .v4-ropt__note { font-family: 'Kalam', cursive; font-size: .9375rem; white-space: nowrap; }
        .v4-ropt__label { font-family: 'Kalam', cursive; font-weight: 700; margin-left: auto; white-space: nowrap; }
        .v4-ropt--hit { border-color: var(--v4-green); color: var(--v4-ink); font-weight: 400; background: #EEF7F1; }
        .v4-ropt--hit .v4-opt__tab { background: var(--v4-green); color: #fff; border-right-color: var(--v4-green); }
        .v4-ropt--hit .v4-ropt__note, .v4-ropt--hit .v4-ropt__label { color: var(--v4-green); font-weight: 700; }
        .v4-ropt--missed { border: 2px dashed var(--v4-green); color: var(--v4-ink); }
        .v4-ropt--missed .v4-opt__tab { color: var(--v4-green); background: #fff; border-right: 2px dashed var(--v4-green); }
        .v4-ropt--missed .v4-ropt__note, .v4-ropt--missed .v4-ropt__label { color: var(--v4-green); }
        .v4-ropt--wrong { border-color: var(--v4-red-ink); color: var(--v4-ink); background: #FDF0EF; }
        .v4-ropt--wrong .v4-opt__tab { background: var(--v4-red-ink); color: #fff; border-right-color: var(--v4-red-ink); }
        .v4-ropt--wrong .v4-ropt__text { text-decoration: underline wavy var(--v4-red-ink); text-underline-offset: 4px; }
        .v4-ropt--wrong .v4-ropt__note, .v4-ropt--wrong .v4-ropt__label { color: var(--v4-red-ink); font-weight: 700; }

        @media (max-width: 600px) {
            :root { --v4-gutter: 2.25rem; }
            .v4-card__head, .v4-card__ruled { padding-left: calc(var(--v4-gutter) + .625rem); padding-right: .875rem; }
            .v4-question { font-size: 1.125rem; }
            .v4-opt__tab { width: 2.25rem; }
            .v4-rcard, .v4-rcard:has(.v4-ropt--missed, .v4-ropt--wrong) { width: 100%; margin-left: 0; }
            .v4-results__legend { font-size: 1.0625rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .v4-body *, .v4-body *::before, .v4-body *::after {
                animation: none !important;
                transition: none !important;
            }
            .v4-opt:hover:not(.is-disabled), .v4-btn:hover { transform: none; }
        }
    
        /* Long questions (over 120 characters) drop to a reading size: easier on the eyes than display type. */
        .v4-question.v4-question--long { font-size: 1.0625rem; max-width: 70ch; }
    </style>
</head>
<body class="v4-body">
<header class="v4-top">
    <span class="v4-brand">Quiz App</span>
    <a href="/quizzes" class="v4-toplink">All quizzes</a>
</header>
<main class="v4-main">
    @yield('content')
</main>
@include('variants._switcher')
@livewireScripts
</body>
</html>
