@props([
    'title' => null,
])

<article {{ $attributes->class('tt-ui-card') }}>
    @if(filled($title))
        <header class="tt-ui-card__header">{{ $title }}</header>
    @endif
    <div class="tt-ui-card__body">
        {{ $slot }}
    </div>
</article>
