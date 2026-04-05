@props(['isEdit' => false, 'user_answer' => null])

<x-form.form
    :route="$isEdit ? route('user_answers.update', $user_answer) : route('user_answers.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- User Attempt Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="user_attempt_id" value="User Attempt Id" />
            <x-form.text-input name="user_attempt_id" :value="old('user_attempt_id', $user_answer?->user_attempt_id)" required placeholder="User Attempt Id" />
            <x-form.input-error :messages="$errors->get('user_attempt_id')" class="pt-3" />
        </div>

{{-- Question Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="question_id" value="Question Id" />
            <x-form.text-input name="question_id" :value="old('question_id', $user_answer?->question_id)" required placeholder="Question Id" />
            <x-form.input-error :messages="$errors->get('question_id')" class="pt-3" />
        </div>

{{-- Selected Option Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="selected_option" value="Selected Option" />
            <x-form.text-input name="selected_option" :value="old('selected_option', $user_answer?->selected_option)" placeholder="Selected Option" />
            <x-form.input-error :messages="$errors->get('selected_option')" class="pt-3" />
        </div>

{{-- Is Correct Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="is_correct" value="Is Correct" />
            <x-form.checkbox name="is_correct" label="Is Correct" :checked="old('is_correct', $user_answer?->is_correct ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('is_correct')" class="pt-3" />
        </div>

{{-- Is Skipped Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="is_skipped" value="Is Skipped" />
            <x-form.checkbox name="is_skipped" label="Is Skipped" :checked="old('is_skipped', $user_answer?->is_skipped ?? 0) == 1" />
            <x-form.input-error :messages="$errors->get('is_skipped')" class="pt-3" />
        </div>

{{-- Marks Awarded Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="marks_awarded" value="Marks Awarded" />
            <x-form.text-input name="marks_awarded" :value="old('marks_awarded', $user_answer?->marks_awarded)" required placeholder="Marks Awarded" />
            <x-form.input-error :messages="$errors->get('marks_awarded')" class="pt-3" />
        </div>

{{-- Answered At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="answered_at" value="Answered At" />
            <x-form.text-input name="answered_at" :value="old('answered_at', $user_answer?->answered_at)" required placeholder="Answered At" />
            <x-form.input-error :messages="$errors->get('answered_at')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update UserAnswer' : 'Create UserAnswer' }}
    </x-form.button>
</x-form.form>
