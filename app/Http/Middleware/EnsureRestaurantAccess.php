<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRestaurantAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $restaurantId = $request->route('restaurant')
            ? $request->route('restaurant')->id
            : $request->route('restaurant_id');

        $dashboardUrl = match ($user->role ?? '') {
            'super_admin' => '/dashboard/admin',
            'restaurant_owner' => '/dashboard/owner',
            'manager' => '/dashboard/manager',
            'staff' => '/dashboard/staff',
            default => '/',
        };

        if (! $restaurantId) {
            return redirect($dashboardUrl)
                ->with('error', 'No restaurant specified.');
        }

        $isSuperAdmin = $user->role === 'super_admin';
        $isOwner = $user->ownedRestaurants()->where('restaurants.id', $restaurantId)->exists();
        $hasAccess = $user->restaurants()->where('restaurants.id', $restaurantId)->exists();

        if (! $isSuperAdmin && ! $isOwner && ! $hasAccess) {
            return redirect($dashboardUrl)
                ->with('error', 'You do not have access to this restaurant.');
        }

        if ($isOwner && ! $isSuperAdmin) {
            $restaurant = $user->ownedRestaurants()->where('restaurants.id', $restaurantId)->first();
            if ($restaurant && in_array($restaurant->status, ['pending', 'rejected', 'suspended'])) {
                return redirect('/dashboard/owner/verification-pending')
                    ->with('error', 'Your restaurant is not active yet.');
            }
        }

        return $next($request);
    }
}
