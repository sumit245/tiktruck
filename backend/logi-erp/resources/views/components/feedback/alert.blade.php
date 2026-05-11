@props([
    'variant' => 'info',
    'title' => null,
])

<div {{ $attributes->class("tt-ui-alert tt-ui-alert--{$variant}") }} role="alert">
    @if(filled($title))
        <strong class="tt-ui-alert__title">{{ $title }}</strong>
    @endif
    <div class="tt-ui-alert__body">{{ $slot }}</div>
</div>
