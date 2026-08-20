<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(AnalyticsService $analytics)
    {
        $restaurant = auth()->user()->ownedRestaurants()->first();

        if (! $restaurant) {
            return redirect()->route('dashboard.onboarding');
        }

        $analyticsData = $analytics->getRestaurantDashboard($restaurant->id, 'today');

        $recentOrders = $restaurant->orders()
            ->with(['items.menuItem', 'table'])
            ->latest()
            ->take(10)
            ->get();

        $popularItems = $analytics->getPopularItems($restaurant->id, 5);

        return view('owner.dashboard', compact('restaurant', 'analyticsData', 'recentOrders', 'popularItems'));
    }
}
