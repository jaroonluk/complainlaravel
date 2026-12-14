<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('portal')->user();

        if ($user === null || ! $user->is_active) {
            Auth::guard('portal')->logout();

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
