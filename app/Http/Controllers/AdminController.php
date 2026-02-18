<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Models\ImagePresets;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Traits\ImageGenTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public $path = 'upload/user/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    use ImageGenTrait;

    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', ['69957efc3ac4291c600cdce4', '69957efc3ac4291c600cdce5'])->get();
        $this->image_preset_main = ImagePresets::where('id', '69957efd3ac4291c600cdcef')->first();
    }

    public function AdminDashboard()
    {
        $template = SiteSetting::first();
        return view('admin.index', compact('template'));
    }

    public function AdminLogin()
    {
        return view('admin.login');
    }

    public function AdminLogout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $notification = [
            'message' => 'Admin Logout Successfully',
            'alert-type' => 'success',
        ];

        return redirect('/admin/login')->with($notification);
    }

    public function AllAdmin(UsersDataTable $dataTable)
    {
        return $dataTable->render('backend.other.admin.all_admin');
    }

    // End Method
    public function AddAdmin()
    {

        $roles = Role::pluck('name', 'id');

        return view('backend.other.admin.add_admin', compact('roles'));
    } // End Method

    public function StoreAdmin(Request $request)
    {

        if ($request->roles == 4) {
            $role = 'user';
        } else {
            $role = 'admin';
        }
        if ($request->file('image') != null) {
            $image = $request->file('image');
            $save_url = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {
            $save_url = '';
        }
        $user = new User;
        $user->username = $request->username;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->photo = $save_url;
        $user->phone = $request->phone;
        $user->about = $request->about;
        $user->password = Hash::make($request->password);
        $user->role = $role;
        $user->status = 0;
        $user->save();

        if ($request->roles) {
            $user->assignRole($request->roles);
        }

        $notification = [
            'message' => 'New User Inserted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.admin')->with($notification);
    }

    // End Method
    public function EditAdmin($id)
    {
        $user = User::where('id', $id)->get()->first();

        $roles = Role::pluck('name', 'id');
        return view('backend.other.admin.edit_admin', compact('user', 'roles'));
    } // End Method

    public function UpdateAdmin(Request $request, $id)
    {
        $role = 'user';
        if ($request->roles == 4) {
            $role = 'user';
        } else {
            $role = 'admin';
        }

        $user = User::findOrFail($id);
        if ($request->file('image') != null) {
            if (file_exists($user->photo)) {
                $img = explode('.', $user->photo);
                $small_img = $img[0].'_'.$this->image_preset[0]->name.'.'.$img[1];
                unlink($small_img);
                unlink($user->photo);
            }
            $image = $request->file('image');
            $save_url = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {
            if ($user->photo != '') {
                $save_url = $user->photo;
            } else {
                $save_url = '';
            }
        }
        $user->username = $request->username;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->photo = $save_url;
        $user->about = $request->about;
        if (! empty($request->password)) {
            $user->password = Hash::make($request->password);
        }
        $user->top = ($request->top == null) ? 0 : 1;
        $user->role = $role;
        $user->status = 0;
        $user->save();

        if ($user->id != 1) {
            $user->clearRoles();
            if ($request->roles) {
                $user->assignRole($request->roles);
            }
            $notification = [
                'message' => 'Admin User Updated Successfully',
                'alert-type' => 'success',
            ];
        } else {
            $notification = [
                'message' => 'You can not change superadmin role',
                'alert-type' => 'warning',
            ];

        }

        return redirect()->route('all.admin')->with($notification);
    } // End Method

    public function DeleteAdmin(Request $request)
    {

        $user = User::findOrFail($request->id);
        if (! is_null($user)) {
            $user->delete();
        }

        $notification = [
            'message' => 'Staff Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
    public function StatusAdmin(Request $request)
    {

        $modelClass = User::class;
        $table = $modelClass::find($request->id);
        $table->update([
            'status' => ($table->status == 1) ? 0 : 1,
        ]);

        return ($table->status == 0) ? 'active' : 'deactive';
    }
}
