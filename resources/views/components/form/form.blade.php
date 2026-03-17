@props(['route', 'method' => 'POST', 'isEdit' => false, 'files' => false, 'enctype' => null])

@php
    $resolvedMethod = strtoupper($method ?: ($isEdit ? 'PUT' : 'POST'));
    $resolvedEnctype = $enctype ?? ($files ? 'multipart/form-data' : 'application/x-www-form-urlencoded');
@endphp

<form action="{{ $route }}" method="POST" enctype="{{ $resolvedEnctype }}" class="forms-sample needs-validation"
    novalidate>
    @csrf

    @if (in_array($resolvedMethod, ['PUT', 'PATCH', 'DELETE']))
        @method($resolvedMethod)
    @endif


    {{ $slot }}
</form>
