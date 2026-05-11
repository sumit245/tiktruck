@props([
    'id' => null,
    'name' => null,
    'listId' => null,
    'value' => null,
    'options' => [],
    'placeholder' => 'Search and select...',
    'ariaLabel' => null,
    'ariaDescribedby' => null,
])

@php
    $resolvedListId = $listId ?: (($id ?: $name ?: 'search_select') . '_list');
@endphp

<div class="tt-ui-search-select">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        list="{{ $resolvedListId }}"
        placeholder="{{ $placeholder }}"
        aria-label="{{ $ariaLabel ?: $placeholder }}"
        @if(filled($ariaDescribedby))
            aria-describedby="{{ $ariaDescribedby }}"
        @endif
        {{ $attributes->class('tt-ui-input') }}
    />
    <datalist id="{{ $resolvedListId }}">
        @foreach($options as $option)
            <option value="{{ $option }}"></option>
        @endforeach
    </datalist>
</div>
