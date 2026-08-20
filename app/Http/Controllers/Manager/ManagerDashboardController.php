<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $restaurant = auth()->user()->restaurants()->first();

        if (! $restaurant) {
            return view('manager.dashboard', ['restaurant' => null, 'orders' => collect(), 'stats' => []]);
        }

        $orders = $restaurant->orders()
            ->with(['items.menuItem', 'table', 'user'])
            ->latest()
            ->take(50)
            ->get();

        $stats = [
            'total_orders_today' => $restaurant->orders()->whereDate('created_at', today())->count(),
            'revenue_today' => $restaurant->orders()->whereDate('created_at', today())->where('status', 'completed')->sum('total'),
            'pending_orders' => $restaurant->orders()->where('status', 'pending')->count(),
        ];

        return view('manager.dashboard', compact('restaurant', 'orders', 'stats'));
    }
}
