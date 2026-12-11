<div>
    <section class="v10-board v10-tally" aria-label="Final score">
        <div>
            <h1>{{ $attempt->quiz->title }}</h1>
            <dl>
                <dt>Player</dt>
                <dd>{{ $attempt->user->name }}</dd>
                <dt>Time</dt>
                <dd>{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</dd>
            </dl>
        </div>
        <div class="v10-scorechip">
            <strong>{{ round($attempt->final_score, 2) }} / {{ round($attempt->quiz->questions->pluck('options')->flatten()->sum('points')) }}</strong>
            <span>points</span>
        </div>
    </section>

    @foreach($attempt->quiz->questions as $index => $question)
        @php
            $userChoices = $attempt->choices->where('question_id', $question->id);
            $isMultiple = $question->type->value === 'multiple';
        @endphp
        <article class="v10-rcard">
            <div class="v10-rhead">
                <span>Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}</span>
                <span class="v10-rpoints">{{$question->options->sum('points')}} points</span>
            </div>
            <h2 class="v10-rq">{{ $question->text }}</h2>
            <ul class="v10-rlist">
                @foreach($question->options as $option)
                    @php
                        $choice = $attempt->choices->where('question_id', $question->id)->first();
                        $isSelected = in_array($option->id, $choice->selected_options ?? []);
                        $isCorrect = $option->is_correct;
                        if($isSelected && $isCorrect) {
                            $state = 'hit';
                        } elseif($isCorrect) {
                            $state = 'miss';
                        } elseif($isSelected) {
                            $state = 'wrong';
                        } else {
                            $state = 'plain';
                        }
                    @endphp
                    <li class="v10-rtoken v10-rtoken--{{ $state }}">
                        <span class="v10-ricon" aria-hidden="true">
                            @if($isSelected && $isCorrect)
                                <svg viewBox="0 0 16 16"><path d="M3 8.5l3.2 3L13 4.5" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @elseif($isCorrect)
                                <svg viewBox="0 0 16 16"><path d="M3 8.5l3.2 3L13 4.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @elseif($isSelected)
                                <svg viewBox="0 0 16 16"><path d="M4 4l8 8M12 4l-8 8" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round"/></svg>
                            @endif
                        </span>
                        <span class="v10-rtext">
                            {{ $option->text }}
                            <span class="v10-pts">
                                @if($isSelected && $isCorrect)
                                    (+{{$option->points}} point)
                                @elseif($isCorrect)
                                    ({{$option->points}} point missed)
                                @elseif($isSelected)
                                    (-1 point)
                                @endif
                            </span>
                        </span>
                        @if($isSelected && $isCorrect)
                            <span class="v10-rbadge">Correct choice</span>
                        @elseif($isCorrect)
                            <span class="v10-rbadge">Actual answer</span>
                        @elseif($isSelected)
                            <span class="v10-rbadge">Your choice</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </article>
    @endforeach
</div>
