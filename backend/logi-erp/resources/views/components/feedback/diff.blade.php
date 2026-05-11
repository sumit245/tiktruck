@props([
    'before' => '',
    'after' => '',
    'labelBefore' => 'Before',
    'labelAfter' => 'After',
])

<div {{ $attributes->class('tt-ui-diff') }}>
    <section>
        <h4>{{ $labelBefore }}</h4>
        <pre>{{ $before }}</pre>
    </section>
    <section>
        <h4>{{ $labelAfter }}</h4>
        <pre>{{ $after }}</pre>
    </section>
</div>
