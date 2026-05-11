@props([
    'name' => null,
    'options' => [],
    'selected' => [],
    'groupLabel' => null,
])

@php
    $selectedValues = collect(old($name, $selected))->map(fn ($item) => (string) $item)->all();
@endphp

<div
    role="group"
    @if(filled($groupLabel))
        aria-label="{{ $groupLabel }}"
    @endif
    {{ $attributes->class('tt-ui-chip-select') }}
>
    @foreach($options as $optionValue => $optionLabel)
        <label class="tt-ui-chip-select__chip">
            <input
                type="checkbox"
                name="{{ $name }}[]"
                value="{{ $optionValue }}"
                @checked(in_array((string) $optionValue, $selectedValues, true))
            />
            <span>{{ $optionLabel }}</span>
        </label>
    @endforeach
</div>
