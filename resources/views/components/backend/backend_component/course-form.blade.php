@props(['isEdit' => false, 'course' => null, 'categoies_list' => []])

<x-form.form :route="$isEdit ? route('courses.update', $course) : route('courses.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">
    <div class="row">
        {{-- Auto-generated form fields --}}
        {{-- Category Id Input --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="category_id" value="Category" />
            <x-form.select name="category_id" :options="$categoies_list" :selected="$course?->category_id ?? null" placeholder="Select Category" />
            <x-form.input-error :messages="$errors->get('category_id')" class="pt-3" />
        </div>


        {{-- Name Input --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $course?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

    </div>
   {{-- Image Upload --}}
    @php
        $small_img = !empty($course->image)
            ? explode('.', $course->image)[0] . '_thumb.' . explode('.', $course->image)[1]
            : '/upload/no_image.jpg';
    @endphp

    <div class="row">
        <div class="col-sm-10">
            <x-form.input-label for="image" value="Image" />
            <x-form.file-input name="image" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('image')" class="mt-2" />
            <img src="" class="img-thumbnail img-fluid w-10 my-3" id="mainThmb" />
        </div>
        <div class="col-sm-2 mt-3">
            <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid w-10" />
        </div>
    </div>
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Course' : 'Create Course' }}
    </x-form.button>
</x-form.form>
