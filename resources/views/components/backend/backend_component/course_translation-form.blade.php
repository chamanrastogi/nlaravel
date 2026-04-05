@props(['isEdit' => false, 'course_translation' => null])

<x-form.form
    :route="$isEdit ? route('course_translations.update', $course_translation) : route('course_translations.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Course Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="course_id" value="Course Id" />
            <x-form.text-input name="course_id" :value="old('course_id', $course_translation?->course_id)" required placeholder="Course Id" />
            <x-form.input-error :messages="$errors->get('course_id')" class="pt-3" />
        </div>

{{-- Locale Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="locale" value="Locale" />
            <x-form.text-input name="locale" :value="old('locale', $course_translation?->locale)" required placeholder="Locale" />
            <x-form.input-error :messages="$errors->get('locale')" class="pt-3" />
        </div>

{{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $course_translation?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

{{-- Description Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="description" value="Description" />
            <x-form.textarea name="description" rows="3" placeholder="Description" :value="old('description', $course_translation?->description)" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update CourseTranslation' : 'Create CourseTranslation' }}
    </x-form.button>
</x-form.form>
