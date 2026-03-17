<x-main-layout>
    @section('title', breadcrumb())

    @php
        $assignedPermissionIds = $role->permissions->pluck('id')->all();
    @endphp

    @section('style')
        <style>
            .permission-group {
                margin-bottom: 0.75rem;
                border: 1px solid #e9ecef;
                border-radius: 6px;
                padding: 0.5rem;
                background: #fff;
            }
            .permission-group h5 {
                margin-bottom: 0.5rem;
                padding-bottom: 0.25rem;
                border-bottom: 1px solid #eef0f2;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 0.95rem;
                margin: 0;
            }
            .permission-checkbox {
                margin-bottom: 0.25rem;
            }
            .permission-checkbox.is-selected {
                background: #f8fafc;
                border-radius: 6px;
                padding: 0.25rem 0.5rem;
            }
            .group-count {
                font-size: 0.85rem;
                color: #6b7280;
                margin-left: auto;
            }
            .permission-checkbox .form-check-label {
                font-size: 0.9rem;
                margin-bottom: 0;
            }
            .form-check-group {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem 0.75rem;
                align-items: flex-start;
            }
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.8rem;
            }
        </style>
    @stop

    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title">Edit Role Permissions</h4>
                                <p class="text-muted">Update permissions for role: <strong>{{ $role->name }}</strong></p>
                            </div>
                            <div>
                                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-outline-secondary me-2">Edit Role</a>
                                <a href="{{ route('all.roles.permission') }}" class="btn btn-outline-primary">Back to Roles</a>
                            </div>
                        </div>

                        <x-form.form :route="route('admin.roles.update', $role->id)" method="patch" class="forms-sample" id="role-permission-form">
                            <div class="mb-4">
                                <div class="d-flex gap-2 mb-3">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="select-all">Select All</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-all">Clear All</button>
                                </div>
                            </div>

                            <x-form.input-error :messages="$errors->get('permission')" class="mb-3" />
                            <x-form.input-error :messages="$errors->get('permission.*')" class="mb-3" />

                            <div class="row">
                                @foreach ($permission_groups as $group)
                                    @php
                                        $groupSlug = \Illuminate\Support\Str::slug($group->group_name);
                                        $groupPermissions = $group->permissions;
                                        $allChecked = $groupPermissions->every(fn($p) => in_array($p->id, $assignedPermissionIds));
                                        $selectedCount = $groupPermissions->whereIn('id', $assignedPermissionIds)->count();
                                    @endphp
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12" data-group-card="{{ $groupSlug }}">
                                        <div class="permission-group">
                                        <h5>
                                            <input
                                                type="checkbox"
                                                class="form-check-input group-toggle-checkbox"
                                                id="group-toggle-{{ $groupSlug }}"
                                                data-group="{{ $groupSlug }}"
                                                @if($allChecked) checked @endif
                                            >
                                            <label class="form-check-label fw-bold mb-0" for="group-toggle-{{ $groupSlug }}">
                                                {{ \Illuminate\Support\Str::headline($group->group_name) }}
                                            </label>
                                            <span class="group-count" data-group-count="{{ $groupSlug }}">{{ $selectedCount }} / {{ $groupPermissions->count() }}</span>
                                        </h5>
                                        <div class="form-check-group p-3">
                                            @foreach ($groupPermissions as $permission)
                                                @php $isChecked = in_array($permission->id, $assignedPermissionIds); @endphp
                                                <div class="form-check permission-checkbox d-flex align-items-center gap-2 {{ $isChecked ? 'is-selected' : '' }}" data-permission-wrapper data-permission-id="{{ $permission->id }}" data-group="{{ $groupSlug }}">
                                                    <input
                                                        type="checkbox"
                                                        name="permission[]"
                                                        id="permission_{{ $permission->id }}"
                                                        value="{{ $permission->id }}"
                                                        class="form-check-input permission-checkbox-input"
                                                        data-group="{{ $groupSlug }}"
                                                        @checked($isChecked)
                                                    >
                                                    <label class="form-check-label small mb-0" for="permission_{{ $permission->id }}">
                                                        {{ \Illuminate\Support\Str::headline($permission->name) }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="footer-actions">
                                <x-form.button class="btn-lg">💾 Save Permissions</x-form.button>
                                <a href="{{ route('all.roles.permission') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                            </div>
                        </x-form.form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const selectAllBtn = document.getElementById('select-all');
                const clearAllBtn = document.getElementById('clear-all');
                const checkboxes = document.querySelectorAll('.permission-checkbox-input');
                const groupToggles = document.querySelectorAll('.group-toggle-checkbox');

                // Function to update group toggle state
                function updateGroupToggle(groupSlug) {
                    const groupCheckboxes = document.querySelectorAll(`.permission-checkbox-input[data-group="${groupSlug}"]`);
                    const groupToggle = document.getElementById(`group-toggle-${groupSlug}`);

                    if (!groupToggle || groupCheckboxes.length === 0) return;

                    const checkedCount = Array.from(groupCheckboxes).filter(cb => cb.checked).length;
                    const totalCount = groupCheckboxes.length;

                    groupToggle.checked = checkedCount === totalCount;
                    groupToggle.indeterminate = checkedCount > 0 && checkedCount < totalCount;
                }

                // Function to toggle all checkboxes in a group
                function toggleGroup(groupSlug, checked) {
                    const groupCheckboxes = document.querySelectorAll(`.permission-checkbox-input[data-group="${groupSlug}"]`);
                    groupCheckboxes.forEach(checkbox => {
                        checkbox.checked = checked;
                    });
                    updateGroupToggle(groupSlug);
                }

                // Select All button
                selectAllBtn.addEventListener('click', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = true;
                    });
                    groupToggles.forEach(toggle => {
                        const groupSlug = toggle.dataset.group;
                        updateGroupToggle(groupSlug);
                    });
                });

                // Clear All button
                clearAllBtn.addEventListener('click', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = false;
                    });
                    groupToggles.forEach(toggle => {
                        toggle.indeterminate = false;
                        toggle.checked = false;
                    });
                });

                // Group toggle checkboxes
                groupToggles.forEach(toggle => {
                    toggle.addEventListener('change', function() {
                        const groupSlug = this.dataset.group;
                        toggleGroup(groupSlug, this.checked);
                        this.indeterminate = false;
                    });
                });

                // Individual permission checkboxes
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const groupSlug = this.dataset.group;
                        // toggle visual state on wrapper
                        const wrapper = document.querySelector(`[data-permission-wrapper][data-permission-id="${this.value}"]`);
                        if (wrapper) {
                            wrapper.classList.toggle('is-selected', this.checked);
                        }
                        updateGroupToggle(groupSlug);
                        updateGroupCount(groupSlug);
                    });
                });

                // Initialize group toggle states
                groupToggles.forEach(toggle => {
                    const groupSlug = toggle.dataset.group;
                    updateGroupToggle(groupSlug);
                    updateGroupCount(groupSlug);
                });

                function updateGroupCount(groupSlug) {
                    const groupCheckboxes = document.querySelectorAll(`.permission-checkbox-input[data-group="${groupSlug}"]`);
                    const countEl = document.querySelector(`[data-group-count="${groupSlug}"]`);
                    if (! countEl) return;
                    const checkedCount = Array.from(groupCheckboxes).filter(cb => cb.checked).length;
                    countEl.textContent = `${checkedCount} / ${groupCheckboxes.length}`;
                }
            });
        </script>
    @stop
</x-main-layout>
