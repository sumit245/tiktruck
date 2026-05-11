{{-- 
    Reusable Icon Button Component
    - Supports both <button> and <a role="button"> rendering
    - Supports icon classes (any icon family), icon image, or custom icon content
    - All visual styles are handled in public/styles/css/styles.css
--}}
@props([
    // Native element behavior
    'type' => 'button',
    'href' => null,
    'target' => null,
    'rel' => null,

    // Visual variants (mapped to CSS modifier classes)
    'variant' => 'primary',
    'size' => 'md',
    'shape' => 'rounded',

    // Icon sources:
    // - iconFamily + icon/iconClass => class-based icon (Font Awesome, Remix, etc.)
    // - iconImage => image icon source
    // - iconContent => optional custom blade fragment/content
    'iconFamily' => null,
    'icon' => null,
    'iconClass' => null,
    'iconImage' => null,
    'iconAlt' => '',
    'iconPosition' => 'left',
    'iconOnly' => false,

    // Label / form attributes
    'label' => null,
    'name' => null,
    'value' => null,

    // State and layout controls
    'disabled' => false,
    'loading' => false,
    'fullWidth' => false,

    // Accessibility / metadata
    'id' => null,
    'title' => null,
    'ariaLabel' => null,
    'ariaDescribedby' => null,
    'tabindex' => null,
])

@php
    $isDisabled = (bool) $disabled || (bool) $loading;
    $isLink = filled($href);
    $iconClasses = trim((string) ($iconFamily . ' ' . ($iconClass ?? $icon)));

    $baseClasses = collect([
        'ui-icon-btn',
        "ui-icon-btn--{$variant}",
        "ui-icon-btn--{$size}",
        "ui-icon-btn--{$shape}",
        $iconPosition === 'right' ? 'ui-icon-btn--icon-right' : 'ui-icon-btn--icon-left',
        $iconOnly ? 'ui-icon-btn--icon-only' : null,
        $fullWidth ? 'ui-icon-btn--block' : null,
        $isDisabled ? 'is-disabled' : null,
        $loading ? 'is-loading' : null,
    ])->filter()->implode(' ');

    $rootAttributes = $attributes
        ->class($baseClasses)
        ->merge([
            'id' => $id,
            'title' => $title,
            'aria-label' => $ariaLabel ?: ($iconOnly ? ($label ?: '') : null),
            'aria-describedby' => $ariaDescribedby,
            'tabindex' => $tabindex,
            'data-variant' => $variant,
            'data-size' => $size,
            'data-shape' => $shape,
        ]);
@endphp

@if ($isLink)
    {{-- Link mode: rendered when href is provided --}}
    <a
        href="{{ $isDisabled ? '#' : $href }}"
        target="{{ $target }}"
        rel="{{ $rel }}"
        role="button"
        aria-disabled="{{ $isDisabled ? 'true' : 'false' }}"
        @if($isDisabled) tabindex="-1" @endif
        {{ $rootAttributes }}
    >
        <span class="ui-icon-btn__inner">
            {{-- Icon renderer priority: loading spinner > image > class icon > custom icon content --}}
            <span class="ui-icon-btn__icon" aria-hidden="true">
                @if ($loading)
                    <span class="ui-icon-btn__spinner"></span>
                @elseif (filled($iconImage))
                    <img src="{{ $iconImage }}" alt="{{ $iconAlt }}" class="ui-icon-btn__icon-image">
                @elseif (filled($iconClasses))
                    <i class="{{ $iconClasses }}"></i>
                @elseif (isset($iconContent))
                    {{ $iconContent }}
                @endif
            </span>

            @unless($iconOnly)
                {{-- Label is hidden for icon-only mode --}}
                <span class="ui-icon-btn__label">{{ $label ?: $slot }}</span>
            @endunless
        </span>
    </a>
@else
    {{-- Button mode: default when href is not provided --}}
    <button
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @disabled($isDisabled)
        {{ $rootAttributes }}
    >
        <span class="ui-icon-btn__inner">
            {{-- Icon renderer priority: loading spinner > image > class icon > custom icon content --}}
            <span class="ui-icon-btn__icon" aria-hidden="true">
                @if ($loading)
                    <span class="ui-icon-btn__spinner"></span>
                @elseif (filled($iconImage))
                    <img src="{{ $iconImage }}" alt="{{ $iconAlt }}" class="ui-icon-btn__icon-image">
                @elseif (filled($iconClasses))
                    <i class="{{ $iconClasses }}"></i>
                @elseif (isset($iconContent))
                    {{ $iconContent }}
                @endif
            </span>

            @unless($iconOnly)
                {{-- Label is hidden for icon-only mode --}}
                <span class="ui-icon-btn__label">{{ $label ?: $slot }}</span>
            @endunless
        </span>
    </button>
@endif
