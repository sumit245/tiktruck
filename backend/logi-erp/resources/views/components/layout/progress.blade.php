@props([
    'value' => 0,
    'max' => 100,
])

@php
    $safeMax = max(1, (int) $max);
    $percent = min(100, max(0, (int) (($value / $safeMax) * 100)));
@endphp

<div {{ $attributes->class('tt-ui-progress') }} role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $safeMax }}">
    <span style="width: {{ $percent }}%"></span>
</div>
