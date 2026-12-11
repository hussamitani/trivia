@extends('layouts.site')
@section('content')
    <h1 class="v10-page-title">Pick a quiz</h1>

    @if($quizzes->isEmpty())
        <div class="v10-empty">
            <p>There are no quizzes yet. Quizzes appear here once they're created in the admin area.</p>
        </div>
    @else
        <div class="v10-quizgrid">
            @foreach($quizzes as $quiz)
                @php($last = $lastAttempts->get($quiz->id))
                @php($inProgress = in_array($quiz->id, $inProgressQuizIds))
                <a href="{{ route('quiz.attempt', $quiz) }}" class="v10-quizcard">
                    <h2>{{ $quiz->title }}</h2>
                    @if($inProgress || $last)
                        <span class="v10-quizcard-meta">
                            @if($last)
                                <span class="v10-quizcard-score" title="Score of your last attempt">
                                    <x-heroicon-o-trophy aria-hidden="true" />
                                    <strong>{{ $last->final_score === null ? '–' : round($last->final_score, 2).' / '.$last->quiz->maxScore() }}</strong>
                                    <span class="v10-sr"> points last time</span>
                                </span>
                            @endif
                            @if($inProgress)
                                <span class="v10-quizcard-badge" title="Saved progress, pick up where you left off">
                                    <x-heroicon-o-play aria-hidden="true" />In progress
                                </span>
                            @endif
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
@endsection
