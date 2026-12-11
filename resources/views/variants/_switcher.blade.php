{{-- Design picker: a slim vertical tab on the right edge. Shared by every layout. --}}
@php
    $current = $quizVariant ?? 0;
    $designs = collect(range(0, \App\Http\Middleware\SetQuizVariant::MAX))
        ->filter(fn ($i) => $i === 0 || view()->exists("variants.v{$i}.layout"));
@endphp
<nav class="design-picker" aria-label="Design">
    <span class="design-picker__label" aria-hidden="true">Design</span>
    @foreach($designs as $i)
        <a href="{{ request()->fullUrlWithQuery(['variant' => $i]) }}"
           class="design-picker__item"
           title="{{ $i === 0 ? 'Original design' : 'Design '.$i }}{{ $i === \App\Http\Middleware\SetQuizVariant::DEFAULT ? ' (default)' : '' }}"
           @if($current === $i) aria-current="true" @endif>
            <span class="design-picker__sr">Design </span>{{ $i === 0 ? 'O' : $i }}
        </a>
    @endforeach
</nav>
<style>
    .design-picker {
        position: fixed; right: 0; top: 50%; transform: translateY(-50%); z-index: 9999;
        display: flex; flex-direction: column; align-items: center; gap: 2px;
        padding: 8px 4px; background: #fff; border: 1px solid #c9ccd8; border-right: 0;
        border-radius: 10px 0 0 10px; box-shadow: -2px 2px 10px rgba(0, 0, 0, .12);
        font: 12px/1 system-ui, sans-serif; opacity: .45; transition: opacity .15s;
    }
    .design-picker:hover, .design-picker:focus-within { opacity: 1; }
    .design-picker__label { writing-mode: vertical-rl; transform: rotate(180deg); color: #555; padding-bottom: 6px; }
    .design-picker__item {
        display: grid; place-items: center; width: 24px; height: 24px; border-radius: 6px;
        color: #222; text-decoration: none;
    }
    .design-picker__item:hover { background: #eceef5; }
    .design-picker__item[aria-current="true"] { background: #222; color: #fff; }
    .design-picker__item:focus-visible { outline: 2px solid #222; outline-offset: 1px; }
    .design-picker__sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
    @media (prefers-reduced-motion: reduce) { .design-picker { transition: none; } }
</style>
