@props([
    'code' => null,
    'title' => null,
    'description' => null,
    'expiry' => null,
])

<article {{ $attributes->class('tt-ui-mobile-coupon') }}>
    <div>
        <p class="tt-ui-mobile-coupon__title">{{ $title }}</p>
        <p class="tt-ui-mobile-coupon__desc">{{ $description }}</p>
        @if(filled($expiry))
            <small>Valid till {{ $expiry }}</small>
        @endif
    </div>
    <code>{{ $code }}</code>
</article>
