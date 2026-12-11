<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        $attempts = $user->attempts()
            ->with('quiz.questions.options')
            ->latest('started_at')
            ->orderByDesc('id') // tie-break, so "latest" is stable when start times match
            ->get();

        // max_score / score_percent are Attempt accessors, fed by the eager-loaded quiz.questions.options.
        $scored = $attempts->filter(fn ($attempt) => $attempt->score_percent !== null);

        // Unsubmitted attempts live in attempt_drafts, never in attempts, so they don't affect the stats.
        $drafts = $user->attemptDrafts()
            ->with(['quiz' => fn ($q) => $q->withCount('questions')])
            ->latest('updated_at')
            ->get();

        return view('pages.profile', [
            'user' => $user,
            'drafts' => $drafts,
            'attempts' => $attempts,
            // One group per quiz, newest attempt first in each; groups ordered by their newest attempt.
            'attemptGroups' => $attempts->groupBy('quiz_id')->values(),
            'stats' => [
                'attempts' => $attempts->count(),
                'quizzes' => $attempts->pluck('quiz_id')->unique()->count(),
                'average' => $scored->isEmpty() ? null : (int) round($scored->avg('score_percent')),
            ],
        ]);
    }
}
