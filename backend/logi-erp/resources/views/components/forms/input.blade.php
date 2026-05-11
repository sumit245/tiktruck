@props([
    'id' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'prefixIcon' => null,
    'suffixIcon' => null,
    'disabled' => false,
    'readonly' => false,
    'required' => false,
    'ariaDescribedby' => null,
])

@php
    $resolvedValue = filled($name) ? old($name, $value) : $value;
    if (is_array($resolvedValue)) {
        $resolvedValue = null;
    }
@endphp

<div class="tt-ui-input-wrap {{ filled($prefixIcon) ? 'has-prefix' : '' }} {{ filled($suffixIcon) ? 'has-suffix' : '' }}">
    @if(filled($prefixIcon))
        <span class="tt-ui-input-wrap__icon tt-ui-input-wrap__icon--prefix" aria-hidden="true">
            <i class="{{ $prefixIcon }}"></i>
        </span>
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $resolvedValue }}"
        placeholder="{{ $placeholder }}"
        @if(filled($ariaDescribedby))
            aria-describedby="{{ $ariaDescribedby }}"
        @endif
        @disabled($disabled)
        @readonly($readonly)
        @required($required)
        {{ $attributes->class('tt-ui-input') }}
    />

    @if(filled($suffixIcon))
        <span class="tt-ui-input-wrap__icon tt-ui-input-wrap__icon--suffix" aria-hidden="true">
            <i class="{{ $suffixIcon }}"></i>
        </span>
    @endif
</div>
