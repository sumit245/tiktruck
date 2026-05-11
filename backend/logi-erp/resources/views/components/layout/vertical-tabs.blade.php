@props([
    'tabs' => [],
    'active' => null,
])

<aside {{ $attributes->class('tt-ui-vertical-tabs') }}>
    @foreach($tabs as $tab)
        <a href="{{ $tab['url'] ?? '#' }}" class="{{ ($active ?? null) === ($tab['key'] ?? null) ? 'is-active' : '' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</aside>
