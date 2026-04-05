<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\PermissionDataTable;
use App\Exports\PermissionExport;
use App\Http\Controllers\Controller;
use App\Imports\PermissionImport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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
        $permission = Permission::create([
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
        $per_id = $id;

        Permission::findOrFail($per_id)->update([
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

    public function delete(Request $request)
    {
        $permissionIds = (array) $request->id;

        Permission::whereIn('id', $permissionIds)->delete();

        $notification = [
            'message' => 'Permission Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function ImportPermission()
    {

        return view('backend.other.permission.import_permission');
    } // End Method

    public function Export()
    {
        return Excel::download(new PermissionExport, 'permission.xlsx');
    }

    // End Method
    public function Import(Request $request)
    {

        Excel::import(new PermissionImport, $request->file('import_file'));

        $notification = [
            'message' => 'Permission Imported Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    // End Method
    public function AddRolesPermission()
    {

        $roles = Role::orderBy('id')->pluck('name', 'id');
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();

        return view('backend.other.rolesetup.add_roles_permission', compact('roles', 'permissions', 'permission_groups'));
    }

    // End Method
    public function RolePermissionStore(Request $request)
    {

        $data = [];
        $permissions = $request->permission;

        foreach ($permissions as $key => $item) {
            $data['role_id'] = $request->role_id;
            $data['permission_id'] = $item;

            DB::table('role_has_permissions')->insert($data);
        } // end foreach

        $notification = [
            'message' => 'Role Permission Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.roles.permission')->with($notification);
    }

    // End Method
    public function AllRolesPermission()
    {

        $roles = Role::all();

        return view('backend.other.rolesetup.all_roles_permission', compact('roles'));
    }

    // End Method
    public function AdminEditRoles($id)
    {

        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();

        return view('backend.other.rolesetup.edit_roles_permission', compact('role', 'permissions', 'permission_groups'));
    }

    // End Method
    public function AdminRolesUpdate(Request $request, $id)
    {
        // dd($request->all());
        $role = Role::findOrFail($id);

        $permissions = $request->input('permission', []);

        // Ensure that permissions are an array
        if (! is_array($permissions)) {
            $permissions = [];
        }

        // Sync permissions (will clear existing if empty array is passed)
        $role->syncPermissions($permissions);

        $notification = [
            'message' => 'Role Permission Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.roles.permission')->with($notification);
    }

    // End Method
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
}
