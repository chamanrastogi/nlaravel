@props(['isEdit' => false, 'series_translation' => null])

<x-form.form
    :route="$isEdit ? route('series_translations.update', $series_translation) : route('series_translations.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Series Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="series_id" value="Series Id" />
            <x-form.text-input name="series_id" :value="old('series_id', $series_translation?->series_id)" required placeholder="Series Id" />
            <x-form.input-error :messages="$errors->get('series_id')" class="pt-3" />
        </div>

{{-- Locale Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="locale" value="Locale" />
            <x-form.text-input name="locale" :value="old('locale', $series_translation?->locale)" required placeholder="Locale" />
            <x-form.input-error :messages="$errors->get('locale')" class="pt-3" />
        </div>

{{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $series_translation?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

{{-- Description Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="description" value="Description" />
            <x-form.textarea name="description" rows="3" placeholder="Description" :value="old('description', $series_translation?->description)" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-3" />
        </div>

{{-- Short Description Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="short_description" value="Short Description" />
            <x-form.textarea name="short_description" rows="3" placeholder="Short Description" :value="old('short_description', $series_translation?->short_description)" />
            <x-form.input-error :messages="$errors->get('short_description')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update SeriesTranslation' : 'Create SeriesTranslation' }}
    </x-form.button>
</x-form.form>
