@props([
    'lines' => 3,
])

<div {{ $attributes->class('tt-ui-skeleton') }}>
    @for ($i = 0; $i < $lines; $i++)
        <span class="tt-ui-skeleton__line"></span>
    @endfor
</div>
