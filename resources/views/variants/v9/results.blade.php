<div class="v9-results">
    <h1 class="v9-title v9-display v9-misreg" data-ink="{{ $attempt->quiz->title }}"><span>{{ $attempt->quiz->title }}</span></h1>

    <div aria-hidden="true" class="v9-score v9-display v9-misreg" data-ink="{{ round($attempt->final_score, 2) }} / {{ round($attempt->quiz->questions->pluck('options')->flatten()->sum('points')) }}">
        <span>{{ round($attempt->final_score, 2) }} / {{ round($attempt->quiz->questions->pluck('options')->flatten()->sum('points')) }}</span>
    </div>

    <dl class="v9-stats">
        <dt>User</dt>
        <dd>{{ $attempt->user->name }}</dd>
        <dt>Score</dt>
        <dd>{{ round($attempt->final_score, 2) }} / {{ round($attempt->quiz->questions->pluck('options')->flatten()->sum('points')) }}</dd>
        <dt>Time</dt>
        <dd>{{ $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') }}</dd>
    </dl>

    <hr class="v9-cut">

    @foreach($attempt->quiz->questions as $index => $question)
        @php
            $userChoices = $attempt->choices->where('question_id', $question->id);
            $isMultiple = $question->type->value === 'multiple';
        @endphp
        <section class="v9-rq">
            <div class="v9-rq-head">
                <h2 style="font-size:inherit;margin:0">Question {{ $index + 1 }} of {{ $attempt->quiz->questions->count() }}</h2>
                <span class="v9-pts">({{$question->options->sum('points')}} points)</span>
            </div>
            <p class="v9-rq-text">{{ $question->text }}</p>
            <ul class="v9-options" style="list-style:none;margin:0;padding:0">
                @foreach($question->options as $option)
                    @php
                        $choice = $attempt->choices->where('question_id', $question->id)->first();
                        $isSelected = in_array($option->id, $choice->selected_options ?? []);
                        $isCorrect = $option->is_correct;
                        if($isSelected && $isCorrect) {
                            $state = 'hit';
                        } elseif($isCorrect) {
                            $state = 'missed';
                        } elseif($isSelected) {
                            $state = 'wrong';
                        } else {
                            $state = 'plain';
                        }
                    @endphp
                    <li class="v9-res v9-res--{{ $state }}">
                        <span class="v9-mark {{ $isMultiple ? '' : 'v9-mark--radio' }}" aria-hidden="true">@if($isSelected && $isCorrect)✓@elseif($isCorrect)○@elseif($isSelected)✕@endif</span>
                        <span class="v9-res-body">
                            <span class="v9-res-text">{{ $option->text }}</span>
                            @if($isSelected && $isCorrect)
                                <span class="v9-res-note">(+{{$option->points}} point)</span>
                            @elseif($isCorrect)
                                <span class="v9-res-note">({{$option->points}} point missed)</span>
                            @elseif($isSelected)
                                <span class="v9-res-note">(-1 point)</span>
                            @endif
                        </span>
                        @if($isSelected && $isCorrect)
                            <span class="v9-res-badge">Correct choice ✓</span>
                        @elseif($isCorrect)
                            <span class="v9-res-badge">Actual answer</span>
                        @elseif($isSelected)
                            <span class="v9-res-badge">Your choice ✕</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
