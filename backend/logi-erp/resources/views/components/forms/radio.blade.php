@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'value' => null,
    'checked' => false,
    'disabled' => false,
])

<label {{ $attributes->class('tt-ui-check') }}>
    <input
        id="{{ $id }}"
        type="radio"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked((string) old($name, $checked ? $value : null) === (string) $value)
        @disabled($disabled)
    />
    <span>{{ $label ?: $slot }}</span>
</label>
