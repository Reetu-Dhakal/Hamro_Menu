<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\MenuItem;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function cart($slug)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $cart = session()->get("cart_{$restaurant->id}", []);
        $tableId = session('qr_table_id');

        return view('customer.cart', compact('restaurant', 'cart', 'tableId'));
    }

    public function addToCart(Request $request, $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1|max:100',
            'special_instructions' => 'nullable|string|max:500',
        ]);

        $menuItem = MenuItem::findOrFail($request->menu_item_id);
        abort_unless($menuItem->restaurant_id === $restaurant->id, 400);

        $cartKey = "cart_{$restaurant->id}";
        $cart = session()->get($cartKey, []);

        $existingIndex = null;
        foreach ($cart as $index => $item) {
            if ($item['menu_item_id'] === $menuItem->id && ($item['special_instructions'] ?? '') === ($request->special_instructions ?? '')) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            $cart[$existingIndex]['quantity'] += $request->quantity;
        } else {
            $cart[] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->name,
                'price' => $menuItem->effective_price,
                'image' => $menuItem->image,
                'quantity' => $request->quantity,
                'special_instructions' => $request->special_instructions,
            ];
        }

        session()->put($cartKey, $cart);

        return back()->with('success', "{$menuItem->name} added to cart.");
    }

    public function updateCart(Request $request, $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $request->validate([
            'index' => 'required|integer|min:0',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cartKey = "cart_{$restaurant->id}";
        $cart = session()->get($cartKey, []);

        if (isset($cart[$request->index])) {
            $cart[$request->index]['quantity'] = $request->quantity;
            session()->put($cartKey, $cart);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function removeFromCart(Request $request, $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $request->validate([
            'index' => 'required|integer|min:0',
        ]);

        $cartKey = "cart_{$restaurant->id}";
        $cart = session()->get($cartKey, []);

        if (isset($cart[$request->index])) {
            $removed = $cart[$request->index]['name'];
            unset($cart[$request->index]);
            session()->put($cartKey, array_values($cart));

            return back()->with('success', "{$removed} removed from cart.");
        }

        return back()->with('error', 'Item not found in cart.');
    }

    public function checkout($slug)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $cart = session()->get("cart_{$restaurant->id}", []);

        if (empty($cart)) {
            return redirect()->route('customer.cart', $slug)->with('error', 'Your cart is empty.');
        }

        $tableId = session('qr_table_id');
        $table = $tableId ? $restaurant->tables()->find($tableId) : null;

        return view('customer.checkout', compact('restaurant', 'cart', 'table'));
    }

    public function placeOrder(Request $request, $slug, OrderService $orderService)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $cart = session()->get("cart_{$restaurant->id}", []);

        if (empty($cart)) {
            return redirect()->route('customer.cart', $slug)->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
            'table_id' => 'nullable|exists:restaurant_tables,id',
        ]);

        $items = collect($cart)->map(fn ($item) => [
            'menu_item_id' => $item['menu_item_id'],
            'quantity' => $item['quantity'],
            'notes' => $item['special_instructions'] ?? null,
        ])->toArray();

        $order = $orderService->createOrder($restaurant->id, [
            'user_id' => auth()->id(),
            'table_id' => $request->table_id ?? session('qr_table_id'),
            'items' => $items,
            'notes' => $request->notes,
            'customer_name' => $request->customer_name ?? auth()->user()?->name,
            'customer_phone' => $request->customer_phone ?? auth()->user()?->phone,
        ]);

        session()->forget("cart_{$restaurant->id}");

        return redirect()->route('customer.payment', ['slug' => $slug, 'order' => $order->id]);
    }

    public function payment($slug, Order $order)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $order->load('items.menuItem');

        return view('customer.payment', compact('restaurant', 'order'));
    }

    public function processPayment(Request $request, $slug, Order $order, \App\Services\PaymentService $paymentService)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'payment_method' => 'required|in:cash,esewa,khalti,card',
        ]);

        $result = $paymentService->processPayment($order, $request->payment_method, [
            'restaurant_id' => $restaurant->id,
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'amount' => $order->total,
        ]);

        if ($result['success']) {
            $order->update([
                'payment_method' => $request->payment_method,
                'payment_status' => 'completed',
            ]);

            return redirect()->route('customer.order.confirmation', ['slug' => $slug, 'order' => $order->id]);
        }

        return back()->with('error', $result['message']);
    }

    public function confirmation($slug, Order $order)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $order->load(['items.menuItem', 'table']);

        return view('customer.order-confirmation', compact('restaurant', 'order'));
    }

    public function track($slug, Order $order)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();
        abort_unless($order->restaurant_id === $restaurant->id, 403);

        $order->load(['items.menuItem', 'table', 'trackings']);

        return view('customer.order-tracking', compact('restaurant', 'order'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['restaurant', 'items.menuItem'])
            ->latest()
            ->paginate(20);

        return view('customer.my-orders', compact('orders'));
    }
}
