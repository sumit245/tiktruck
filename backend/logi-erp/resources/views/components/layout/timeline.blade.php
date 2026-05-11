@props([
    'items' => [],
])

<ol {{ $attributes->class('tt-ui-timeline') }}>
    @foreach($items as $item)
        <li>
            <strong>{{ $item['title'] ?? '' }}</strong>
            <p>{{ $item['description'] ?? '' }}</p>
        </li>
    @endforeach
</ol>
