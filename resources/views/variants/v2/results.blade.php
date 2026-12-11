<div class="v2-results">
    <section class="v2-board">
        <div class="v2-scorecard">
            <div>
                <h1>{{ $attempt->quiz->title }}</h1>
                <dl>
                    <dt>Team</dt>
                    <dd>{{ $attempt->user->name }}</dd>
                    <dt>Scoring</dt>
                    <dd>{{ $attempt->quiz->scoring_strategy->hint() }}</dd>
                    <dt>Time</dt>
                    <dd>{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</dd>
                </dl>
            </div>
            <p class="v2-total">
                <small>Score</small>
                {{ round($attempt->final_score, 2) }} / {{ $attempt->max_score }}
            </p>
        </div>
    </section>

    <div class="v2-sheet">
        @foreach($attempt->quiz->questions as $index => $question)
            @php
                $userChoices = $attempt->choices->where('question_id', $question->id);
                $isMultiple = $question->type->value === 'multiple';
            @endphp
            <article class="v2-round">
                <div class="v2-round-head">
                    <span>Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}</span>
                    <span>{{$question->maxPoints()}} points</span>
                </div>
                <h2 class="v2-round-q">{{ $question->text }}</h2>
                <ul class="v2-options">
                    @foreach($question->options as $option)
                        @php
                            $choice = $attempt->choices->where('question_id', $question->id)->first();
                            $isSelected = in_array($option->id, $choice->selected_options ?? []);
                            $isCorrect = $option->is_correct;
                            $state = ($isSelected && $isCorrect) ? 'is-right' : ($isCorrect ? 'is-missed' : ($isSelected ? 'is-wrong' : 'is-neutral'));
                        @endphp
                        <li class="v2-mark-row {{ $state }} {{ $isSelected ? 'is-picked' : '' }}">
                            @if($isSelected && $isCorrect)
                                <span class="v2-pen" aria-hidden="true">
                                    <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17 C8 19, 10 22, 12 26 C16 17, 21 10, 28 4"/></svg>
                                </span>
                            @elseif($isCorrect)
                                <span class="v2-pen" aria-hidden="true">
                                    <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M26 16 L8 16 M15 9 L7 16 L15 23"/></svg>
                                </span>
                            @elseif($isSelected)
                                <span class="v2-pen" aria-hidden="true">
                                    <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"><path d="M7 6 C13 13, 19 19, 26 27 M26 5 C19 12, 13 19, 6 27"/></svg>
                                </span>
                            @endif
                            <span class="v2-box" aria-hidden="true"></span>
                            <span class="v2-mark-text">
                                <span>{{ $option->text }}</span>
                                <span class="v2-pts">
                                    @if($isSelected && $isCorrect)
                                        (+1 point)
                                    @elseif($isCorrect)
                                        (1 point missed)
                                    @elseif($isSelected && $attempt->quiz->scoring_strategy->penalizesWrongPicks())
                                        (-1 point)
                                    @endif
                                </span>
                            </span>
                            @if($isSelected && $isCorrect)
                                <span class="v2-verdict">Correct choice</span>
                            @elseif($isCorrect)
                                <span class="v2-verdict">Actual answer</span>
                            @elseif($isSelected)
                                <span class="v2-verdict">Your choice, wrong</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </article>
        @endforeach

        <div class="v2-actions">
            <a href="/quizzes" class="v2-btn v2-btn--ghost v2-link-btn">Back to all quizzes</a>
        </div>
    </div>
</div>
