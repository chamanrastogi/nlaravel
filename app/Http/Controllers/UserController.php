<?php

namespace App\Http\Controllers;

use App\Http\Requests\Backend\StoreUserRequest;
use App\Http\Requests\Backend\UpdateUserRequest;
use App\Models\User;
use App\Services\ImagePresetService;
use App\Traits\ImageGenTrait;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    use ImageGenTrait;

    public string $path = 'upload/user_images/';

    public string $path_user = 'upload/user_images/';

    public function __construct(private readonly ImagePresetService $imagePresetService) {}

    protected function imageSizes()
    {
        return $this->imagePresetService->sizes([2]);
    }

    protected function mainImagePreset()
    {
        return $this->imagePresetService->main(3);
    }

    protected function storeImage(?UploadedFile $image, ?string $currentImage = null, ?string $path = null): string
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

        return $this->imageGenrator($image, $mainImagePreset, $imageSizes, $path ?? $this->path);
    }

    public function Index()
    {
        return view('frontend.index');
    }

    public function UserProfile()
    {
        $profileData = User::query()->findOrFail(Auth::id());

        return view('frontend.dashboard_edit_profile', compact('profileData'));
    }

    public function UserProfileStore(Request $request)
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'about' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ]);

        $data = User::query()->findOrFail(Auth::id());
        $data->fill([
            'username' => $validated['username'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'about' => $validated['about'] ?? null,
        ]);

        if ($request->hasFile('photo')) {
            $data->photo = $this->storeImage($request->file('photo'), $data->photo, $this->path);
        }

        $data->save();

        $notification = [
            'message' => 'User Profile Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function UserChangePassword()
    {
        $profileData = User::query()->findOrFail(Auth::id());

        return view('frontend.dashboard_change_profile_password', compact('profileData'));
    }

    public function UserPasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'old_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::query()->findOrFail(Auth::id());
        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        $notification = [
            'message' => 'User Password Updated Successfully',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }

    public function UserLogout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $notification = [
            'message' => 'User Logout Successfully',
            'alert-type' => 'success',
        ];

        return redirect('/login')->with($notification);
    }

    public function AllUsers()
    {
        $users = User::query()->whereIn('role', ['employee', 'hr'])->get();

        return view('backend.users.all_user', compact('users'));
    }

    public function UserStatusUpdate(Request $request)
    {
        $user = User::query()->findOrFail($request->integer('id'));
        $user->update([
            'status' => $user->status == 1 ? 0 : 1,
        ]);

        return back();
    }

    public function UserDelete($id)
    {
        $user = User::query()->findOrFail($id);
        $user->delete();

        $notification = [
            'message' => 'User Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('admin.users')->with($notification);
    }

    public function UserAdd()
    {
        return view('backend.users.add_user');
    }

    public function UserStore(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'about' => $validated['about'] ?? null,
            'top' => (int) ($validated['top'] ?? 0),
            'password' => Hash::make($validated['password']),
            'role' => 'employee',
            'status' => 1,
        ]);

        event(new Registered($user));

        $notification = [
            'message' => 'New Agent Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('admin.users')->with($notification);
    }

    public function UserEdit($id)
    {
        $user = User::query()->findOrFail($id);

        return view('backend.users.edit_user', compact('user'));
    }

    public function UserUpdate(UpdateUserRequest $request)
    {
        $agent = User::query()->findOrFail($request->integer('agent_id'));
        $validated = $request->validated();

        $agent->fill([
            'name' => $validated['name'],
            'username' => $validated['username'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'about' => $validated['about'] ?? null,
            'top' => 0,
            'photo' => $this->storeImage($request->file('photo'), $agent->photo, $this->path_user),
            'status' => (int) ($validated['status'] ?? $agent->status),
        ]);

        if (! empty($validated['password'])) {
            $agent->password = Hash::make($validated['password']);
        }

        $agent->save();

        $notification = [
            'message' => 'User Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('admin.user_edit', $agent->id)->with($notification);
    }
}
