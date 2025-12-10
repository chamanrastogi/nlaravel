{{-- resources/views/components/backend/backend_component/{{ModelLower}}-form.blade.php --}}

<x-form.form
    :route="$isEdit ? route('{{ModelLower}}.update', $$ModelLower->id) : route('{{ModelLower}}.store')"
    :isEdit="$isEdit"
>

    {{-- Loop all form fields dynamically if you want (optional future feature) --}}
    {{-- @foreach($fields as $field) --}}
    {{-- dynamic components here --}}
    {{-- @endforeach --}}

    {{-- Example Header --}}
    <h4 class="mb-3 text-primary">{{ModelStudly}} Information</h4>

    {{-- Name --}}
    <div class="mb-3">
        <x-form.input-label for="name" value="Name" />
        <x-form.text-input
            name="name"
            :value="$isEdit ? $$ModelLower->name : ''"
            required
        />
        <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    {{-- Slug --}}
    <div class="mb-3">
        <x-form.input-label for="slug" value="Slug" />
        <x-form.text-input
            name="slug"
            :value="$isEdit ? $$ModelLower->slug : ''"
            placeholder="auto-generated or custom"
        />
        <x-form.input-error :messages="$errors->get('slug')" class="mt-2" />
    </div>

    {{-- Status --}}
    <div class="mb-3">
        <x-form.checkbox
            name="status"
            label="Active"
            :checked="$isEdit ? $$ModelLower->status : false"
        />
        <x-form.input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <x-form.input-label for="description" value="Description" />
        <x-form.textarea
            name="description"
            rows="3"
            placeholder="Optional description"
        >{!! $isEdit ? $$ModelLower->description : '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    {{-- Submit --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update {{ModelStudly}}' : 'Create {{ModelStudly}}' }}
    </x-form.button>

</x-form.form>
