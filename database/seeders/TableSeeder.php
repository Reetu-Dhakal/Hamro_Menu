<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tableConfigs = [
            'kathmandu-momo-house' => ['count' => 10, 'min_capacity' => 2, 'max_capacity' => 6],
            'the-thakali-kitchen' => ['count' => 15, 'min_capacity' => 2, 'max_capacity' => 8],
            'himalayan-brew-cafe' => ['count' => 8, 'min_capacity' => 2, 'max_capacity' => 4],
            'newari-bhansa' => ['count' => 12, 'min_capacity' => 2, 'max_capacity' => 6],
            'urban-bites' => ['count' => 5, 'min_capacity' => 2, 'max_capacity' => 4],
            'cafe-patan' => ['count' => 20, 'min_capacity' => 2, 'max_capacity' => 8],
            'sekuwa-station' => ['count' => 10, 'min_capacity' => 2, 'max_capacity' => 6],
            'terai-kitchen' => ['count' => 5, 'min_capacity' => 2, 'max_capacity' => 4],
        ];

        foreach ($tableConfigs as $restaurantSlug => $config) {
            $restaurant = Restaurant::where('slug', $restaurantSlug)->first();
            if (!$restaurant) continue;

            for ($i = 1; $i <= $config['count']; $i++) {
                $capacity = random_int($config['min_capacity'], $config['max_capacity']);

                RestaurantTable::updateOrCreate(
                    ['restaurant_id' => $restaurant->id, 'number' => $i],
                    [
                        'name' => 'Table ' . $i,
                        'capacity' => $capacity,
                        'qr_code' => 'QR-' . strtoupper(Str::random(12)),
                        'is_active' => true,
                        'status' => 'available',
                    ]
                );
            }
        }

        $this->command->info('Tables seeded successfully.');
    }
}
