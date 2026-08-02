<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role, ?string $role2 = null, ?string $role3 = null): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $userRole = $request->user()->role;
        $allowed = array_filter([$role, $role2, $role3]);

        if (! in_array($userRole, $allowed)) {
            abort(403, 'Unauthorized: You do not have permission to access this page.');
        }

        return $next($request);
    }
}
