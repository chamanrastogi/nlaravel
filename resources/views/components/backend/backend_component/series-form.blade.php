@props(['isEdit' => false, 'series' => null])

<x-form.form
    :route="$isEdit ? route('series.update', $series) : route('series.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Course Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="course_id" value="Course Id" />
            <x-form.text-input name="course_id" :value="old('course_id', $series?->course_id)" required placeholder="Course Id" />
            <x-form.input-error :messages="$errors->get('course_id')" class="pt-3" />
        </div>

{{-- Slug Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="slug" value="Slug" />
            <x-form.text-input name="slug" :value="old('slug', $series?->slug)" required placeholder="Slug" />
            <x-form.input-error :messages="$errors->get('slug')" class="pt-3" />
        </div>

{{-- Price Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="price" value="Price" />
            <x-form.text-input name="price" :value="old('price', $series?->price)" required placeholder="Price" />
            <x-form.input-error :messages="$errors->get('price')" class="pt-3" />
        </div>

{{-- Is Free Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="is_free" value="Is Free" />
            <x-form.checkbox name="is_free" label="Is Free" :checked="old('is_free', $series?->is_free ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('is_free')" class="pt-3" />
        </div>

{{-- Sale Price Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="sale_price" value="Sale Price" />
            <x-form.text-input name="sale_price" :value="old('sale_price', $series?->sale_price)" placeholder="Sale Price" />
            <x-form.input-error :messages="$errors->get('sale_price')" class="pt-3" />
        </div>

{{-- Starts At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="starts_at" value="Starts At" />
            <x-form.text-input name="starts_at" :value="old('starts_at', $series?->starts_at)" placeholder="Starts At" />
            <x-form.input-error :messages="$errors->get('starts_at')" class="pt-3" />
        </div>

{{-- Ends At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="ends_at" value="Ends At" />
            <x-form.text-input name="ends_at" :value="old('ends_at', $series?->ends_at)" placeholder="Ends At" />
            <x-form.input-error :messages="$errors->get('ends_at')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $series?->status ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Series' : 'Create Series' }}
    </x-form.button>
</x-form.form>
