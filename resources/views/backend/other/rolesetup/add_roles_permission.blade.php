<x-main-layout>
    @section('title', breadcrumb())

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

    <style type="text/css">
        .form-check-label {
            text-transform: capitalize;
        }
        .permission-group {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #fff;
        }
        .permission-group h5 {
            margin: 0 0 0.75rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 600;
        }
        .group-count {
            margin-left: auto;
            font-size: 0.85rem;
            color: #6b7280;
        }
        .permission-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .permission-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.6rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #eef2ff;
            color: #0f172a;
            font-size: 0.9rem;
        }
        .permission-badge input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin: 0;
        }
        .permission-badge.is-selected {
            background: #eef2ff;
            border-color: #c7d2fe;
            box-shadow: 0 1px 0 rgba(15, 23, 42, 0.03);
        }
    </style>

    <div class="page-content">


        <div class="row profile-body">
            <!-- left wrapper start -->

            <!-- left wrapper end -->
            <!-- middle wrapper start -->
            <div class="col-md-12 col-xl-12 middle-wrapper">
                <div class="row">
                    <div class="card">
                        <div class="card-body">

                            <h6 class="card-title fw-bold">Add Roles in Permission</h6>
                            <x-form.form :route="route('role.permission.store')" method="post" class="forms-sample" id="myForm">
                                <div class="form-group mb-3">
                                    <x-form.input-label for="exampleFormControlSelect1" value="Roles Name" />
                                    <select name="role_id" id="exampleFormControlSelect1" class="form-select">
                                        <option value="">-- Select Role --</option>
                                        @foreach($roles as $id => $name)
                                            <option value="{{ $id }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-check mb-2">
                                    <input type="checkbox" id="checkDefaultmain" class="form-check-input" />
                                    <x-form.input-label for="checkDefaultmain" value="Permission All" />
                                </div>

                                <hr>

                                @foreach ($permission_groups as $group)
                                    @php
                                        $groupSlug = \Illuminate\Support\Str::slug($group->group_name);
                                        $permissions = App\Models\User::getpermissionByGroupName($group->group_name);
                                        $oldPermissions = old('permission', []);
                                        $selectedCount = count(array_intersect($permissions->pluck('id')->toArray(), is_array($oldPermissions) ? $oldPermissions : []));
                                        $allChecked = $permissions->every(fn($p) => in_array($p->id, is_array($oldPermissions) ? $oldPermissions : []));
                                    @endphp

                                    <div class="permission-group">
                                        <h5>
                                            <div class="form-check">
                                                <input
                                                    type="checkbox"
                                                    id="group_{{ $groupSlug }}"
                                                    class="form-check-input group-toggle"
                                                    data-group="{{ $groupSlug }}"
                                                    @if($allChecked) checked @endif
                                                />
                                            </div>
                                            <span>{{ $group->group_name }}</span>
                                            <span class="group-count" id="count_{{ $groupSlug }}">{{ $selectedCount }}/{{ $permissions->count() }}</span>
                                        </h5>

                                        <div class="permission-badges">
                                            @foreach ($permissions as $permission)
                                                @php $isChecked = in_array($permission->id, is_array($oldPermissions) ? $oldPermissions : []); @endphp
                                                <label for="permission_{{ $permission->id }}" class="permission-badge @if($isChecked) is-selected @endif">
                                                    <input
                                                        type="checkbox"
                                                        name="permission[]"
                                                        id="permission_{{ $permission->id }}"
                                                        value="{{ $permission->id }}"
                                                        class="permission-checkbox"
                                                        data-group="{{ $groupSlug }}"
                                                        @if($isChecked) checked @endif
                                                    />
                                                    <span>{{ $permission->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                <x-form.button>Submit</x-form.button>
                            </x-form.form>



                        </div>
                    </div>




                </div>
            </div>
            <!-- middle wrapper end -->
            <!-- right wrapper start -->

            <!-- right wrapper end -->
        </div>

    </div>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const master = document.getElementById('checkDefaultmain');
            const groupToggles = document.querySelectorAll('.group-toggle');
            const permissionInputs = document.querySelectorAll('.permission-checkbox');

            master?.addEventListener('change', function() {
                const checked = this.checked;
                // toggle group toggles and permission checkboxes
                document.querySelectorAll('.group-toggle').forEach(cb => cb.checked = checked);
                document.querySelectorAll('.permission-checkbox').forEach(cb => {
                    cb.checked = checked;
                    // update badge visual
                    const label = cb.closest('label.permission-badge');
                    if (label) {
                        label.classList.toggle('is-selected', cb.checked);
                    }
                });
                // update counts
                document.querySelectorAll('.group-toggle').forEach(gt => {
                    const group = gt.dataset.group;
                    const total = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`).length;
                    const selected = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]:checked`).length;
                    const el = document.getElementById('count_' + group);
                    if (el) el.textContent = selected + '/' + total;
                });
            });

            groupToggles.forEach(toggle => {
                toggle.addEventListener('change', function() {
                    const group = this.dataset.group;
                    const checked = this.checked;
                    document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`).forEach(cb => {
                        cb.checked = checked;
                        const label = cb.closest('label.permission-badge');
                        if (label) label.classList.toggle('is-selected', cb.checked);
                    });
                    const total = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`).length;
                    const selected = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]:checked`).length;
                    const el = document.getElementById('count_' + group);
                    if (el) el.textContent = selected + '/' + total;
                });
            });

            permissionInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const group = this.dataset.group;
                    const groupBoxes = Array.from(document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`));
                    const checkedCount = groupBoxes.filter(b => b.checked).length;
                    const groupToggle = document.getElementById('group_' + group);
                    if (!groupToggle) return;
                    groupToggle.checked = checkedCount === groupBoxes.length;
                    groupToggle.indeterminate = checkedCount > 0 && checkedCount < groupBoxes.length;
                    // update badge visual for this checkbox
                    const label = this.closest('label.permission-badge');
                    if (label) label.classList.toggle('is-selected', this.checked);
                    // update count
                    const total = groupBoxes.length;
                    const el = document.getElementById('count_' + group);
                    if (el) el.textContent = checkedCount + '/' + total;
                });
            });
        });
    </script>
</x-main-layout>
