@props(['isEdit' => false, 'question_import_log' => null])

<x-form.form
    :route="$isEdit ? route('question_import_logs.update', $question_import_log) : route('question_import_logs.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- User Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="user_id" value="User Id" />
            <x-form.text-input name="user_id" :value="old('user_id', $question_import_log?->user_id)" required placeholder="User Id" />
            <x-form.input-error :messages="$errors->get('user_id')" class="pt-3" />
        </div>

{{-- File Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="file_name" value="File Name" />
            <x-form.text-input name="file_name" :value="old('file_name', $question_import_log?->file_name)" required placeholder="File Name" />
            <x-form.input-error :messages="$errors->get('file_name')" class="pt-3" />
        </div>

{{-- Total Rows Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="total_rows" value="Total Rows" />
            <x-form.text-input name="total_rows" :value="old('total_rows', $question_import_log?->total_rows)" required placeholder="Total Rows" />
            <x-form.input-error :messages="$errors->get('total_rows')" class="pt-3" />
        </div>

{{-- Success Count Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="success_count" value="Success Count" />
            <x-form.text-input name="success_count" :value="old('success_count', $question_import_log?->success_count)" required placeholder="Success Count" />
            <x-form.input-error :messages="$errors->get('success_count')" class="pt-3" />
        </div>

{{-- Error Count Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="error_count" value="Error Count" />
            <x-form.text-input name="error_count" :value="old('error_count', $question_import_log?->error_count)" required placeholder="Error Count" />
            <x-form.input-error :messages="$errors->get('error_count')" class="pt-3" />
        </div>

{{-- Errors Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="errors" value="Errors" />
            <x-form.textarea name="errors" rows="3" placeholder="Errors" :value="old('errors', $question_import_log?->errors)" />
            <x-form.input-error :messages="$errors->get('errors')" class="pt-3" />
        </div>

{{-- Status Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.text-input name="status" :value="old('status', $question_import_log?->status)" required placeholder="Status" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update QuestionImportLog' : 'Create QuestionImportLog' }}
    </x-form.button>
</x-form.form>
