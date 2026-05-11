@props([
    'title' => 'Metric',
    'value' => '0',
    'caption' => null,
])

<article {{ $attributes->class('tt-ui-stat') }}>
    <small>{{ $title }}</small>
    <strong class="tt-ui-number">{{ $value }}</strong>
    @if(filled($caption))
        <span>{{ $caption }}</span>
    @endif
</article>
