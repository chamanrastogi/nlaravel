@props([
    'route',
    'method' => 'POST',
    'isEdit' => false,
    'enctype' => 'multipart/form-data'
])

<form
    action="{{ $route }}"
    method="POST"
    enctype="{{ $enctype }}"
    {{ $attributes->merge([
        'class' => 'forms-sample needs-validation'
    ]) }}
>
    @csrf

    @if (in_array(strtoupper($method), ['PUT', 'PATCH', 'DELETE']))
        @method($method)
    @endif

    {{ $slot }}
</form>
