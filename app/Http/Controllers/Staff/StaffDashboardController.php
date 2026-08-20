<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $restaurant = $user->restaurants()->first();

        if (! $restaurant) {
            return view('staff.dashboard', ['restaurant' => null, 'orders' => collect()]);
        }

        $orders = $restaurant->orders()
            ->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready'])
            ->with(['items.menuItem', 'table'])
            ->latest()
            ->get();

        return view('staff.dashboard', compact('restaurant', 'orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $restaurant = auth()->user()->restaurants()->first();

        abort_unless($restaurant && $order->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,served,completed',
        ]);

        $order->update(['status' => $request->status]);

        \App\Models\OrderTracking::create([
            'order_id' => $order->id,
            'status' => $request->status,
            'note' => 'Status updated by staff',
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Order status updated.');
    }
}
