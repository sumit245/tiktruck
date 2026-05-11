@props([
    'title' => 'Nothing to show yet',
    'description' => null,
])

<section {{ $attributes->class('tt-ui-empty-state') }}>
    <h3>{{ $title }}</h3>
    @if(filled($description))
        <p>{{ $description }}</p>
    @endif
    <div>{{ $slot }}</div>
</section>
