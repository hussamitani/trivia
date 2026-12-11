{{-- Visible keyboard hint for option $n. Hidden from screen readers: the input carries aria-keyshortcuts. --}}
@if($n <= 9)<kbd class="qa-key" aria-hidden="true">{{ $n }}</kbd>@endif
