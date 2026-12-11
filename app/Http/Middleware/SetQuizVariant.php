<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Design switch for the quiz taker UI.
 *
 * Without a choice, everyone gets the DEFAULT design. ?variant=1..MAX picks another
 * design for this session (stored so it survives Livewire update requests and the
 * redirect after submitting); ?variant=0 picks the original design.
 */
class SetQuizVariant
{
    public const MAX = 10;

    public const DEFAULT = 10;

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('variant')) {
            $variant = (int) $request->query('variant');

            if ($variant >= 0 && $variant <= self::MAX) {
                $request->session()->put('quiz_variant', $variant);
            } else {
                $request->session()->forget('quiz_variant');
            }
        }

        $variant = (int) $request->session()->get('quiz_variant', self::DEFAULT);

        // A stored design that no longer exists falls back to the default.
        if ($variant > 0 && ! View::exists("variants.v{$variant}.layout")) {
            $variant = self::DEFAULT;
        }

        // null means the original design.
        View::share('quizVariant', $variant > 0 ? $variant : null);

        return $next($request);
    }
}
