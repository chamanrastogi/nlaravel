<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-danger transition opacity-50 disabled']) }}>
    {{ $slot }}
</button>
