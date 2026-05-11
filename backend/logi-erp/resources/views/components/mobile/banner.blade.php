@props([
    'title' => null,
    'subtitle' => null,
    'imageUrl' => null,
    'ctaLabel' => null,
    'ctaUrl' => null,
])

<article {{ $attributes->class('tt-ui-mobile-banner') }}>
    @if (filled($imageUrl))
        <img src="{{ $imageUrl }}" alt="{{ $title ?: 'Banner' }}">
    @endif
    <div class="tt-ui-mobile-banner__content">
        @if (filled($title))
            <h4>{{ $title }}</h4>
        @endif
        @if (filled($subtitle))
            <p>{{ $subtitle }}</p>
        @endif
        @if (filled($ctaLabel) && filled($ctaUrl))
            <a href="{{ $ctaUrl }}" class="tt-ui-btn tt-ui-btn--primary tt-ui-btn--sm">{{ $ctaLabel }}</a>
        @endif
    </div>
</article>
