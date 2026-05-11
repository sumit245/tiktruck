@props([
    'title' => 'Chart',
    'series' => [],
])

<section {{ $attributes->class('tt-ui-chart') }}>
    <h4>{{ $title }}</h4>
    <div class="tt-ui-chart__bars">
        @foreach($series as $item)
            @php $height = max(1, min(100, (int) ($item['value'] ?? 0))); @endphp
            <div class="tt-ui-chart__bar-wrap">
                <span class="tt-ui-chart__bar" style="height: {{ $height }}%"></span>
                <small>{{ $item['label'] ?? '' }}</small>
            </div>
        @endforeach
    </div>
</section>
