@props(['isEdit' => false, 'category_translation' => null])

<x-form.form
    :route="$isEdit ? route('category_translations.update', $category_translation) : route('category_translations.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Category Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="category_id" value="Category Id" />
            <x-form.text-input name="category_id" :value="old('category_id', $category_translation?->category_id)" required placeholder="Category Id" />
            <x-form.input-error :messages="$errors->get('category_id')" class="pt-3" />
        </div>

{{-- Locale Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="locale" value="Locale" />
            <x-form.text-input name="locale" :value="old('locale', $category_translation?->locale)" required placeholder="Locale" />
            <x-form.input-error :messages="$errors->get('locale')" class="pt-3" />
        </div>

{{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $category_translation?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

{{-- Description Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="description" value="Description" />
            <x-form.textarea name="description" rows="3" placeholder="Description" :value="old('description', $category_translation?->description)" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update CategoryTranslation' : 'Create CategoryTranslation' }}
    </x-form.button>
</x-form.form>
