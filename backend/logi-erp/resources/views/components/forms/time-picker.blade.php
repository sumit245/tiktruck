@props([
    'id' => null,
    'name' => null,
    'value' => null,
    'min' => null,
    'max' => null,
])

<x-forms.input
    type="time"
    :id="$id"
    :name="$name"
    :value="$value"
    :min="$min"
    :max="$max"
    {{ $attributes }}
/>
