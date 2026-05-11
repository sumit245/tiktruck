@props([
    'value' => 0,
    'max' => 5,
])

@php
    $value = (int) $value;
    $max = max(1, (int) $max);
@endphp

<div {{ $attributes->class('tt-ui-rating') }}>
    @for($i = 1; $i <= $max; $i++)
        <span class="{{ $i <= $value ? 'is-active' : '' }}">★</span>
    @endfor
</div>
