@props([
    'title' => null,
])

<div {{ $attributes->class('tt-ui-toast') }} role="status">
    @if(filled($title))
        <strong class="tt-ui-toast__title">{{ $title }}</strong>
    @endif
    <span>{{ $slot }}</span>
</div>
