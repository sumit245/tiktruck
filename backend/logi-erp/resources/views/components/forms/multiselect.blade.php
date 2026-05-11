@props([
    'id' => null,
    'name' => null,
    'options' => [],
    'selected' => [],
    'size' => 4,
    'label' => null,
])

<select
    id="{{ $id }}"
    name="{{ $name }}[]"
    size="{{ $size }}"
    multiple
    @if(filled($label))
        aria-label="{{ $label }}"
    @endif
    {{ $attributes->class('tt-ui-select tt-ui-multiselect') }}
>
    @foreach($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected(in_array((string) $optionValue, collect(old($name, $selected))->map(fn ($item) => (string) $item)->all(), true))>
            {{ $optionLabel }}
        </option>
    @endforeach
</select>
