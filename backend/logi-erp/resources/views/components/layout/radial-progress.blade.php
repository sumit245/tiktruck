@props([
    'value' => 0,
])

@php
    $clamped = max(0, min(100, (int) $value));
@endphp

<div {{ $attributes->class('tt-ui-radial-progress') }} style="--radial-value: {{ $clamped }};">
    <span class="tt-ui-number">{{ $clamped }}%</span>
</div>
