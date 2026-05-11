@props([
    'current' => 1,
    'total' => 1,
    'baseUrl' => '?page=',
])

<nav {{ $attributes->class('tt-ui-pagination') }} aria-label="Pagination">
    @for($page = 1; $page <= $total; $page++)
        <a href="{{ $baseUrl.$page }}" class="{{ $page === $current ? 'is-active' : '' }}">
            {{ $page }}
        </a>
    @endfor
</nav>
