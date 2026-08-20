<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(int $restaurantId, array $data): Order
    {
        return DB::transaction(function () use ($restaurantId, $data) {
            $order = Order::create([
                'restaurant_id' => $restaurantId,
                'user_id' => $data['user_id'] ?? null,
                'table_id' => $data['table_id'] ?? null,
                'order_number' => $this->generateOrderNumber($restaurantId),
                'status' => 'pending',
                'subtotal' => 0,
                'tax_rate' => 13.00,
                'tax_amount' => 0,
                'discount_amount' => $data['discount'] ?? 0,
                'total' => 0,
                'notes' => $data['notes'] ?? null,
                'guest_name' => $data['customer_name'] ?? null,
                'guest_phone' => $data['customer_phone'] ?? null,
            ]);

            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $menuItem = \App\Models\MenuItem::findOrFail($item['menu_item_id']);
                $price = $menuItem->discount_price ?? $menuItem->price;
                $itemTotal = $price * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $price,
                    'total_price' => $itemTotal,
                    'special_instructions' => $item['notes'] ?? null,
                ]);

                $subtotal += $itemTotal;
            }

            $taxAmount = $subtotal * 0.13;
            $total = $subtotal + $taxAmount - ($data['discount'] ?? 0);

            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
            ]);

            OrderTracking::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'note' => 'Order placed',
            ]);

            return $order->fresh(['items', 'items.menuItem', 'table']);
        });
    }

    public function updateOrderStatus(int $orderId, string $status, int $userId): Order
    {
        $order = Order::findOrFail($orderId);

        $order->update(['status' => $status]);

        OrderTracking::create([
            'order_id' => $order->id,
            'status' => $status,
            'note' => "Status updated to {$status}",
            'changed_by' => $userId,
        ]);

        return $order->fresh(['items', 'trackings']);
    }

    public function generateOrderNumber(int $restaurantId): string
    {
        $lastOrder = Order::where('restaurant_id', $restaurantId)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastOrder
            ? intval(substr($lastOrder->order_number, 4)) + 1
            : 1001;

        return 'ORD-' . $number;
    }

    public function getOrderWithItems(int $orderId): Order
    {
        return Order::with(['items.menuItem', 'table', 'user', 'trackings', 'payments'])
            ->findOrFail($orderId);
    }

    public function getRestaurantOrders(int $restaurantId, array $filters = [])
    {
        $query = Order::where('restaurant_id', $restaurantId)
            ->with(['items.menuItem', 'table', 'user']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['table_id'])) {
            $query->where('table_id', $filters['table_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        return $query->orderBy($sortBy, $sortDir)
            ->paginate($filters['per_page'] ?? 15);
    }
}
