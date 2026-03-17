{{-- resources/views/components/backend/backend_component/role-form.blade.php --}}

<x-form.form :route="$isEdit ? route('roles.update', $roles->id) : route('roles.store')"
    method="{{ $isEdit ? 'patch' : 'post' }}"
    :isEdit="$isEdit"
    class="forms-sample needs-validation"
    novalidate="novalidate">

    <div class="row g-3 align-items-stretch">
        <div class="col-lg-8">
            <div class="mb-3">
                <x-form.input-label for="name" value="Role Name" />
                <x-form.text-input name="name" :value="$roles->name ?? null" placeholder="Enter a clear role name" />
                <div class="form-text">Use a simple name such as Manager, HR, or SuperAdmin so access is easy to understand.</div>
                <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
            </div>
        </div>

        <div class="col-lg-4">
            <div class="border rounded-3 p-3 bg-light-subtle h-100">
                <h6 class="fw-bold mb-2">{{ $isEdit ? 'Updating Existing Role' : 'Creating New Role' }}</h6>
                <p class="text-muted mb-0">
                    {{ $isEdit ? 'Rename the role here, then update grouped permissions from the role-permission setup page.' : 'Create the role first, then assign grouped permissions from the role-permission setup page.' }}
                </p>
            </div>
        </div>
    </div>

    <x-form.button>{{ $isEdit ? 'Update' : 'Submit' }}</x-form.button>
</x-form.form>
