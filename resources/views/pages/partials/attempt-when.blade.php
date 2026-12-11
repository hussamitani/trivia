<time datetime="{{ $attempt->started_at->toIso8601String() }}" title="{{ $attempt->started_at->format('j M Y, H:i') }}">{{ $attempt->started_at->diffForHumans() }}</time>,
took {{ $attempt->ended_at ? $attempt->started_at->diff($attempt->ended_at)->format('%H:%I:%S') : '–' }}
