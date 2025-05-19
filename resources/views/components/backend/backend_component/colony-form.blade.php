{{-- resources/views/components/backend/backend_component/colony-form.blade.php --}}

<x-form.form :route="$isEdit ? route('colony.update', $colony->id) : route('colony.store')" :isEdit="$isEdit" hasFiles>


    <div class="row">
       
        
            <div class="mb-3">
                <x-form.input-label for="name" value="Name" />
                <x-form.text-input name="name" :value="$colony->name ?? ''" required placeholder="Name" />
                <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
      
    </div>
    

    {{-- Submit Button --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>

</x-form.form>
