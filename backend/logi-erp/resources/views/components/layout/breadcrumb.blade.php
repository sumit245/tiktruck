@props([
    'items' => [],
])

<nav {{ $attributes->class('tt-ui-breadcrumb') }} aria-label="Breadcrumb">
    @foreach ($items as $item)
        @if (!$loop->first)
            <span class="tt-ui-breadcrumb__sep">/</span>
        @endif
        @if (!empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span>{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
