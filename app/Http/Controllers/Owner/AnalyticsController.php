<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    public function index(AnalyticsService $analytics)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $dashboard = $analytics->getRestaurantDashboard($restaurant->id, 'week');
        $revenueData = $analytics->getRevenueData($restaurant->id, 'month');
        $orderStats = $analytics->getOrderStats($restaurant->id, 'month');
        $categoryPerformance = $analytics->getCategoryPerformance($restaurant->id);
        $peakHours = $analytics->getPeakHours($restaurant->id);
        $tableUsage = $analytics->getTableUsage($restaurant->id);

        return view('owner.analytics.index', compact(
            'restaurant',
            'dashboard',
            'revenueData',
            'orderStats',
            'categoryPerformance',
            'peakHours',
            'tableUsage'
        ));
    }
}
