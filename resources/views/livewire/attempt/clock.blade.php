{{--
    Elapsed time, counted in the browser from the attempt's started_at (no server round trip per second).
    The offset corrects for a client clock that differs from the server's. The stored duration still
    comes from started_at/ended_at on the server.
    wire:ignore: Livewire must not reset the text Alpine keeps updating.
--}}
<span wire:ignore
      x-data="{ start: {{ $this->started_at->getTimestampMs() }}, skew: Date.now() - {{ now()->getTimestampMs() }}, text: @js($time) }"
      x-init="const tick = () => {
          const s = Math.max(0, Math.floor((Date.now() - skew - start) / 1000));
          text = [Math.floor(s / 3600), Math.floor(s / 60) % 60, s % 60].map(n => String(n).padStart(2, '0')).join(':');
      }; tick(); setInterval(tick, 1000)"
      x-text="text">{{ $time }}</span>
