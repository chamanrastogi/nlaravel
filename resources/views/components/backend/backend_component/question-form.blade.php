@props(['isEdit' => false, 'question' => null])

<x-form.form
    :route="$isEdit ? route('questions.update', $question) : route('questions.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Topic Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="topic_id" value="Topic Id" />
            <x-form.text-input name="topic_id" :value="old('topic_id', $question?->topic_id)" required placeholder="Topic Id" />
            <x-form.input-error :messages="$errors->get('topic_id')" class="pt-3" />
        </div>

{{-- Que Type Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="que_type_id" value="Que Type Id" />
            <x-form.text-input name="que_type_id" :value="old('que_type_id', $question?->que_type_id)" required placeholder="Que Type Id" />
            <x-form.input-error :messages="$errors->get('que_type_id')" class="pt-3" />
        </div>

{{-- Image Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="image" value="Image" />
            <x-form.text-input name="image" :value="old('image', $question?->image)" placeholder="Image" />
            <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
        </div>

{{-- Marks Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="marks" value="Marks" />
            <x-form.text-input name="marks" :value="old('marks', $question?->marks)" required placeholder="Marks" />
            <x-form.input-error :messages="$errors->get('marks')" class="pt-3" />
        </div>

{{-- Negative Marks Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="negative_marks" value="Negative Marks" />
            <x-form.text-input name="negative_marks" :value="old('negative_marks', $question?->negative_marks)" required placeholder="Negative Marks" />
            <x-form.input-error :messages="$errors->get('negative_marks')" class="pt-3" />
        </div>

{{-- Correct Option Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="correct_option" value="Correct Option" />
            <x-form.text-input name="correct_option" :value="old('correct_option', $question?->correct_option)" placeholder="Correct Option" />
            <x-form.input-error :messages="$errors->get('correct_option')" class="pt-3" />
        </div>

{{-- Shuffle Options Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="shuffle_options" value="Shuffle Options" />
            <x-form.checkbox name="shuffle_options" label="Shuffle Options" :checked="old('shuffle_options', $question?->shuffle_options ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('shuffle_options')" class="pt-3" />
        </div>

{{-- Difficulty Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="difficulty" value="Difficulty" />
            <x-form.text-input name="difficulty" :value="old('difficulty', $question?->difficulty)" placeholder="Difficulty" />
            <x-form.input-error :messages="$errors->get('difficulty')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $question?->status ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Question' : 'Create Question' }}
    </x-form.button>
</x-form.form>
