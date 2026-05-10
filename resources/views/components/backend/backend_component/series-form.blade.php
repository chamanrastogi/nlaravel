@props(['isEdit' => false, 'series' => null, 'categories' => [], 'courses' => []])

<x-form.form :route="$isEdit ? route('series.update', $series) : route('series.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">
    <div class="row mb-2">
        <div class="col-6">
            <div class="mb-3">
                <x-form.input-label for="category_id" value="Category" />
                <x-form.select name="category_id"  id="cats" :options="$categories" :selected="$series?->course?->category?->id ?? null" placeholder="Select Category" />
                <x-form.input-error :messages="$errors->get('category_id')" class="pt-3" />
            </div>
        </div>
        <div class="col-6">
            <div class="mb-3">
                <x-form.input-label for="course_id" value="Course Name" />
                <x-form.select name="course_id" id="course"  :options="$series? $courses : []" :selected="$series?->course_id ?? null" placeholder="Select Cources" />
                <x-form.input-error :messages="$errors->get('course_id')" class="pt-3" />
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-6">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $series?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>
        <div class="col-6">
            <x-form.input-label for="price" value="Price" />
            <x-form.text-input  name="price" :value="old('price', $series?->price)" required placeholder="Price" />
            <x-form.input-error :messages="$errors->get('price')" class="pt-3" />
        </div>
    </div>

   <div class="row mb-2">
        <div class="col-6">
            <x-form.input-label for="start" value="Start Date" />
            <x-form.text-input name="start" :value="old('start', isset($series) ? Carbon\Carbon::parse($series->start)->format('d-m-Y') : Carbon\Carbon::now()->format('d-m-Y'))" id="datestart" required placeholder="Start date" />
            <x-form.input-error :messages="$errors->get('start')" class="pt-3" />
        </div>
        <div class="col-6">
            <x-form.input-label for="end" value="End Date" />
            <x-form.text-input name="end" :value="old('end', isset($series) ? Carbon\Carbon::parse($series->end)->format('d-m-Y') : Carbon\Carbon::now()->format('d-m-Y'))" id="dateend" required placeholder="End date" />
            <x-form.input-error :messages="$errors->get('end')" class="pt-3" />
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-12">
            <x-form.input-label for="text" value="Description" />
            <x-form.textarea name="text" :value="old('text', $series?->text)" rows="2" placeholder="Short Description" />
            <x-form.input-error :messages="$errors->get('text')" class="pt-3" />
        </div>
    </div>
    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>
</x-form.form>
