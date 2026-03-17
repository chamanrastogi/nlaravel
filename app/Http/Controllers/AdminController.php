<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Http\Requests\Backend\StoreAdminRequest;
use App\Http\Requests\Backend\UpdateAdminRequest;
use App\Models\User;
use App\Services\ImagePresetService;
use App\Services\SettingsService;
use App\Traits\ImageGenTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    use ImageGenTrait;

    public string $path = 'upload/user/thumbnail/';

    public function __construct(
        private readonly ImagePresetService $imagePresetService,
        private readonly SettingsService $settingsService,
    ) {}

    protected function imageSizes()
    {
        return $this->imagePresetService->sizes([3, 4]);
    }

    protected function mainImagePreset()
    {
        return $this->imagePresetService->main(14);
    }

    protected function storeImage(?UploadedFile $image, ?string $currentImage = null): string
    {
        if (! $image) {
            return $currentImage ?? '';
        }

        $mainImagePreset = $this->mainImagePreset();
        $imageSizes = $this->imageSizes();

        if (! $mainImagePreset) {
            return $currentImage ?? '';
        }

        if ($currentImage) {
            $this->imageRemove($currentImage, $imageSizes);
        }

        return $this->imageGenrator($image, $mainImagePreset, $imageSizes, $this->path);
    }

    protected function resolveLegacyRole(?Role $role): string
    {
        return match (Str::lower($role?->name ?? '')) {
            'superadmin', 'admin' => 'admin',
            'hr' => 'hr',
            default => 'employee',
        };
    }

    public function AdminDashboard()
    {
        $template = $this->settingsService->site();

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

    public function AddAdmin()
    {
        $roles = Role::query()->orderBy('name')->pluck('name', 'id');

        return view('backend.other.admin.add_admin', compact('roles'));
    }

    public function StoreAdmin(StoreAdminRequest $request)
    {
        $validated = $request->validated();
        $role = isset($validated['roles']) ? Role::query()->find($validated['roles']) : null;

        $user = User::query()->create([
            'username' => $validated['username'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'photo' => $this->storeImage($request->file('image')),
            'phone' => $validated['phone'] ?? null,
            'about' => $validated['about'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $this->resolveLegacyRole($role),
            'status' => 0,
        ]);

        if ($role) {
            $user->syncRoles([$role->name]);
        }

        $notification = [
            'message' => 'New User Inserted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.admin')->with($notification);
    }

    public function EditAdmin($id)
    {
        $user = User::query()->findOrFail($id);
        $roles = Role::query()->orderBy('name')->pluck('name', 'id');

        return view('backend.other.admin.edit_admin', compact('user', 'roles'));
    }

    public function StatusAdmin(Request $request)
    {
        $user = User::query()->findOrFail($request->integer('id'));
        $user->update([
            'status' => $user->status == 1 ? 0 : 1,
        ]);

        return back();
    }

    public function UpdateAdmin(UpdateAdminRequest $request, $id)
    {
        $user = User::query()->findOrFail($id);
        $validated = $request->validated();
        $role = isset($validated['roles']) ? Role::query()->find($validated['roles']) : null;

        $user->fill([
            'username' => $validated['username'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'about' => $validated['about'] ?? null,
            'top' => (int) ($validated['top'] ?? 0),
            'role' => $this->resolveLegacyRole($role),
            'status' => 0,
            'photo' => $this->storeImage($request->file('image'), $user->photo),
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($user->id != 1) {
            $user->syncRoles($role ? [$role->name] : []);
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
    }

    public function DeleteAdmin(Request $request)
    {
        $user = User::query()->findOrFail($request->integer('id'));
        $user->delete();

        $notification = [
            'message' => 'Staff Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
