<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use App\Support\OptionOrder;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function new(Quiz $quiz, Request $request): View|Application|Factory
    {
        $quiz
            ->load('questions.options')
            ->load(['attempts' => function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }])
            ->with('questions.options')
            ->first();

        return view('pages.new-attempt', compact('quiz'));
    }

    public function view(Attempt $attempt, Request $request)
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $attempt->load('quiz.questions.options')->load('choices.question');

        // Show the options in the same order the user saw them while answering.
        foreach ($attempt->quiz->questions as $question) {
            $question->setRelation('options', OptionOrder::for($question->options, $attempt->user_id, $attempt->quiz_id, $question->getKey()));
        }

        return view('pages.view-attempt', compact('attempt'));
    }
}
