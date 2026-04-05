@props(['isEdit' => false, 'topic_translation' => null])

<x-form.form
    :route="$isEdit ? route('topic_translations.update', $topic_translation) : route('topic_translations.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    {{-- Auto-generated form fields --}}
    {{-- Topic Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="topic_id" value="Topic Id" />
            <x-form.text-input name="topic_id" :value="old('topic_id', $topic_translation?->topic_id)" required placeholder="Topic Id" />
            <x-form.input-error :messages="$errors->get('topic_id')" class="pt-3" />
        </div>

{{-- Locale Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="locale" value="Locale" />
            <x-form.text-input name="locale" :value="old('locale', $topic_translation?->locale)" required placeholder="Locale" />
            <x-form.input-error :messages="$errors->get('locale')" class="pt-3" />
        </div>

{{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $topic_translation?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>

{{-- Instructions Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="instructions" value="Instructions" />
            <x-form.textarea name="instructions" rows="3" placeholder="Instructions" :value="old('instructions', $topic_translation?->instructions)" />
            <x-form.input-error :messages="$errors->get('instructions')" class="pt-3" />
        </div>



    <x-form.button type="submit">
        {{ $isEdit ? 'Update TopicTranslation' : 'Create TopicTranslation' }}
    </x-form.button>
</x-form.form>
