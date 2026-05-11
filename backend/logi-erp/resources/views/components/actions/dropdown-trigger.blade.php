@props([
    'label' => 'Actions',
])

<details {{ $attributes->class('tt-ui-dropdown') }}>
    <summary class="tt-ui-dropdown__trigger">{{ $label }}</summary>
    <div class="tt-ui-dropdown__menu">
        {{ $slot }}
    </div>
</details>
