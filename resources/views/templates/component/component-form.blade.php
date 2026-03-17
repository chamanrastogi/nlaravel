<x-form.form
    :route="$isEdit ? route('{{ route_name }}.update', ${{ ModelLower }}->id) : route('{{ route_name }}.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
    :files="true"
>

    <div class="row">
        {{generatedFields}}
    </div>

    {{-- Submit Button --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>

</x-form.form>
