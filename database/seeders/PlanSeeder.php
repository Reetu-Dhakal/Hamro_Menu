<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Feature;
use App\Models\PlanFeature;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Get started with basic features for your restaurant',
                'price' => 0,
                'billing_period' => 'monthly',
                'menu_item_limit' => 15,
                'table_limit' => 5,
                'staff_limit' => 2,
                'manager_limit' => 0,
                'storage_limit_mb' => 100,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 1,
                'features' => ['basic_menu', 'qr_codes', 'basic_ordering', 'basic_dashboard'],
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'Perfect for growing restaurants ready to go digital',
                'price' => 29,
                'billing_period' => 'monthly',
                'menu_item_limit' => 50,
                'table_limit' => 15,
                'staff_limit' => 10,
                'manager_limit' => 1,
                'storage_limit_mb' => 500,
                'is_active' => true,
                'is_popular' => true,
                'sort_order' => 2,
                'features' => [
                    'basic_menu', 'qr_codes', 'basic_ordering', 'basic_dashboard',
                    'staff_dashboard', 'basic_analytics', 'restaurant_profile', 'basic_social',
                ],
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'Advanced tools for serious restaurants',
                'price' => 79,
                'billing_period' => 'monthly',
                'menu_item_limit' => 200,
                'table_limit' => 50,
                'staff_limit' => 50,
                'manager_limit' => 5,
                'storage_limit_mb' => 2000,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 3,
                'features' => [
                    'basic_menu', 'qr_codes', 'basic_ordering', 'basic_dashboard',
                    'staff_dashboard', 'basic_analytics', 'restaurant_profile', 'basic_social',
                    'advanced_analytics', 'reports', 'advanced_profile', 'reviews',
                    'payment_integration', 'recommendation_engine', 'advanced_staff',
                ],
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Complete solution for restaurant chains and large operations',
                'price' => 199,
                'billing_period' => 'monthly',
                'menu_item_limit' => 9999,
                'table_limit' => 9999,
                'staff_limit' => 9999,
                'manager_limit' => 9999,
                'storage_limit_mb' => 10000,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 4,
                'features' => [
                    'basic_menu', 'qr_codes', 'basic_ordering', 'basic_dashboard',
                    'staff_dashboard', 'basic_analytics', 'restaurant_profile', 'basic_social',
                    'advanced_analytics', 'reports', 'advanced_profile', 'reviews',
                    'payment_integration', 'recommendation_engine', 'advanced_staff',
                    'multi_branch', 'priority_support', 'advanced_management',
                ],
            ],
        ];

        foreach ($plans as $planData) {
            $featureSlugs = $planData['features'];
            unset($planData['features']);

            $plan = Plan::updateOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );

            foreach ($featureSlugs as $slug) {
                $feature = Feature::where('slug', $slug)->first();
                if ($feature) {
                    PlanFeature::updateOrCreate(
                        ['plan_id' => $plan->id, 'feature_id' => $feature->id],
                        ['value' => null, 'is_enabled' => true]
                    );
                }
            }
        }
    }
}
