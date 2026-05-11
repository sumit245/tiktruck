@props([
    'title' => 'Drawer',
    'open' => false,
])

<aside {{ $attributes->class(['tt-ui-drawer', 'is-open' => $open]) }}>
    <header>{{ $title }}</header>
    <div class="tt-ui-drawer__body">
        {{ $slot }}
    </div>
</aside>
