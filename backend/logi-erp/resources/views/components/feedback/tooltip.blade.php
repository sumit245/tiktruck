@props([
    'text' => '',
])

<span {{ $attributes->class('tt-ui-tooltip') }}>
    <span class="tt-ui-tooltip__trigger">{{ $slot }}</span>
    <span class="tt-ui-tooltip__content">{{ $text }}</span>
</span>
