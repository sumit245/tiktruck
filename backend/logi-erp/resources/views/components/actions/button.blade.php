@props([
    'type' => 'button',
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'disabled' => false,
])

@php
    $classes = "tt-ui-btn tt-ui-btn--{$variant} tt-ui-btn--{$size}";
@endphp

@if (filled($href))
    <a href="{{ $disabled ? '#' : $href }}" {{ $attributes->class($classes) }} aria-disabled="{{ $disabled ? 'true' : 'false' }}">
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>
        {{ $slot }}
    </button>
@endif
