@props([
    'id' => null,
    'name' => null,
    'value' => null,
    'rows' => 4,
    'maxLength' => null,
    'showCounter' => true,
    'placeholder' => null,
    'disabled' => false,
    'required' => false,
    'ariaDescribedby' => null,
])

@php
    $resolvedValue = old($name, $value);
    $charCount = mb_strlen((string) $resolvedValue);
    $counterId = ($id ?: $name ?: 'textarea') . '_counter';
@endphp

<div class="tt-ui-textarea-wrap">
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if(filled($ariaDescribedby))
            aria-describedby="{{ $ariaDescribedby }}"
        @endif
        @if(filled($maxLength)) maxlength="{{ $maxLength }}" @endif
        @disabled($disabled)
        @required($required)
        @if($showCounter && filled($maxLength))
            data-counter-id="{{ $counterId }}"
            data-counter-max="{{ $maxLength }}"
        @endif
        {{ $attributes->class('tt-ui-textarea') }}
    >{{ $resolvedValue }}</textarea>

    @if($showCounter && filled($maxLength))
        <small id="{{ $counterId }}" class="tt-ui-textarea-wrap__counter tt-ui-number">{{ $charCount }}/{{ $maxLength }}</small>
    @endif
</div>

@once
    <script>
        (function () {
            if (window.__ttTextareaCounterBound === true) return;
            window.__ttTextareaCounterBound = true;

            document.addEventListener('input', function (event) {
                var textarea = event.target;
                if (!(textarea instanceof HTMLTextAreaElement)) return;

                var counterId = textarea.getAttribute('data-counter-id');
                var max = textarea.getAttribute('data-counter-max');
                if (!counterId || !max) return;

                var counter = document.getElementById(counterId);
                if (!counter) return;
                counter.textContent = textarea.value.length + '/' + max;
            });
        })();
    </script>
@endonce
