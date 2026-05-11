@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

<label {{ $attributes->class('tt-ui-check') }}>
    <input
        id="{{ $id }}"
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked(old($name, $checked))
        @disabled($disabled)
    />
    <span>{{ $label ?: $slot }}</span>
</label>
