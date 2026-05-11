@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'checked' => false,
    'disabled' => false,
])

<label {{ $attributes->class('tt-ui-switch') }}>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        class="tt-ui-switch__input"
        type="checkbox"
        value="1"
        @checked(old($name, $checked))
        @disabled($disabled)
    />
    <span class="tt-ui-switch__track" aria-hidden="true"></span>
    <span class="tt-ui-switch__label">{{ $label ?: $slot }}</span>
</label>
