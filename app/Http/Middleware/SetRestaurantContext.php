<?php

namespace App\Http\Middleware;

use App\Services\RestaurantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetRestaurantContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $restaurant = $request->route('restaurant');

        if ($restaurant) {
            app(RestaurantContext::class)->setRestaurant($restaurant);
        }

        return $next($request);
    }
}
