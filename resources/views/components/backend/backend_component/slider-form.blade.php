@props(['isEdit' => false, 'slider' => null])

<x-form.form
    :route="$isEdit ? route('sliders.update', $slider) : route('sliders.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $slider?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

{{-- Image Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="image" value="Image" />
            <x-form.text-input name="image" :value="old('image', $slider?->image)" required placeholder="Image" />
            <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
        </div>

{{-- Sub Title Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="sub_title" value="Sub Title" />
            <x-form.text-input name="sub_title" :value="old('sub_title', $slider?->sub_title)" required placeholder="Sub Title" />
            <x-form.input-error :messages="$errors->get('sub_title')" class="pt-3" />
        </div>

{{-- Title Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="title" value="Title" />
            <x-form.text-input name="title" :value="old('title', $slider?->title)" required placeholder="Title" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-3" />
        </div>

{{-- Text Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="text" value="Text" />
            <x-form.text-input name="text" :value="old('text', $slider?->text)" required placeholder="Text" />
            <x-form.input-error :messages="$errors->get('text')" class="pt-3" />
        </div>

{{-- Link Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="link" value="Link" />
            <x-form.text-input name="link" :value="old('link', $slider?->link)" required placeholder="Link" />
            <x-form.input-error :messages="$errors->get('link')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $slider?->status ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Slider' : 'Create Slider' }}
    </x-form.button>
</x-form.form>
