@props([
    'id' => null,
    'name' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Select an option',
    'disabled' => false,
    'required' => false,
    'ariaDescribedby' => null,
])

<select
    id="{{ $id }}"
    name="{{ $name }}"
    @if(filled($ariaDescribedby))
        aria-describedby="{{ $ariaDescribedby }}"
    @endif
    @disabled($disabled)
    @required($required)
    {{ $attributes->class('tt-ui-select') }}
>
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>
            {{ $optionLabel }}
        </option>
    @endforeach
</select>
