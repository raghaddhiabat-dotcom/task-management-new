<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * Example: middleware('role:admin,manager')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'ليس لديك الصلاحية للوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
