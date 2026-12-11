<div>
    <section class="v7-board" aria-labelledby="v7-board-title">
        <p id="v7-board-title" class="v7-pixel v7-board-title">High score</p>
        <h1 class="v7-board-quiz">{{ $attempt->quiz->title }}</h1>
        <table class="v7-board-table v7-pixel">
            <tr>
                <th scope="row">Player</th>
                <td>{{ $attempt->user->name }}</td>
            </tr>
            <tr class="v7-board-score">
                <th scope="row">Score</th>
                <td>{{ round($attempt->final_score, 2) }} / {{ $attempt->max_score }}</td>
            </tr>
            <tr>
                <th scope="row">Rules</th>
                <td>{{ $attempt->quiz->scoring_strategy->hint() }}</td>
            </tr>
            <tr>
                <th scope="row">Time</th>
                <td>{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</td>
            </tr>
        </table>
    </section>

    @foreach($attempt->quiz->questions as $index => $question)
        @php
            $userChoices = $attempt->choices->where('question_id', $question->id);
            $isMultiple = $question->type->value === 'multiple';
        @endphp
        <section class="v7-review">
            <div class="v7-pixel v7-review-head">
                <span>Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}</span>
                <span class="v7-pts">{{$question->maxPoints()}} points</span>
            </div>
            <h2 class="v7-review-q">{{ $question->text }}</h2>
            <ul class="v7-rlist">
                @foreach($question->options as $option)
                    @php
                        $choice = $attempt->choices->where('question_id', $question->id)->first();
                        $isSelected = in_array($option->id, $choice->selected_options ?? []);
                        $isCorrect = $option->is_correct;
                        if($isSelected && $isCorrect) {
                            $state = 'is-hit';
                        } elseif($isCorrect) {
                            $state = 'is-missed';
                        } elseif($isSelected) {
                            $state = 'is-wrong';
                        } else {
                            $state = 'is-neutral';
                        }
                    @endphp
                    <li class="v7-ropt v7-pixbox {{ $state }}">
                        <span class="v7-ropt-icon" aria-hidden="true">
                            @if($isSelected && $isCorrect)
                                &#10003;
                            @elseif($isCorrect)
                                &#9671;
                            @elseif($isSelected)
                                &#10005;
                            @else
                                &middot;
                            @endif
                        </span>
                        <span class="v7-ropt-body">{{ $option->text }}
                            <span class="v7-ropt-pts">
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
                            <span class="v7-ropt-tag">Correct choice</span>
                        @elseif($isCorrect)
                            <span class="v7-ropt-tag">Actual answer</span>
                        @elseif($isSelected)
                            <span class="v7-ropt-tag">Your choice</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
