<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'description' => 'Full system access with all permissions',
                'permissions' => ['*'],
            ],
            [
                'name' => 'Restaurant Owner',
                'slug' => 'restaurant_owner',
                'description' => 'Owner of a restaurant with full management access',
                'permissions' => [
                    'restaurant.manage',
                    'menu.manage',
                    'orders.manage',
                    'staff.manage',
                    'analytics.view',
                    'settings.manage',
                    'billing.manage',
                    'posts.manage',
                    'reviews.view',
                    'reviews.reply',
                ],
            ],
            [
                'name' => 'Manager',
                'slug' => 'manager',
                'description' => 'Restaurant manager with operational access',
                'permissions' => [
                    'menu.manage',
                    'orders.manage',
                    'staff.view',
                    'analytics.view',
                    'posts.manage',
                    'reviews.view',
                    'reviews.reply',
                ],
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'Restaurant staff with order management access',
                'permissions' => [
                    'orders.view',
                    'orders.update_status',
                    'menu.view',
                ],
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'Regular customer with ordering and review access',
                'permissions' => [
                    'orders.place',
                    'orders.view_own',
                    'reviews.create',
                    'favorites.manage',
                    'profile.manage',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
