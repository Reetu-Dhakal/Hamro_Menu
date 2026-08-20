<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Order;
use App\Models\RestaurantTable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getRestaurantDashboard(int $restaurantId, string $period = 'today'): array
    {
        $startDate = $this->getStartDate($period);

        $totalOrders = Order::where('restaurant_id', $restaurantId)
            ->where('created_at', '>=', $startDate)
            ->count();

        $totalRevenue = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->sum('total');

        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $pendingOrders = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'pending')
            ->count();

        $activeTables = RestaurantTable::where('restaurant_id', $restaurantId)
            ->where('status', 'occupied')
            ->count();

        $totalTables = RestaurantTable::where('restaurant_id', $restaurantId)
            ->count();

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => round($totalRevenue, 2),
            'average_order_value' => round($averageOrderValue, 2),
            'pending_orders' => $pendingOrders,
            'active_tables' => $activeTables,
            'total_tables' => $totalTables,
            'table_occupancy' => $totalTables > 0
                ? round(($activeTables / $totalTables) * 100, 1)
                : 0,
            'revenue_data' => $this->getRevenueData($restaurantId, $period),
            'popular_items' => $this->getPopularItems($restaurantId, 5),
        ];
    }

    public function getRevenueData(int $restaurantId, string $period = 'week'): array
    {
        $startDate = $this->getStartDate($period);

        $data = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return $data->toArray();
    }

    public function getOrderStats(int $restaurantId, string $period = 'week'): array
    {
        $startDate = $this->getStartDate($period);

        $orders = Order::where('restaurant_id', $restaurantId)
            ->where('created_at', '>=', $startDate);

        $statusCounts = (clone $orders)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        $typeCounts = [];

        $avgPrepTime = (clone $orders)
            ->where('status', 'completed')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, updated_at)) as avg_prep_time'))
            ->value('avg_prep_time');

        return [
            'status_counts' => $statusCounts,
            'type_counts' => $typeCounts,
            'average_preparation_time' => round($avgPrepTime ?? 0, 1),
            'total_orders' => (clone $orders)->count(),
        ];
    }

    public function getPopularItems(int $restaurantId, int $limit = 10)
    {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('orders.restaurant_id', $restaurantId)
            ->where('orders.status', 'completed')
            ->select(
                'menu_items.id',
                'menu_items.name',
                'menu_items.price',
                DB::raw('SUM(order_items.quantity) as total_ordered'),
                DB::raw('SUM(order_items.total_price) as total_revenue')
            )
            ->groupBy('menu_items.id', 'menu_items.name', 'menu_items.price')
            ->orderByDesc('total_ordered')
            ->limit($limit)
            ->get();
    }

    public function getCategoryPerformance(int $restaurantId): array
    {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('categories', 'menu_items.category_id', '=', 'categories.id')
            ->where('orders.restaurant_id', $restaurantId)
            ->where('orders.status', 'completed')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('SUM(order_items.quantity) as total_ordered'),
                DB::raw('SUM(order_items.total_price) as total_revenue'),
                DB::raw('COUNT(DISTINCT orders.id) as order_count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get()
            ->toArray();
    }

    public function getPeakHours(int $restaurantId): array
    {
        return DB::table('orders')
            ->where('restaurant_id', $restaurantId)
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->toArray();
    }

    public function getTableUsage(int $restaurantId): array
    {
        $tables = RestaurantTable::where('restaurant_id', $restaurantId)->get();

        $usage = [];
        foreach ($tables as $table) {
            $orderCount = Order::where('restaurant_id', $restaurantId)
                ->where('table_id', $table->id)
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->count();

            $revenue = Order::where('restaurant_id', $restaurantId)
                ->where('table_id', $table->id)
                ->where('status', 'completed')
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->sum('total');

            $usage[] = [
                'table_id' => $table->id,
                'table_number' => $table->number,
                'capacity' => $table->capacity,
                'status' => $table->status,
                'order_count' => $orderCount,
                'revenue' => round($revenue, 2),
            ];
        }

        return $usage;
    }

    protected function getStartDate(string $period): Carbon
    {
        return match ($period) {
            'today' => Carbon::today(),
            'yesterday' => Carbon::yesterday(),
            'week' => Carbon::now()->subWeek(),
            'month' => Carbon::now()->subMonth(),
            'quarter' => Carbon::now()->subQuarter(),
            'year' => Carbon::now()->subYear(),
            default => Carbon::now()->subWeek(),
        };
    }
}
