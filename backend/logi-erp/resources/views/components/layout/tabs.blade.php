@props([
    'tabs' => [],
    'active' => null,
])

<div {{ $attributes->class('tt-ui-tabs') }}>
    @foreach ($tabs as $tab)
        <a
            href="{{ $tab['url'] ?? '#' }}"
            class="tt-ui-tabs__tab {{ ($active ?? null) === ($tab['key'] ?? null) ? 'is-active' : '' }}"
        >
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
