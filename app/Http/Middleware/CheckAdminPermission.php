<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminPermission
{
    /**
     * Allow access only if logged-in admin is Super Admin or has at least one required permission.
     * Supports OR syntax: admin.permission:perm1|perm2
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return redirect()->route('backoffice.login');
        }

        if ($admin->isSuperAdmin()) {
            return $next($request);
        }

        $required = array_filter(array_map('trim', explode('|', $permission)));
        if ($admin->hasAnyPermission($required)) {
            return $next($request);
        }

        abort(403, 'You do not have permission to access this section.');
    }
}
