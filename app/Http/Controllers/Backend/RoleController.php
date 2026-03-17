<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\PermissionDataTable;
use App\Exports\PermissionExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreRolePermissionsRequest;
use App\Http\Requests\Backend\UpdateRolePermissionsRequest;
use App\Imports\PermissionImport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTableAbstract;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PermissionDataTable $datatable)
    {
        return $datatable->render('backend.other.permission.all_permission');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.other.permission.add_permission');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Permission::create([
            'name' => strtolower($request->name),
            'group_name' => $request->group_name,
        ]);

        $notification = [
            'message' => 'Permission Create Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('permission.create')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $permission = Permission::findOrFail($id);

        return view('backend.other.permission.edit_permission', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Permission::findOrFail($id)->update([
            'name' => strtolower($request->name),
            'group_name' => $request->group_name,
        ]);

        $notification = [
            'message' => 'Permission Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('permission.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Permission::findOrFail($id)->delete();

        $notification = [
            'message' => 'Permission Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function ImportPermission()
    {
        return view('backend.other.permission.import_permission');
    }

    public function Export()
    {
        return Excel::download(new PermissionExport, 'permission.xlsx');
    }

    public function Import(Request $request)
    {
        Excel::import(new PermissionImport, $request->file('import_file'));

        $notification = [
            'message' => 'Permission Imported Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function AddRolesPermission()
    {
        $roles = Role::query()->orderBy('id')->pluck('name', 'id');
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();

        return view('backend.other.rolesetup.add_roles_permission', compact('roles', 'permissions', 'permission_groups'));
    }

    public function RolePermissionStore(StoreRolePermissionsRequest $request)
    {
        $validated = $request->validated();
        $role = Role::findOrFail($validated['role_id']);
        $role->syncPermissions($this->resolvePermissions($validated['permission'] ?? []));

        $notification = [
            'message' => 'Role Permission Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.roles.permission')->with($notification);
    }

    public function AllRolesPermission()
    {
        $roles = Role::query()
            ->with('permissions')
            ->orderBy('name')
            ->get();

        return view('backend.other.rolesetup.all_roles_permission', compact('roles'));
    }

    public function AdminEditRoles($id)
    {
        $role = Role::query()->with('permissions')->findOrFail($id);
        $permission_groups = User::getpermissionGroups()
            ->map(function ($group) {
                $group->permissions = User::getpermissionByGroupName($group->group_name);

                return $group;
            });

        return view('backend.other.rolesetup.edit_roles_permission', compact('role', 'permission_groups'));
    }

    public function AdminRolesUpdate(UpdateRolePermissionsRequest $request, $id)
    {
        $role = Role::findOrFail($id);
        $validated = $request->validated();
        $role->syncPermissions($this->resolvePermissions($validated['permission'] ?? []));

        $notification = [
            'message' => 'Role Permission Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.roles.permission')->with($notification);
    }

    public function AdminDeleteRoles(Request $request)
    {
        $role = Role::find($request->id);

        if (! is_null($role)) {
            $role->delete();
        }

        $notification = [
            'message' => 'Role Permission Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function Ajax_Data(Request $request)
    {
        if ($request->ajax()) {
            $query = Permission::select('id', 'name', 'group_name')->get();

            return DataTableAbstract::of($query)
                ->addColumn('sl', function (Permission $permission) {
                    return $permission->id;
                })
                ->addColumn('name', function (Permission $permission) {
                    return ! empty($permission->name) ? $permission->name : '-';
                })
                ->addColumn('group_name', function (Permission $permission) {
                    return ! empty($permission->group_name) ? $permission->group_name : '-';
                })
                ->addColumn('action', function (Permission $permission) {
                    $deleteForm = '
        <form method="POST" action="'.route('permission.destroy', $permission->id).'" class="forms-sample d-inline">
            '.csrf_field().method_field('DELETE').'
            <a href="'.route('permission.edit', $permission->id).'" class="action-btn btn-edit bs-tooltip me-2"
                data-toggle="tooltip" data-placement="top" title="Edit" data-bs-original-title="Edit">
                <i data-feather="edit"></i>
            </a>

            <a href="'.route('permission.edit', $permission->id).'" class="action-btn btn-edit bs-tooltip me-2"
                data-toggle="tooltip" data-placement="top" title="Edit" data-bs-original-title="Edit">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </a>

            <button type="submit" class="btn btn-inverse-light border-0 bg-white btn-submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4
                             a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
            </button>
        </form>
    ';

                    return $deleteForm;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return redirect()->route('admin.dashboard');
    }

    protected function resolvePermissions(array $permissionIds): Collection
    {
        if ($permissionIds === []) {
            return collect();
        }

        return Permission::query()
            ->whereIn('id', $permissionIds)
            ->get();
    }
}
