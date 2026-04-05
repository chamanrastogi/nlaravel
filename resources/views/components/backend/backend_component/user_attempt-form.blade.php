@props(['isEdit' => false, 'user_attempt' => null])

<x-form.form
    :route="$isEdit ? route('user_attempts.update', $user_attempt) : route('user_attempts.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- User Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="user_id" value="User Id" />
            <x-form.text-input name="user_id" :value="old('user_id', $user_attempt?->user_id)" required placeholder="User Id" />
            <x-form.input-error :messages="$errors->get('user_id')" class="pt-3" />
        </div>

{{-- Topic Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="topic_id" value="Topic Id" />
            <x-form.text-input name="topic_id" :value="old('topic_id', $user_attempt?->topic_id)" required placeholder="Topic Id" />
            <x-form.input-error :messages="$errors->get('topic_id')" class="pt-3" />
        </div>

{{-- Started At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="started_at" value="Started At" />
            <x-form.text-input name="started_at" :value="old('started_at', $user_attempt?->started_at)" required placeholder="Started At" />
            <x-form.input-error :messages="$errors->get('started_at')" class="pt-3" />
        </div>

{{-- Submitted At Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="submitted_at" value="Submitted At" />
            <x-form.text-input name="submitted_at" :value="old('submitted_at', $user_attempt?->submitted_at)" placeholder="Submitted At" />
            <x-form.input-error :messages="$errors->get('submitted_at')" class="pt-3" />
        </div>

{{-- Time Taken Seconds Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="time_taken_seconds" value="Time Taken Seconds" />
            <x-form.text-input name="time_taken_seconds" :value="old('time_taken_seconds', $user_attempt?->time_taken_seconds)" required placeholder="Time Taken Seconds" />
            <x-form.input-error :messages="$errors->get('time_taken_seconds')" class="pt-3" />
        </div>

{{-- Total Questions Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="total_questions" value="Total Questions" />
            <x-form.text-input name="total_questions" :value="old('total_questions', $user_attempt?->total_questions)" required placeholder="Total Questions" />
            <x-form.input-error :messages="$errors->get('total_questions')" class="pt-3" />
        </div>

{{-- Attempted Questions Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="attempted_questions" value="Attempted Questions" />
            <x-form.text-input name="attempted_questions" :value="old('attempted_questions', $user_attempt?->attempted_questions)" required placeholder="Attempted Questions" />
            <x-form.input-error :messages="$errors->get('attempted_questions')" class="pt-3" />
        </div>

{{-- Correct Answers Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="correct_answers" value="Correct Answers" />
            <x-form.text-input name="correct_answers" :value="old('correct_answers', $user_attempt?->correct_answers)" required placeholder="Correct Answers" />
            <x-form.input-error :messages="$errors->get('correct_answers')" class="pt-3" />
        </div>

{{-- Wrong Answers Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="wrong_answers" value="Wrong Answers" />
            <x-form.text-input name="wrong_answers" :value="old('wrong_answers', $user_attempt?->wrong_answers)" required placeholder="Wrong Answers" />
            <x-form.input-error :messages="$errors->get('wrong_answers')" class="pt-3" />
        </div>

{{-- Skipped Answers Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="skipped_answers" value="Skipped Answers" />
            <x-form.text-input name="skipped_answers" :value="old('skipped_answers', $user_attempt?->skipped_answers)" required placeholder="Skipped Answers" />
            <x-form.input-error :messages="$errors->get('skipped_answers')" class="pt-3" />
        </div>

{{-- Total Marks Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="total_marks" value="Total Marks" />
            <x-form.text-input name="total_marks" :value="old('total_marks', $user_attempt?->total_marks)" required placeholder="Total Marks" />
            <x-form.input-error :messages="$errors->get('total_marks')" class="pt-3" />
        </div>

{{-- Obtained Marks Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="obtained_marks" value="Obtained Marks" />
            <x-form.text-input name="obtained_marks" :value="old('obtained_marks', $user_attempt?->obtained_marks)" required placeholder="Obtained Marks" />
            <x-form.input-error :messages="$errors->get('obtained_marks')" class="pt-3" />
        </div>

{{-- Percentage Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="percentage" value="Percentage" />
            <x-form.text-input name="percentage" :value="old('percentage', $user_attempt?->percentage)" required placeholder="Percentage" />
            <x-form.input-error :messages="$errors->get('percentage')" class="pt-3" />
        </div>

{{-- Result Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="result_status" value="Result Status" />
            <x-form.text-input name="result_status" :value="old('result_status', $user_attempt?->result_status)" required placeholder="Result Status" />
            <x-form.input-error :messages="$errors->get('result_status')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.text-input name="status" :value="old('status', $user_attempt?->status)" required placeholder="Status" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update UserAttempt' : 'Create UserAttempt' }}
    </x-form.button>
</x-form.form>
