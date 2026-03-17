<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        $requestedRole = Str::lower($role);
        $legacyRole = Str::lower((string) $user->role);
        $roleNames = $user->getRoleNames()->map(static fn (string $name): string => Str::lower($name));

        $matchesSpatieRole = $roleNames->contains($requestedRole)
            || ($requestedRole === 'admin' && $roleNames->contains('superadmin'));

        if (! $matchesSpatieRole && $legacyRole !== $requestedRole) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
