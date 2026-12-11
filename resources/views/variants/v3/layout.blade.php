<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=barlow:400,500,600|barlow-condensed:500,600,700|caveat:600,700&display=swap">
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        /* Optical answer sheet. Palette:
           stock #DCEFE3 (mint form paper)   ink #1D6550 (printed form ink)
           graphite #383B40 (pencil)         mark #000000 (timing marks)
           pen #B3261E (grader's red pen)    desk #5B6A63 (surface behind sheet) */
        :root {
            --v3-stock: #DCEFE3;
            --v3-stock-deep: #C9E5D3;
            --v3-ink: #1D6550;
            --v3-graphite: #383B40;
            --v3-mark: #000000;
            --v3-pen: #B3261E;
            --v3-desk: #5B6A63;
            --v3-focus: #1340A8;
        }
        .v3-body {
            margin: 0;
            min-height: 100vh;
            background: var(--v3-desk);
            color: var(--v3-graphite);
            font-family: 'Barlow', system-ui, sans-serif;
            font-size: 1.0625rem;
            line-height: 1.5;
            padding: 24px 12px 96px;
        }
        .v3-sheet {
            position: relative;
            max-width: 72rem;
            margin: 0 auto;
            background: var(--v3-stock);
            box-shadow: 0 1px 0 rgba(0,0,0,.25), 0 18px 40px -20px rgba(0,0,0,.6);
            padding: 0 28px 32px 64px;
        }
        /* Timing marks: the machine-readable track down the left edge */
        .v3-sheet::before {
            content: "";
            position: absolute;
            top: 20px; bottom: 20px; left: 16px;
            width: 22px;
            background: repeating-linear-gradient(to bottom, var(--v3-mark) 0 7px, transparent 7px 26px);
        }
        .v3-sheet::after {
            content: "";
            position: absolute;
            top: 0; bottom: 0; left: 50px;
            border-left: 1px solid var(--v3-ink);
            opacity: .5;
        }
        .v3-masthead {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 0 12px;
            border-bottom: 2px solid var(--v3-ink);
            color: var(--v3-ink);
        }
        .v3-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: .01em;
            margin: 0;
        }
        .v3-form-no {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 500;
            font-size: .9375rem;
            margin-left: .5rem;
        }
        .v3-link {
            color: var(--v3-ink);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: 1.0625rem;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .v3-link:hover { color: var(--v3-graphite); }
        .v3-sheet a:focus-visible,
        .v3-sheet button:focus-visible {
            outline: 3px solid var(--v3-focus);
            outline-offset: 3px;
        }

        /* Printed form fields */
        .v3-fieldrow {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 24px;
            padding: 14px 0;
            border-bottom: 1px solid var(--v3-ink);
        }
        .v3-field {
            display: flex;
            flex-direction: column;
            min-width: 120px;
            flex: 1 1 140px;
        }
        .v3-field-label {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 500;
            font-size: .875rem;
            color: var(--v3-ink);
        }
        .v3-field-box {
            border: 1px solid var(--v3-ink);
            background: #EEF8F1;
            padding: 4px 10px;
            min-height: 2.25rem;
            font-variant-numeric: tabular-nums;
            color: var(--v3-graphite);
            font-weight: 500;
        }
        .v3-question { font-family: 'Barlow', sans-serif; font-weight: 400;
            font-size: clamp(1.25rem, 3.4vw, 1.625rem);
            line-height: 1.35;
            max-width: 60ch;
            margin: 22px 0 6px;
            color: var(--v3-graphite);
        }
        .v3-hint {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            color: var(--v3-ink);
            margin: 0 0 14px;
        }

        /* Answer rows with printed bubbles */
        .v3-options { display: flex; flex-direction: column; margin-top: 12px; border-top: 1px dashed var(--v3-ink); }
        .v3-option {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 100%;
            text-align: left;
            padding: 12px 8px;
            background: transparent;
            border: 0;
            border-bottom: 1px dashed var(--v3-ink);
            color: var(--v3-graphite);
            font: inherit;
            cursor: pointer;
        }
        .v3-option:hover:not(.is-disabled) { background: var(--v3-stock-deep); }
        .v3-bubble {
            flex: none;
            position: relative;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 2px solid var(--v3-ink);
            border-radius: 50%;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: .9375rem;
            color: var(--v3-ink);
            background: #EEF8F1;
        }
        .v3-bubble.v3-square { border-radius: 3px; }
        .v3-bubble::after {
            content: "";
            position: absolute;
            inset: 3px;
            border-radius: inherit;
            background:
                radial-gradient(circle at 30% 30%, rgba(255,255,255,.18), transparent 55%),
                repeating-linear-gradient(115deg, #2E3135 0 2px, #45484E 2px 3px);
            transform: scale(0);
            opacity: 0;
        }
        .v3-option.is-selected .v3-bubble { color: transparent; }
        .v3-option.is-selected .v3-bubble::after {
            transform: scale(1);
            opacity: 1;
            animation: v3-fill .18s ease-out;
        }
        .v3-option.is-selected .v3-option-text { font-weight: 400; }
        @keyframes v3-fill { from { transform: scale(.4); opacity: .3; } to { transform: scale(1); opacity: 1; } }
        .v3-option.is-disabled { cursor: not-allowed; color: #5E6E66; }
        .v3-option.is-disabled .v3-bubble { border-style: dashed; background: transparent; color: #5E6E66; border-color: #6E8077; }
        .v3-option.is-disabled .v3-option-text { text-decoration: line-through; text-decoration-color: rgba(56,59,64,.45); }
        .v3-option-text { flex: 1; min-width: 0; overflow-wrap: anywhere; }

        /* Navigation */
        .v3-nav {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 28px;
        }
        .v3-btn {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: 1.125rem;
            padding: 10px 20px;
            min-height: 44px;
            border: 2px solid var(--v3-ink);
            background: transparent;
            color: var(--v3-ink);
            cursor: pointer;
        }
        .v3-btn:hover:not(:disabled) { background: var(--v3-stock-deep); }
        .v3-btn-primary { background: var(--v3-ink); color: #FFFFFF; }
        .v3-btn-primary:hover:not(:disabled) { background: #154C3C; }
        .v3-btn:disabled {
            cursor: not-allowed;
            border-style: dashed;
            border-color: #7D8F86;
            color: #5E6E66;
            background: transparent;
        }

        /* Graded sheet */
        .v3-grade {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 28px;
            padding: 18px 0;
            border-bottom: 2px solid var(--v3-ink);
        }
        .v3-score {
            font-family: 'Caveat', cursive;
            font-weight: 700;
            color: var(--v3-pen);
            font-size: 2.5rem;
            line-height: 1;
            padding: 10px 22px 12px;
            border: 3px solid var(--v3-pen);
            border-radius: 48% 52% 45% 55% / 55% 45% 55% 45%;
            transform: rotate(-3deg);
            white-space: nowrap;
        }
        .v3-pen-note {
            font-family: 'Caveat', cursive;
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--v3-pen);
            line-height: 1.1;
        }
        .v3-item { padding: 22px 0 8px; border-bottom: 1px solid var(--v3-ink); }
        .v3-item-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            color: var(--v3-ink);
        }
        .v3-item .v3-question { font-size: clamp(1.125rem, 2.8vw, 1.375rem); margin-top: 8px; }
        .v3-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 10px 8px;
            border-bottom: 1px dashed var(--v3-ink);
        }
        .v3-row:last-child { border-bottom: 0; }
        .v3-row .v3-bubble { color: var(--v3-ink); }
        .v3-row.is-filled .v3-bubble { color: transparent; }
        .v3-row.is-filled .v3-bubble::after { transform: scale(1); opacity: 1; }
        /* Missed correct answer: grader circles the empty bubble in red */
        .v3-row.is-missed .v3-bubble { box-shadow: 0 0 0 4px var(--v3-stock), 0 0 0 7px var(--v3-pen); }
        /* Wrong mark: red slash through the filled bubble */
        .v3-slash {
            position: absolute;
            inset: -6px;
            z-index: 1;
            background: linear-gradient(135deg, transparent 45%, var(--v3-pen) 45% 55%, transparent 55%);
        }
        .v3-tick {
            position: absolute;
            right: -14px;
            top: -12px;
            z-index: 1;
            font-family: 'Caveat', cursive;
            font-weight: 700;
            font-size: 1.75rem;
            line-height: 1;
            color: var(--v3-pen);
        }
        .v3-row-text { flex: 1; min-width: 0; overflow-wrap: anywhere; }
        .v3-row-pts { display: block; font-size: .875rem; color: var(--v3-ink); font-weight: 500; }
        .v3-row.is-wrong .v3-row-pts, .v3-row.is-missed .v3-row-pts { color: var(--v3-pen); }
        .v3-verdict {
            flex: none;
            font-family: 'Caveat', cursive;
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--v3-pen);
            text-align: right;
        }

        @media (max-width: 520px) {
            .v3-body { padding: 0 0 88px; }
            .v3-sheet { padding: 0 14px 24px 40px; }
            .v3-sheet::before { left: 8px; width: 14px; }
            .v3-sheet::after { left: 30px; }
            .v3-option, .v3-row { gap: 12px; padding-left: 4px; padding-right: 4px; }
            .v3-row { flex-wrap: wrap; }
            .v3-verdict { width: 100%; text-align: left; padding-left: 46px; }
            .v3-nav .v3-btn { flex: 1; }
        }
        @media (prefers-reduced-motion: reduce) {
            .v3-option.is-selected .v3-bubble::after { animation: none; }
        }
    
        /* Desktop: answers in two columns to use the wider page. */
        @media (min-width: 64rem) {
            .v3-options { display: grid; grid-template-columns: 1fr 1fr; align-items: stretch; }
        }
    
        /* Long questions (over 120 characters) drop to a reading size: easier on the eyes than display type. */
        .v3-question.v3-question--long { font-size: clamp(1.0625rem, 1rem + .3vw, 1.2rem); line-height: 1.55; max-width: 65ch; }
    </style>
</head>
<body class="v3-body">
<div class="v3-sheet">
    <header class="v3-masthead">
        <p class="v3-title">Quiz App <span class="v3-form-no">Answer sheet</span></p>
        <nav><a href="/quizzes" class="v3-link">All quizzes</a></nav>
    </header>
    <main>
        @yield('content')
    </main>
</div>
@include('variants._switcher')
@livewireScripts
</body>
</html>
