@props([
    'href' => '#',
])

<a href="{{ $href }}" {{ $attributes->class('tt-ui-link') }}>
    {{ $slot }}
</a>
