@props([
    'slides' => [],
])

<div {{ $attributes->class('tt-ui-carousel') }}>
    @foreach($slides as $slide)
        <article class="tt-ui-carousel__slide">
            {{ $slide }}
        </article>
    @endforeach
</div>
