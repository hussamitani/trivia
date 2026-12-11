@extends('layouts.site')
@section('content')
    <section class="v10-board" aria-labelledby="profile-name">
        <h1 id="profile-name" class="v10-page-title">{{ $user->name }}</h1>
        <dl class="v10-stats">
            <div class="v10-stat">
                <dt>Attempts</dt>
                <dd>{{ $stats['attempts'] }}</dd>
            </div>
            <div class="v10-stat">
                <dt>Quizzes played</dt>
                <dd>{{ $stats['quizzes'] }}</dd>
            </div>
            <div class="v10-stat">
                <dt>Average score</dt>
                <dd>{{ $stats['average'] === null ? '–' : $stats['average'].'%' }}</dd>
            </div>
        </dl>
    </section>

    @if($drafts->isNotEmpty())
        <h2 class="v10-section-title">In progress</h2>
        <ul class="v10-attempts">
            @foreach($drafts as $draft)
                <li class="v10-attempt">
                    <div>
                        <p class="v10-attempt-title">{{ $draft->quiz->title }}</p>
                        <p class="v10-attempt-meta">
                            Started <time datetime="{{ $draft->started_at->toIso8601String() }}" title="{{ $draft->started_at->format('j M Y, H:i') }}">{{ $draft->started_at->diffForHumans() }}</time>,
                            last saved {{ $draft->updated_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="v10-attempt-score">
                        <strong>{{ $draft->answeredCount() }} / {{ $draft->quiz->questions_count }}</strong>
                        <span>answered</span>
                    </div>
                    <a href="{{ route('quiz.attempt', $draft->quiz_id) }}" class="v10-pillbtn">
                        Continue<span class="v10-sr"> {{ $draft->quiz->title }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="v10-section-title">Your attempts</h2>

    @if($attempts->isEmpty())
        <div class="v10-empty">
            <p>You haven't finished a quiz yet. Your results show up here after you submit one.</p>
            <a href="/quizzes" class="v10-pillbtn">Browse quizzes</a>
        </div>
    @else
        <ul class="v10-attempts">
            @foreach($attemptGroups as $group)
                @php($latest = $group->first())
                <li>
                        <details class="v10-attemptgroup">
                            <summary class="v10-attemptgroup-head">
                                <span class="v10-attempt-title">
                                    {{ $latest->quiz->title }}
                                    @if($group->count() > 1)
                                        <span class="v10-attemptgroup-count" title="{{ $group->count() }} attempts">
                                            <x-heroicon-o-arrow-path aria-hidden="true" />{{ $group->count() }}<span class="v10-sr"> attempts</span>
                                        </span>
                                    @endif
                                </span>
                                <span class="v10-attemptgroup-score" title="Score of your last attempt">
                                    <x-heroicon-o-trophy aria-hidden="true" />
                                    @if($latest->final_score === null)
                                        <span>–</span>
                                    @else
                                        <strong>{{ round($latest->final_score, 2) }} / {{ $latest->max_score }}</strong>
                                    @endif
                                    <span class="v10-sr"> points last time</span>
                                </span>
                                <span class="v10-attemptgroup-toggle" aria-hidden="true">
                                    <x-heroicon-o-chevron-down />
                                </span>
                                <span class="v10-sr">Show attempts</span>
                            </summary>
                            <ol class="v10-attemptgroup-list" aria-label="All attempts at {{ $latest->quiz->title }}, newest first">
                                @foreach($group as $attempt)
                                    <li class="v10-attempt v10-attempt--sub">
                                        <p class="v10-attempt-meta">@include('pages.partials.attempt-when', ['attempt' => $attempt])</p>
                                        @include('pages.partials.attempt-score', ['attempt' => $attempt])
                                        <a href="{{ route('attempt.view', $attempt) }}" class="v10-pillbtn v10-pillbtn--quiet">
                                            View results<span class="v10-sr"> for {{ $attempt->quiz->title }}, {{ $attempt->started_at->format('j M Y, H:i') }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        </details>
                </li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="v10-logout">
        @csrf
        <button type="submit" class="v10-pillbtn v10-pillbtn--danger">
            <x-heroicon-o-arrow-right-start-on-rectangle aria-hidden="true" />
            Log out
        </button>
    </form>
@endsection
