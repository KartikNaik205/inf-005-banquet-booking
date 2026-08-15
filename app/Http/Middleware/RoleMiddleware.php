<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {
        /*
         * User must be authenticated.
         */
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        /*
         * User must have a valid role.
         */
        if (!$user->role) {
            abort(
                403,
                'Your account does not have a valid system role.'
            );
        }

        /*
         * Super Administrator has unrestricted access.
         */
        if ($user->role->name === 'Super Administrator') {
            return $next($request);
        }

        /*
         * Check whether the user's role is allowed.
         */
        if (!in_array($user->role->name, $roles, true)) {
            abort(
                403,
                'You do not have permission to access this page.'
            );
        }

        return $next($request);
    }
}