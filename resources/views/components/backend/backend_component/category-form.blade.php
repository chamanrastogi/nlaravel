@props(['isEdit' => false, 'category' => null])

@php
    $languages = \App\Models\Language::where('status', true)->get();
@endphp

<x-form.form
    :route="$isEdit ? route('categories.update', $category) : route('categories.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Main fields --}}
    <div class="row">
        {{-- Slug Input --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="slug" value="Slug" />
            <x-form.text-input name="slug" :value="old('slug', $category?->slug)" required placeholder="Slug" />
            <x-form.input-error :messages="$errors->get('slug')" class="pt-3" />
        </div>

        {{-- Image Input --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="image" value="Image" />
            <x-form.text-input name="image" :value="old('image', $category?->image)" placeholder="Image" />
            <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
        </div>

        {{-- Status Input --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $category?->status ?? 1) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>
    </div>

    {{-- Translations --}}
    <div class="mt-4">
        <h5>Translations</h5>
        <ul class="nav nav-tabs" id="translationTabs" role="tablist">
            @foreach($languages as $language)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $language->code }}" data-bs-toggle="tab" data-bs-target="#content-{{ $language->code }}" type="button" role="tab" aria-controls="content-{{ $language->code }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $language->name }}
                    </button>
                </li>
            @endforeach
        </ul>
        <div class="tab-content mt-3" id="translationTabContent">
            @foreach($languages as $language)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="content-{{ $language->code }}" role="tabpanel" aria-labelledby="tab-{{ $language->code }}">
                    <div class="row">
                        {{-- Name Input --}}
                        <div class="col-lg-6 mb-3">
                            <x-form.input-label for="translations[{{ $language->code }}][name]" value="Name ({{ $language->name }})" />
                            <x-form.text-input name="translations[{{ $language->code }}][name]" :value="old('translations.' . $language->code . '.name', $category?->translations()->where('locale', $language->code)->value('name'))" required placeholder="Name" />
                            <x-form.input-error :messages="$errors->get('translations.' . $language->code . '.name')" class="pt-3" />
                        </div>

                        {{-- Description Input --}}
                        <div class="col-lg-6 mb-3">
                            <x-form.input-label for="translations[{{ $language->code }}][description]" value="Description ({{ $language->name }})" />
                            <x-form.textarea name="translations[{{ $language->code }}][description]" rows="3" :value="old('translations.' . $language->code . '.description', $category?->translations()->where('locale', $language->code)->value('description'))" placeholder="Description" />
                            <x-form.input-error :messages="$errors->get('translations.' . $language->code . '.description')" class="pt-3" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update Category' : 'Create Category' }}
    </x-form.button>
</x-form.form>
