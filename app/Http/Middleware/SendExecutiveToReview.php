<?php

namespace App\Http\Middleware;

use App\Models\PortalUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SendExecutiveToReview
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('portal')->user();

        if (
            $user instanceof PortalUser
            && $user->role === PortalUser::ROLE_EXECUTIVE
            && filled($user->staff_username)
            && ! $request->routeIs('admin.logout')
        ) {
            session(['executive_userid' => (string) $user->staff_username]);

            return redirect()->route('staff.home');
        }

        return $next($request);
    }
}
