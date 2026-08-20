<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ManagerOrderController extends Controller
{
    public function index(Request $request)
    {
        $restaurant = auth()->user()->restaurants()->firstOrFail();

        $query = $restaurant->orders()->with(['items.menuItem', 'table', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(20);

        return view('manager.orders.index', compact('restaurant', 'orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $restaurant = auth()->user()->restaurants()->firstOrFail();

        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,served,completed',
        ]);

        $order->update(['status' => $request->status]);

        \App\Models\OrderTracking::create([
            'order_id' => $order->id,
            'status' => $request->status,
            'note' => 'Status updated by manager',
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Order status updated.');
    }
}
