@props(['isEdit' => false, 'question_translation' => null])

<x-form.form
    :route="$isEdit ? route('question_translations.update', $question_translation) : route('question_translations.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Question Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="question_id" value="Question Id" />
            <x-form.text-input name="question_id" :value="old('question_id', $question_translation?->question_id)" required placeholder="Question Id" />
            <x-form.input-error :messages="$errors->get('question_id')" class="pt-3" />
        </div>

{{-- Locale Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="locale" value="Locale" />
            <x-form.text-input name="locale" :value="old('locale', $question_translation?->locale)" required placeholder="Locale" />
            <x-form.input-error :messages="$errors->get('locale')" class="pt-3" />
        </div>

{{-- Question Text Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="question_text" value="Question Text" />
            <x-form.textarea name="question_text" rows="3" placeholder="Question Text" :value="old('question_text', $question_translation?->question_text)" required />
            <x-form.input-error :messages="$errors->get('question_text')" class="pt-3" />
        </div>

{{-- Option 1 Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="option_1" value="Option 1" />
            <x-form.textarea name="option_1" rows="3" placeholder="Option 1" :value="old('option_1', $question_translation?->option_1)" />
            <x-form.input-error :messages="$errors->get('option_1')" class="pt-3" />
        </div>

{{-- Option 2 Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="option_2" value="Option 2" />
            <x-form.textarea name="option_2" rows="3" placeholder="Option 2" :value="old('option_2', $question_translation?->option_2)" />
            <x-form.input-error :messages="$errors->get('option_2')" class="pt-3" />
        </div>

{{-- Option 3 Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="option_3" value="Option 3" />
            <x-form.textarea name="option_3" rows="3" placeholder="Option 3" :value="old('option_3', $question_translation?->option_3)" />
            <x-form.input-error :messages="$errors->get('option_3')" class="pt-3" />
        </div>

{{-- Option 4 Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="option_4" value="Option 4" />
            <x-form.textarea name="option_4" rows="3" placeholder="Option 4" :value="old('option_4', $question_translation?->option_4)" />
            <x-form.input-error :messages="$errors->get('option_4')" class="pt-3" />
        </div>

{{-- Option 5 Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="option_5" value="Option 5" />
            <x-form.textarea name="option_5" rows="3" placeholder="Option 5" :value="old('option_5', $question_translation?->option_5)" />
            <x-form.input-error :messages="$errors->get('option_5')" class="pt-3" />
        </div>

{{-- Solution Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="solution" value="Solution" />
            <x-form.textarea name="solution" rows="3" placeholder="Solution" :value="old('solution', $question_translation?->solution)" />
            <x-form.input-error :messages="$errors->get('solution')" class="pt-3" />
        </div>

{{-- Hint Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="hint" value="Hint" />
            <x-form.textarea name="hint" rows="3" placeholder="Hint" :value="old('hint', $question_translation?->hint)" />
            <x-form.input-error :messages="$errors->get('hint')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update QuestionTranslation' : 'Create QuestionTranslation' }}
    </x-form.button>
</x-form.form>
