@props([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'label' => '',
])

<div class="form-check form-check-primary form-check-inline">
    <input
        type="checkbox"
        name="{{ $name }}"
        id="{{ $id ?? $name }}"
        value="{{ $value }}"
        @checked($checked)
        @disabled($disabled)
        {{ $attributes->merge(['class' => 'form-check-input']) }}
    />
    <label class="form-check-label" for="{{ $id ?? $name }}">
        {{ $label }}
    </label>
</div>
