@props([
    'id' => null,
    'name' => null,
    'value' => 50,
    'min' => 0,
    'max' => 100,
])

<input
    id="{{ $id }}"
    name="{{ $name }}"
    type="range"
    min="{{ $min }}"
    max="{{ $max }}"
    value="{{ old($name, $value) }}"
    {{ $attributes->class('tt-ui-range-slider') }}
/>
