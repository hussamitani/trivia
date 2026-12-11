<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;

class QuizController extends Controller
{
    public function index(): View|Application|Factory
    {
        $user = auth()->user();

        // The user's most recent finished attempt per quiz, keyed by quiz id.
        $lastAttempts = $user
            ? $user->attempts()
                ->with('quiz.questions.options')
                ->whereNotNull('ended_at')
                ->latest('started_at')
                ->orderByDesc('id')
                ->get()
                ->unique('quiz_id')
                ->keyBy('quiz_id')
            : collect();

        return view('pages.quizzes', [
            'quizzes' => Quiz::query()->get(),
            'lastAttempts' => $lastAttempts,
            'inProgressQuizIds' => $user?->attemptDrafts()->pluck('quiz_id')->all() ?? [],
        ]);
    }
}
