<div>
    <h1 class="v1-title">{{ $attempt->quiz->title }}</h1>
    <p class="v1-contestant">Played by <strong>{{ $attempt->user->name }}</strong></p>

    <div class="v1-board">
        <div class="v1-clock v1-clock-small">
            <div class="v1-clock-housing">
                <span class="v1-clock-digits">{{ round($attempt->final_score, 2) }} / {{ round($attempt->quiz->questions->pluck('options')->flatten()->sum('points')) }}</span>
            </div>
            <div class="v1-clock-caption">Score</div>
        </div>
        <div class="v1-clock v1-clock-small">
            <div class="v1-clock-housing">
                <span class="v1-clock-digits">{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</span>
            </div>
            <div class="v1-clock-caption">Time</div>
        </div>
    </div>

    <ul class="v1-legend" aria-label="Key">
        <li><span class="v1-sym v1-sym-hit" aria-hidden="true">✓</span> Your answer, correct</li>
        <li><span class="v1-sym v1-sym-miss" aria-hidden="true">✓</span> Correct answer you missed</li>
        <li><span class="v1-sym v1-sym-wrong" aria-hidden="true">✕</span> Your answer, wrong</li>
    </ul>

    @foreach($attempt->quiz->questions as $index => $question)
        @php
            $userChoices = $attempt->choices->where('question_id', $question->id);
            $isMultiple = $question->type->value === 'multiple';
        @endphp
        <section class="v1-round">
            <div class="v1-round-head">
                <strong>Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}</strong>
                <span>{{$question->options->sum('points')}} points</span>
            </div>
            <h2 class="v1-round-q">{{ $question->text }}</h2>
            <div class="v1-results-list">
                @foreach($question->options as $option)
                    @php
                        $choice = $attempt->choices->where('question_id', $question->id)->first();
                        $isSelected = in_array($option->id, $choice->selected_options ?? []);
                        $isCorrect = $option->is_correct;
                    @endphp
                    <div class="v1-result @if($isSelected && $isCorrect) v1-result-hit @elseif($isCorrect) v1-result-miss @elseif($isSelected) v1-result-wrong @endif">
                        <span class="v1-result-text">{{ $option->text }}</span>
                        @if($isSelected && $isCorrect)
                            <span class="v1-result-pts">(+{{$option->points}} point)</span>
                            <span class="v1-result-tag"><span class="v1-sym" aria-hidden="true">✓</span>Your answer, correct</span>
                        @elseif($isCorrect)
                            <span class="v1-result-pts">({{$option->points}} point missed)</span>
                            <span class="v1-result-tag"><span class="v1-sym" aria-hidden="true">✓</span>Correct answer, missed</span>
                        @elseif($isSelected)
                            <span class="v1-result-pts">(-1 point)</span>
                            <span class="v1-result-tag"><span class="v1-sym" aria-hidden="true">✕</span>Your answer, wrong</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
