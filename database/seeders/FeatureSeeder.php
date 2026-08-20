<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            ['name' => 'Menu Management', 'slug' => 'basic_menu', 'description' => 'Create and manage your menu', 'category' => 'core'],
            ['name' => 'QR Ordering', 'slug' => 'qr_codes', 'description' => 'Generate QR codes for tables', 'category' => 'core'],
            ['name' => 'Ordering', 'slug' => 'basic_ordering', 'description' => 'Receive and manage orders', 'category' => 'core'],
            ['name' => 'Dashboard', 'slug' => 'basic_dashboard', 'description' => 'Basic restaurant dashboard', 'category' => 'core'],
            ['name' => 'Staff', 'slug' => 'staff_dashboard', 'description' => 'Staff order management dashboard', 'category' => 'staff'],
            ['name' => 'Analytics', 'slug' => 'basic_analytics', 'description' => 'Basic analytics and reports', 'category' => 'analytics'],
            ['name' => 'Profile', 'slug' => 'restaurant_profile', 'description' => 'Restaurant profile page', 'category' => 'marketing'],
            ['name' => 'Social', 'slug' => 'basic_social', 'description' => 'Post updates and offers', 'category' => 'marketing'],
            ['name' => 'Analytics', 'slug' => 'advanced_analytics', 'description' => 'Advanced analytics with charts', 'category' => 'analytics'],
            ['name' => 'Reports', 'slug' => 'reports', 'description' => 'Detailed business reports', 'category' => 'analytics'],
            ['name' => 'Profile', 'slug' => 'advanced_profile', 'description' => 'Advanced profile with gallery', 'category' => 'marketing'],
            ['name' => 'Reviews', 'slug' => 'reviews', 'description' => 'Customer reviews and ratings', 'category' => 'engagement'],
            ['name' => 'Payments', 'slug' => 'payment_integration', 'description' => 'Online payment processing', 'category' => 'payments'],
            ['name' => 'Recommendations', 'slug' => 'recommendation_engine', 'description' => 'AI-powered food recommendations', 'category' => 'advanced'],
            ['name' => 'Staff', 'slug' => 'advanced_staff', 'description' => 'Advanced staff management', 'category' => 'staff'],
            ['name' => 'Multi-Branch', 'slug' => 'multi_branch', 'description' => 'Multiple branch support', 'category' => 'enterprise'],
            ['name' => 'Support', 'slug' => 'priority_support', 'description' => 'Priority customer support', 'category' => 'enterprise'],
            ['name' => 'Management', 'slug' => 'advanced_management', 'description' => 'Advanced management tools', 'category' => 'enterprise'],
        ];

        foreach ($features as $feature) {
            Feature::updateOrCreate(
                ['slug' => $feature['slug']],
                $feature
            );
        }
    }
}
