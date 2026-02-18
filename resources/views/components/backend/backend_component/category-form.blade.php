@props(['isEdit' => false, 'category' => null])

<x-form.form :route="$isEdit ? route('categories.update', $category) : route('categories.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">
    <div class="row">
        <div class="col-6">
            {{-- Image Input --}}
            <div class="mb-3">
                <x-form.input-label for="image" value="Image" />
                <x-form.text-input name="image" :value="old('image', $category?->image)" placeholder="Image" />
                <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
            </div>
        </div>
        <div class="col-6">
            {{-- Name Input --}}
            <div class=" mb-3">
                <x-form.input-label for="name" value="Name" />
                <x-form.text-input name="name" :value="old('name', $category?->name)" placeholder="Name" />
                <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
            </div>

        </div>
    </div>
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Category' : 'Create Category' }}
    </x-form.button>
</x-form.form>
