@props([
    'label' => 'Time remaining',
    'value' => '00:00:00',
])

<div {{ $attributes->class('tt-ui-countdown') }}>
    <span>{{ $label }}</span>
    <strong class="tt-ui-number">{{ $value }}</strong>
</div>
