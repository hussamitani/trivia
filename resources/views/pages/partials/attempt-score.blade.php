<div class="v10-attempt-score">
    @if($attempt->final_score === null)
        <span>Not scored yet</span>
    @else
        <strong>{{ round($attempt->final_score, 2) }} / {{ $attempt->max_score }}</strong>
        <span>{{ $label ?? 'points' }}</span>
        @if($attempt->score_percent !== null)
            <div class="v10-meter" role="img" aria-label="{{ $attempt->score_percent }}% of the points">
                <span style="width: {{ $attempt->score_percent }}%"></span>
            </div>
        @endif
    @endif
</div>
