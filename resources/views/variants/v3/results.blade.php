<div>
    <div class="v3-fieldrow">
        <div class="v3-field" style="flex-grow: 3">
            <span class="v3-field-label">Quiz</span>
            <span class="v3-field-box">{{ $attempt->quiz->title }}</span>
        </div>
        <div class="v3-field" style="flex-grow: 2">
            <span class="v3-field-label">Name</span>
            <span class="v3-field-box">{{ $attempt->user->name }}</span>
        </div>
        <div class="v3-field">
            <span class="v3-field-label">Time taken</span>
            <span class="v3-field-box">{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</span>
        </div>
    </div>

    <div class="v3-grade">
        <h1 class="v3-score"><span class="sr-only">Score: </span>{{ round($attempt->final_score, 2) }} / {{ $attempt->max_score }}</h1>
        <p class="v3-pen-note">Graded. Red marks show what changed your score.</p>
        <p class="v3-pen-note">{{ $attempt->quiz->scoring_strategy->hint() }}</p>
    </div>

    @foreach($attempt->quiz->questions as $index => $question)
        @php
            $userChoices = $attempt->choices->where('question_id', $question->id);
            $isMultiple = $question->type->value === 'multiple';
        @endphp
        <section class="v3-item">
            <div class="v3-item-head">
                <span>Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}</span>
                <span>{{$question->maxPoints()}} points</span>
            </div>
            <h2 class="v3-question">{{ $question->text }}</h2>
            <ul class="v3-list" role="list">
                @foreach($question->options as $option)
                    @php
                        $choice = $attempt->choices->where('question_id', $question->id)->first();
                        $isSelected = in_array($option->id, $choice->selected_options ?? []);
                        $isCorrect = $option->is_correct;
                        if($isSelected && $isCorrect) {
                            $rowState = 'is-filled is-right';
                        } elseif($isCorrect) {
                            $rowState = 'is-missed';
                        } elseif($isSelected) {
                            $rowState = 'is-filled is-wrong';
                        } else {
                            $rowState = '';
                        }
                    @endphp
                    <li class="v3-row {{ $rowState }}">
                        <span class="v3-bubble {{ $isMultiple ? 'v3-square' : '' }}" aria-hidden="true">
                            {{ chr(65 + $loop->index) }}
                            @if($isSelected && $isCorrect)
                                <span class="v3-tick">&#10003;</span>
                            @elseif($isSelected)
                                <span class="v3-slash"></span>
                            @endif
                        </span>
                        <span class="v3-row-text">
                            {{ $option->text }}
                            <span class="v3-row-pts">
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
                            <span class="v3-verdict">Correct choice</span>
                        @elseif($isCorrect)
                            <span class="v3-verdict">Actual answer, missed</span>
                        @elseif($isSelected)
                            <span class="v3-verdict">Your choice, wrong</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
