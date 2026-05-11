@props([
    'title' => 'Section',
    'open' => false,
])

<details {{ $attributes->class('tt-ui-accordion') }} @if($open) open @endif>
    <summary>{{ $title }}</summary>
    <div class="tt-ui-accordion__body">{{ $slot }}</div>
</details>
