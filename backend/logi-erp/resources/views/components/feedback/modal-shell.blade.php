@props([
    'title' => 'Modal Title',
    'open' => false,
    'titleId' => null,
])

@php
    $resolvedTitleId = $titleId ?? 'tt-modal-title-'.substr(hash('sha256', $title), 0, 10);
@endphp

<section {{ $attributes->class(['tt-ui-modal-shell', 'is-open' => $open]) }}>
    <div class="tt-ui-modal-shell__backdrop"></div>
    <article class="tt-ui-modal-shell__panel" role="dialog" aria-modal="true" aria-labelledby="{{ $resolvedTitleId }}">
        <header>
            <h3 id="{{ $resolvedTitleId }}">{{ $title }}</h3>
        </header>
        <div class="tt-ui-modal-shell__body">
            {{ $slot }}
        </div>
    </article>
</section>
