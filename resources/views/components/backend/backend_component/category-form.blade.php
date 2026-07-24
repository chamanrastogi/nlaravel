@props(['isEdit' => false, 'category' => null])
{{-- resources/views/components/backend/backend_component/admin-user-form.blade.php --}}
<x-form.form :route="$isEdit ? route('categories.update', $category->id) : route('categories.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit" enctype="multipart/form-data"
    class="forms-sample needs-validation" novalidate>

    {{-- Main fields --}}
    <div class="row">
        {{-- Name Input --}}
        <div class="col-lg-12 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $category?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>




    </div>

  {{-- Image Input --}}
        <div class="row mb-3">

            <div class="col-sm-10">
                <x-form.input-label for="image" value="Image" />
                <x-form.file-input name="image" onchange="mainThamUrl(this)"  />
                <x-form.input-error :messages="$errors->get('image')" />
                <img src="" id="mainThmb" class="img-thumbnail img-fluid my-3 w-10">
            </div>
            <div class="mt-3 col-sm-2">
                @php
                    $image =
                        isset($category) && !empty($category->image)
                            ? preg_replace('/\.(?=[^.]*$)/', '_thumb.', $category->image)
                            : 'upload/no_image.jpg';
                @endphp
                <img src="{{ asset($image) }}" class="img-thumbnail img-fluid w-10">
            </div>

        </div>
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Category' : 'Create Category' }}
    </x-form.button>
</x-form.form>
