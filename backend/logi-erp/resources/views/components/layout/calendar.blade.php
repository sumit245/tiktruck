@props([
    'monthLabel' => 'May 2026',
    'days' => ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'],
    'dates' => [],
])

<section {{ $attributes->class('tt-ui-calendar') }}>
    <header>{{ $monthLabel }}</header>
    <div class="tt-ui-calendar__week">
        @foreach($days as $day)
            <span>{{ $day }}</span>
        @endforeach
    </div>
    <div class="tt-ui-calendar__grid">
        @foreach($dates as $date)
            <span class="{{ ($date['active'] ?? false) ? 'is-active' : '' }}">{{ $date['label'] ?? '' }}</span>
        @endforeach
    </div>
</section>
