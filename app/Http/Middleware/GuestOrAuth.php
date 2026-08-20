<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestOrAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $url = match ($user->role) {
                'super_admin' => '/dashboard/admin',
                'restaurant_owner' => '/dashboard/owner',
                'manager' => '/dashboard/manager',
                'staff' => '/dashboard/staff',
                default => '/',
            };
            return redirect()->intended($url);
        }

        return $next($request);
    }
}
