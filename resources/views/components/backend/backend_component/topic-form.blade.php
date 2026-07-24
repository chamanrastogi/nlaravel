@props(['isEdit' => false, 'topic' => null, 'series' => []])

<x-form.form :route="$isEdit ? route('topics.update', $topic) : route('topics.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">


    @php
        if (!empty($topic?->image)) {
            $img = explode('.', $topic->image);
            $small_img = $img[0] . '_thumb.' . $img[1];
        } else {
            $small_img = '/upload/no_image.jpg';
        }
    @endphp
    <div class="row mb-2">
        <div class="col-sm-10">
            <x-form.input-label for="image" value="Image" />
            <x-form.text-input name="image" type="file" placeholder="Main Thumbnail" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
            <img src="" class="img-thumbnail img-fluid img-responsive w-10 my-3" id="mainThmb">
        </div>
        <div class="mt-3 col-sm-2">
            <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid img-responsive w-10">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-sm-6">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $topic?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>
        <div class="col-sm-6">
            <x-form.input-label for="series_id" value="Series" />
            <x-form.select name="category_id" :options="$series" :selected="$topic?->series_id ?? null" placeholder="Select Series" />
            <x-form.input-error :messages="$errors->get('series_id')" class="pt-3" />
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-6">
            <x-form.input-label for="started_at" value="Started Date" />
            <x-form.text-input name="started_at" :value="old(
                'started_at',
                isset($topic)
                    ? Carbon\Carbon::parse($topic->started_at)->format('d-m-Y')
                    : Carbon\Carbon::now()->format('d-m-Y'),
            )" id="started_at" required />
            <x-form.input-error :messages="$errors->get('started_at')" class="pt-3" />
        </div>
        <div class="col-6">
            <x-form.input-label for="timer" value="Timer" />
            <x-form.text-input name="timer" :value="old(
                'timer',
                isset($topic)
                    ? Carbon\Carbon::parse($topic->timer)->format('H:i')
                    : Carbon\Carbon::now()->format('H:i'),
            )" id="timer" placeholder="Timer" />
            <x-form.input-error :messages="$errors->get('timer')" class="pt-3" />
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-6">
            <x-form.input-label for="marks" value="Marks" />
            <x-form.text-input name="marks" :value="old('marks', $topic?->marks)" required placeholder="Marks" id="marks" />
            <x-form.input-error :messages="$errors->get('marks')" class="pt-3" />
        </div>
        <div class="col-6">
            <x-form.input-label for="neg_marks" value="Negative Marks" />
            <x-form.text-input type="number" name="neg_marks" :value="old('neg_marks', $topic?->neg_marks)" id="neg_marks"
                placeholder="Negative Marks" />
            <x-form.input-error :messages="$errors->get('neg_marks')" class="pt-3" />
        </div>
    </div>

    <x-form.checkbox name="calculator" label="Calculator" :checked="old('calculator', $topic?->calculator ?? 0) == 1" />

    <x-form.input-label for="text" value="Description" />
    <x-form.textarea name="text" :value="old('text', $topic?->text)" rows="4" id="editor" placeholder="Description" />
    <x-form.input-error :messages="$errors->get('text')" class="pt-3" />

    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>
</x-form.form>
