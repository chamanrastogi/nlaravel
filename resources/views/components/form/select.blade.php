@props([
    'options' => [],
    'selected' => [],
    'placeholder' => 'Select...',
    'disabled' => false
])

@php
    $fieldName = str_replace('[]', '', $attributes->get('name', ''));

    $selectedValues = old($fieldName, $selected ?? []);

    $selectedValues = array_map('strval', (array) $selectedValues);
@endphp

<select
    {{ $disabled ? 'disabled' : '' }}
    {{ $attributes->merge(['class' => 'form-select mb-3']) }}
>
    @if(!$attributes->has('multiple'))
        <option value="">{{ $placeholder }}</option>
    @endif

    @foreach($options as $key => $value)
        <option
            value="{{ $key }}"
            @selected(in_array((string) $key, $selectedValues, true))
        >
            {{ $value }}
        </option>
    @endforeach

</select>
