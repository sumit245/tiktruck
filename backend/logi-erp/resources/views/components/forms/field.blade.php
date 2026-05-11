@props([
    'label' => null,
    'for' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
])

@php
    $labelId = filled($for) ? "{$for}-label" : null;
    $hintId = filled($for) && filled($hint) ? "{$for}-hint" : null;
    $errorId = filled($for) && filled($error) ? "{$for}-error" : null;
@endphp

<div {{ $attributes->class(['tt-ui-field', 'has-error' => filled($error)]) }}>
    @if (filled($label))
        <label class="tt-ui-field__label" @if(filled($for)) id="{{ $labelId }}" for="{{ $for }}" @endif>
            {{ $label }}
            @if($required)
                <span class="tt-ui-field__required" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="tt-ui-field__control">
        {{ $slot }}
    </div>

    @if (filled($error))
        <p id="{{ $errorId }}" class="tt-ui-field__error" role="alert">{{ $error }}</p>
    @elseif (filled($hint))
        <p id="{{ $hintId }}" class="tt-ui-field__hint">{{ $hint }}</p>
    @endif
</div>
