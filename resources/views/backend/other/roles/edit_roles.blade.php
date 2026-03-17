<x-main-layout>
    @section('title', breadcrumb())
    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('roles.index') }}">
            <h4 class="">All Roles</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
                            <div>
                                <h6 class="card-title fw-bold mb-1">Edit Role</h6>
                                <p class="text-muted mb-0">Keep role names clear and consistent so permission assignment stays easy to review.</p>
                            </div>
                            <a href="{{ route('admin.edit.roles', $roles->id) }}" class="btn btn-outline-primary">
                                Manage Permissions
                            </a>
                        </div>

                        <x-backend.backend_component.role-form :$roles :isEdit="true" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
