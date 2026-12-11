{{--
    The native form control for one answer option: a radio (single choice) or checkbox (multiple choice),
    visually hidden inside the design's <label>. Bound with wire:model.live; NewAttempt::updatedAnswers()
    validates and autosaves. Expects $question, $option, $isMultiple, $n (1-based position, also its 1–9 key), $disabled.
--}}
<input type="{{ $isMultiple ? 'checkbox' : 'radio' }}"
       class="qa-input"
       name="q{{ $question->id }}{{ $isMultiple ? '[]' : '' }}"
       value="{{ $option->id }}"
       wire:model.live="answers.{{ $question->id }}"
       @if($n <= 9) data-option-key="{{ $n }}" @endif
       @if($n <= 9) aria-keyshortcuts="{{ $n }}" @endif
       @disabled($disabled)>
