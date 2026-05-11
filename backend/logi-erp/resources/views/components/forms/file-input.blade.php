@props([
    'id' => null,
    'name' => null,
    'accept' => null,
    'multiple' => false,
    'ariaLabel' => null,
])

<input
    id="{{ $id }}"
    name="{{ $name }}{{ $multiple ? '[]' : '' }}"
    type="file"
    accept="{{ $accept }}"
    @if(filled($ariaLabel))
        aria-label="{{ $ariaLabel }}"
    @endif
    @if($multiple) multiple @endif
    {{ $attributes->class('tt-ui-file-input') }}
/>
