<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $query = $restaurant->orders()->with(['items.menuItem', 'table', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(20);

        return view('owner.orders.index', compact('restaurant', 'orders'));
    }

    public function show(Order $order)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $order->load(['items.menuItem', 'table', 'user', 'trackings']);

        return view('owner.orders.show', compact('restaurant', 'order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,served,completed',
        ]);

        $order->update(['status' => $request->status]);

        \App\Models\OrderTracking::create([
            'order_id' => $order->id,
            'status' => $request->status,
            'note' => 'Status updated to ' . $request->status,
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Order status updated.');
    }

    public function cancel(Order $order)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        \App\Models\OrderTracking::create([
            'order_id' => $order->id,
            'status' => 'cancelled',
            'note' => 'Order cancelled by restaurant',
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Order cancelled.');
    }
}
