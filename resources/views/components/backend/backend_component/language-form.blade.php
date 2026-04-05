@props(['isEdit' => false, 'language' => null])

<x-form.form
    :route="$isEdit ? route('languages.update', $language) : route('languages.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $language?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

{{-- Code Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="code" value="Code" />
            <x-form.text-input name="code" :value="old('code', $language?->code)" required placeholder="Code" />
            <x-form.input-error :messages="$errors->get('code')" class="pt-3" />
        </div>

{{-- Is Default Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="is_default" value="Is Default" />
            <x-form.checkbox name="is_default" label="Is Default" :checked="old('is_default', $language?->is_default ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('is_default')" class="pt-3" />
        </div>

{{-- Is Rtl Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="is_rtl" value="Is Rtl" />
            <x-form.checkbox name="is_rtl" label="Is Rtl" :checked="old('is_rtl', $language?->is_rtl ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('is_rtl')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $language?->status ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Language' : 'Create Language' }}
    </x-form.button>
</x-form.form>
