<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\OrderTracking;
use App\Models\User;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = Restaurant::with(['menuItems', 'tables'])->get();
        $customers = User::where('role', 'customer')->get();
        $guestNames = [
            'Gopal Dahal', 'Laxmi Poudel', 'Bishnu Hari', 'Parbati Shrestha',
            'Dinesh Adhikari', 'Saraswati Karki', 'Mohan Bhandari', 'Kamana Limbu',
            'Sanjay BK', 'Anita Thapa', 'Raj Kumar', 'Gita Kunwar',
        ];

        $statuses = ['pending', 'accepted', 'preparing', 'ready', 'served', 'completed', 'completed', 'completed', 'completed', 'cancelled'];
        $paymentMethods = ['cash', 'card', 'esewa', 'khalti'];

        $orderCount = 0;

        foreach ($restaurants as $restaurant) {
            $menuItems = $restaurant->menuItems->where('is_available', true);
            $tables = $restaurant->tables;

            if ($menuItems->isEmpty()) continue;

            $numOrders = random_int(4, 7);

            for ($i = 0; $i < $numOrders && $orderCount < 50; $i++) {
                $isGuest = fake()->boolean(40);
                $status = $statuses[array_rand($statuses)];
                $table = $tables->random();
                $user = $isGuest ? null : $customers->random();

                $createdAt = Carbon::parse(fake()->dateTimeBetween('-30 days', 'now'));

                $orderItemsData = [];
                $numItems = random_int(1, 4);

                for ($j = 0; $j < $numItems; $j++) {
                    $menuItem = $menuItems->random();
                    $quantity = random_int(1, 3);
                    $unitPrice = (float) $menuItem->price;

                    $orderItemsData[] = [
                        'menu_item_id' => $menuItem->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $unitPrice * $quantity,
                        'special_instructions' => fake()->optional(0.2)->sentence(),
                    ];
                }

                $subtotal = collect($orderItemsData)->sum('total_price');
                $taxRate = 13.00;
                $taxAmount = round($subtotal * ($taxRate / 100), 2);
                $total = $subtotal + $taxAmount;

                $paymentStatus = match ($status) {
                    'completed' => 'paid',
                    'cancelled' => 'refunded',
                    default => 'unpaid',
                };

                $completedAt = $status === 'completed' ? $createdAt->copy()->addMinutes(random_int(15, 60)) : null;
                $cancelledAt = $status === 'cancelled' ? $createdAt->copy()->addMinutes(random_int(5, 20)) : null;

                $order = Order::create([
                    'restaurant_id' => $restaurant->id,
                    'table_id' => $table->id,
                    'user_id' => $user?->id,
                    'order_number' => Order::generateOrderNumber(),
                    'status' => $status,
                    'subtotal' => $subtotal,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'discount_amount' => 0,
                    'total' => $total,
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'payment_status' => $paymentStatus,
                    'notes' => fake()->optional(0.3)->sentence(),
                    'guest_name' => $isGuest ? $guestNames[array_rand($guestNames)] : null,
                    'guest_phone' => $isGuest ? '+977-9841' . rand(100000, 999999) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($orderItemsData as $itemData) {
                    OrderItem::create(array_merge($itemData, [
                        'order_id' => $order->id,
                    ]));
                }

                if ($status === 'completed' || $status === 'cancelled') {
                    Payment::create([
                        'order_id' => $order->id,
                        'restaurant_id' => $restaurant->id,
                        'user_id' => $user?->id,
                        'amount' => $total,
                        'payment_method' => $order->payment_method,
                        'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                        'status' => $status === 'completed' ? 'completed' : 'refunded',
                        'paid_at' => $status === 'completed' ? $completedAt : null,
                    ]);
                }

                $trackingStatuses = $this->getTrackingStatuses($status);
                foreach ($trackingStatuses as $trackStatus) {
                    OrderTracking::create([
                        'order_id' => $order->id,
                        'status' => $trackStatus,
                        'note' => "Order {$trackStatus}",
                        'changed_by' => $user?->id,
                    ]);
                }

                $orderCount++;
            }
        }

        $this->command->info("{$orderCount} orders seeded successfully.");
    }

    private function getTrackingStatuses(string $finalStatus): array
    {
        $allStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'completed'];
        $cancelledStatuses = ['pending', 'cancelled'];

        if ($finalStatus === 'cancelled') {
            return $cancelledStatuses;
        }

        $index = array_search($finalStatus, $allStatuses);
        if ($index === false) {
            return ['pending'];
        }

        return array_slice($allStatuses, 0, $index + 1);
    }
}
