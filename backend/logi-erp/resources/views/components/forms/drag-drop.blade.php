@props([
    'title' => 'Drag and drop files here',
    'hint' => 'or click to browse',
    'id' => null,
    'name' => null,
    'accept' => null,
    'multiple' => false,
])

@php
    $resolvedId = $id ?: 'tt_ui_drag_drop_'.substr(hash('sha256', $name ?: $title), 0, 10);
@endphp

<label for="{{ $resolvedId }}" {{ $attributes->class('tt-ui-drag-drop') }}>
    <input
        id="{{ $resolvedId }}"
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        type="file"
        class="tt-ui-drag-drop__input"
        accept="{{ $accept }}"
        @if($multiple) multiple @endif
    >
    <span class="tt-ui-drag-drop__title">{{ $title }}</span>
    <span class="tt-ui-drag-drop__hint">{{ $hint }}</span>
</label>
