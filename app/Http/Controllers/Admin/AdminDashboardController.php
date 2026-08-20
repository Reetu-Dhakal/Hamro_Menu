<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRestaurants = Restaurant::count();
        $activeRestaurants = Restaurant::where('is_active', true)->count();
        $pendingRestaurants = Restaurant::where('is_active', false)->count();

        $totalRevenue = Payment::where('status', 'completed')
            ->where('created_at', '>=', Carbon::now()->startOfMonth())
            ->sum('amount');

        $totalOrders = Order::where('created_at', '>=', Carbon::now()->startOfMonth())->count();

        $recentRegistrations = User::latest()->take(10)->get();

        $totalUsers = User::count();

        return view('admin.dashboard', compact(
            'totalRestaurants',
            'activeRestaurants',
            'pendingRestaurants',
            'totalRevenue',
            'totalOrders',
            'recentRegistrations',
            'totalUsers'
        ));
    }
}
