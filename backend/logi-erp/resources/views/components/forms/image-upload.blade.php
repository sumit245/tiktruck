@props([
    'preview' => null,
    'name' => 'image',
    'label' => 'Upload image',
    'id' => null,
])

@php
    $resolvedInputId = $id ?: 'tt_ui_image_upload_'.substr(hash('sha256', $name), 0, 10);
@endphp

<div {{ $attributes->class('tt-ui-image-upload') }}>
    <div class="tt-ui-image-upload__preview">
        @if(filled($preview))
            <img src="{{ $preview }}" alt="Preview">
        @else
            <span>No preview</span>
        @endif
    </div>
    <x-forms.file-input :id="$resolvedInputId" :name="$name" :aria-label="$label" accept="image/*" />
    <small>
        <label for="{{ $resolvedInputId }}">{{ $label }}</label>
    </small>
</div>
