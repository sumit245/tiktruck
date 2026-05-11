@props([
    'items' => [],
    'variant' => 'default',
])

<ul {{ $attributes->class(["tt-ui-list", "tt-ui-list--{$variant}"]) }}>
    @foreach($items as $item)
        <li>{{ $item }}</li>
    @endforeach
    {{ $slot }}
</ul>
