@props([
    'label' => null,
])

<div {{ $attributes->class('tt-ui-divider') }}>
    <span></span>
    @if(filled($label))
        <small>{{ $label }}</small>
        <span></span>
    @endif
</div>
