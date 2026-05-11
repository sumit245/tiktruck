@props([
    'variant' => 'neutral',
])

<span {{ $attributes->class(["tt-ui-label", "tt-ui-label--{$variant}"]) }}>
    {{ $slot }}
</span>
