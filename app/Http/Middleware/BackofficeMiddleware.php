<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards all /backoffice routes.
 *
 * Access is granted only to:
 *   - Authenticated users who are active AND
 *   - Either is_admin = true OR is_partner = true
 *
 * Unauthenticated requests are redirected to /login.
 * Authenticated users without backoffice access receive a 403.
 */
class BackofficeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please log in to access the Back Office.');
        }

        $user = auth()->user();

        if (! $user->is_active || (! $user->is_admin && ! $user->is_partner)) {
            abort(403, 'You do not have access to the Back Office.');
        }

        return $next($request);
    }
}
