@props([
    'variant' => 'neutral',
])

<span {{ $attributes->class("tt-ui-badge tt-ui-badge--{$variant}") }}>
    {{ $slot }}
</span>
