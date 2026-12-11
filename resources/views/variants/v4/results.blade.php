<div class="v4-results">
    <section class="v4-card v4-results__score" aria-labelledby="v4-r-title">
        <div class="v4-card__head">
            <span>Results</span>
            <span class="v4-grade" aria-label="Score">{{ round($attempt->final_score, 2) }} / {{ $attempt->max_score }}</span>
        </div>
        <div class="v4-card__ruled">
            <h1 id="v4-r-title" class="v4-title">{{ $attempt->quiz->title }}</h1>
            <dl class="v4-facts">
                <dt>User</dt>
                <dd>{{ $attempt->user->name }}</dd>
                <dt>Score</dt>
                <dd>{{ round($attempt->final_score, 2) }} / {{ $attempt->max_score }}</dd>
                <dt>Scoring</dt>
                <dd>{{ $attempt->quiz->scoring_strategy->hint() }}</dd>
                <dt>Time</dt>
                <dd>{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</dd>
            </dl>
        </div>
    </section>

    <ol class="v4-results__deck" aria-label="Your cards, in quiz order">
        @foreach($attempt->quiz->questions as $index => $question)
            @php
                $userChoices = $attempt->choices->where('question_id', $question->id);
                $isMultiple = $question->type->value === 'multiple';
            @endphp
            <li class="v4-card v4-rcard" style="animation-delay: {{ min($index, 12) * 45 }}ms">
                <div class="v4-card__head">
                    <span>
                        Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}
                        <span class="v4-pts">({{$question->maxPoints()}} points)</span>
                    </span>
                    <span class="v4-stamp v4-stamp--got">✓ Got it</span>
                    <span class="v4-stamp v4-stamp--review">↺ Review</span>
                </div>
                <div class="v4-card__ruled">
                    <h2 class="v4-question">{{ $question->text }}</h2>
                    <ul class="v4-options">
                        @foreach($question->options as $option)
                            @php
                                $choice = $attempt->choices->where('question_id', $question->id)->first();
                                $isSelected = in_array($option->id, $choice->selected_options ?? []);
                                $isCorrect = $option->is_correct;
                                if($isSelected && $isCorrect) {
                                    $v4State = 'hit';
                                } elseif($isCorrect) {
                                    $v4State = 'missed';
                                } elseif($isSelected) {
                                    $v4State = 'wrong';
                                } else {
                                    $v4State = 'neutral';
                                }
                            @endphp
                            <li class="v4-ropt v4-ropt--{{ $v4State }}">
                                <span class="v4-opt__tab" aria-hidden="true">
                                    @if($isSelected && $isCorrect)
                                        ✓
                                    @elseif($isCorrect)
                                        ✓
                                    @elseif($isSelected)
                                        ✗
                                    @endif
                                </span>
                                <span class="v4-ropt__body">
                                    <span>
                                        <span class="v4-ropt__text">{{ $option->text }}</span>
                                        <span class="v4-ropt__note">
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
                                        <span class="v4-ropt__label">Correct choice</span>
                                    @elseif($isCorrect)
                                        <span class="v4-ropt__label">Actual answer</span>
                                    @elseif($isSelected)
                                        <span class="v4-ropt__label">Your choice</span>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>
        @endforeach
    </ol>

    {{-- After the deck in source so the CSS counters have counted every card; shown above it via flex order --}}
    <div class="v4-results__legend" aria-hidden="true">
        <span class="v4-pile--got">← Got it</span>
        <span class="v4-pile--review">Review →</span>
    </div>
</div>
