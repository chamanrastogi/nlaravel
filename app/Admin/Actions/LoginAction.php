<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\Http\Requests\LoginRequest;
use App\Admin\Services\Activity\ActivityLogService;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final readonly class LoginAction
{
    public function __construct(
        private ActivityLogService $activity,
    ) {}

    /**
     * @return array{token: string, user: User}|array{user: Authenticatable}
     */
    public function execute(LoginRequest $request): array
    {
        $validated = $request->validated();

        $guard = config('admin.guard', 'sanctum');

        $provideToken = in_array('sanctum', [$guard, config('auth.defaults.guard')], true)
            || str_contains((string) $guard, 'sanctum');

        if ($provideToken) {
            $user = User::query()->where('email', $validated['email'])->first();

            if (! $user || ! Hash::check($validated['password'], $user->password)) {
                throw ValidationException::withMessages(['email' => 'Invalid credentials.']);
            }

            $token = $user->createToken('admin')->plainTextToken;
            $this->activity->log('login', 'auth', $user);

            return ['token' => $token, 'user' => $user];
        }

        if (! Auth::attempt($validated, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Invalid credentials.']);
        }

        $this->activity->log('login', 'auth');

        return ['user' => auth()->user()];
    }
}
