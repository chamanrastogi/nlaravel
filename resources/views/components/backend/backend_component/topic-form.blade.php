@props(['isEdit' => false, 'topic' => null])

<x-form.form
    :route="$isEdit ? route('topics.update', $topic) : route('topics.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Series Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="series_id" value="Series Id" />
            <x-form.text-input name="series_id" :value="old('series_id', $topic?->series_id)" required placeholder="Series Id" />
            <x-form.input-error :messages="$errors->get('series_id')" class="pt-3" />
        </div>

{{-- Slug Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="slug" value="Slug" />
            <x-form.text-input name="slug" :value="old('slug', $topic?->slug)" required placeholder="Slug" />
            <x-form.input-error :messages="$errors->get('slug')" class="pt-3" />
        </div>

{{-- Duration Minutes Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="duration_minutes" value="Duration Minutes" />
            <x-form.text-input name="duration_minutes" :value="old('duration_minutes', $topic?->duration_minutes)" required placeholder="Duration Minutes" />
            <x-form.input-error :messages="$errors->get('duration_minutes')" class="pt-3" />
        </div>

{{-- Starts At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="starts_at" value="Starts At" />
            <x-form.text-input name="starts_at" :value="old('starts_at', $topic?->starts_at)" placeholder="Starts At" />
            <x-form.input-error :messages="$errors->get('starts_at')" class="pt-3" />
        </div>

{{-- Ends At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="ends_at" value="Ends At" />
            <x-form.text-input name="ends_at" :value="old('ends_at', $topic?->ends_at)" placeholder="Ends At" />
            <x-form.input-error :messages="$errors->get('ends_at')" class="pt-3" />
        </div>

{{-- Passing Marks Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="passing_marks" value="Passing Marks" />
            <x-form.text-input name="passing_marks" :value="old('passing_marks', $topic?->passing_marks)" placeholder="Passing Marks" />
            <x-form.input-error :messages="$errors->get('passing_marks')" class="pt-3" />
        </div>

{{-- Total Questions Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="total_questions" value="Total Questions" />
            <x-form.text-input name="total_questions" :value="old('total_questions', $topic?->total_questions)" placeholder="Total Questions" />
            <x-form.input-error :messages="$errors->get('total_questions')" class="pt-3" />
        </div>

{{-- Calculator Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="calculator" value="Calculator" />
            <x-form.checkbox name="calculator" label="Calculator" :checked="old('calculator', $topic?->calculator ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('calculator')" class="pt-3" />
        </div>

{{-- Show Result Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="show_result" value="Show Result" />
            <x-form.checkbox name="show_result" label="Show Result" :checked="old('show_result', $topic?->show_result ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('show_result')" class="pt-3" />
        </div>

{{-- Show Solution Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="show_solution" value="Show Solution" />
            <x-form.checkbox name="show_solution" label="Show Solution" :checked="old('show_solution', $topic?->show_solution ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('show_solution')" class="pt-3" />
        </div>

{{-- Shuffle Questions Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="shuffle_questions" value="Shuffle Questions" />
            <x-form.checkbox name="shuffle_questions" label="Shuffle Questions" :checked="old('shuffle_questions', $topic?->shuffle_questions ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('shuffle_questions')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.checkbox name="status" label="Status" :checked="old('status', $topic?->status ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update Topic' : 'Create Topic' }}
    </x-form.button>
</x-form.form>
