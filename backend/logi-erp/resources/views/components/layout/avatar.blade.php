@props([
    'name' => null,
    'src' => null,
    'size' => 'md',
])

@php
    $initial = filled($name) ? strtoupper(substr($name, 0, 1)) : '?';
@endphp

<span {{ $attributes->class("tt-ui-avatar tt-ui-avatar--{$size}") }}>
    @if(filled($src))
        <img src="{{ $src }}" alt="{{ $name ?: 'Avatar' }}">
    @else
        {{ $initial }}
    @endif
</span>
