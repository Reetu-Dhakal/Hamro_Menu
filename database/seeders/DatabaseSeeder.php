<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            FeatureSeeder::class,
            PlanSeeder::class,
            UserSeeder::class,
            RestaurantSeeder::class,
            SubscriptionSeeder::class,
            CategorySeeder::class,
            MenuItemSeeder::class,
            TableSeeder::class,
            OrderSeeder::class,
            ReviewSeeder::class,
            PostSeeder::class,
        ]);
    }
}
