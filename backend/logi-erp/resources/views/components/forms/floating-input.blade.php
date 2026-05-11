@props([
    'id' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'label' => 'Label',
])

@php
    $resolvedValue = filled($name) ? old($name, $value) : $value;
@endphp

<label class="tt-ui-floating-input">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $resolvedValue }}"
        placeholder=" "
        {{ $attributes->class('tt-ui-input') }}
    />
    <span>{{ $label }}</span>
</label>
