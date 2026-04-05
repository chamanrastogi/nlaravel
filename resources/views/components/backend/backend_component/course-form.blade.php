@props(['isEdit' => false, 'course' => null])

<x-form.form
    :route="$isEdit ? route('courses.update', $course) : route('courses.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Category Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="category_id" value="Category Id" />
            <x-form.text-input name="category_id" :value="old('category_id', $course?->category_id)" required placeholder="Category Id" />
            <x-form.input-error :messages="$errors->get('category_id')" class="pt-3" />
        </div>

{{-- Slug Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="slug" value="Slug" />
            <x-form.text-input name="slug" :value="old('slug', $course?->slug)" required placeholder="Slug" />
            <x-form.input-error :messages="$errors->get('slug')" class="pt-3" />
        </div>

{{-- Image Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="image" value="Image" />
            <x-form.text-input name="image" :value="old('image', $course?->image)" placeholder="Image" />
            <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $course?->status ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Course' : 'Create Course' }}
    </x-form.button>
</x-form.form>
