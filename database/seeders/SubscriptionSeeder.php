<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $planMap = [
            'kathmandu-momo-house' => 'starter',
            'the-thakali-kitchen' => 'professional',
            'himalayan-brew-cafe' => 'starter',
            'newari-bhansa' => 'professional',
            'urban-bites' => 'free',
            'cafe-patan' => 'enterprise',
            'sekuwa-station' => 'starter',
            'terai-kitchen' => 'free',
        ];

        foreach ($planMap as $restaurantSlug => $planSlug) {
            $restaurant = Restaurant::where('slug', $restaurantSlug)->first();
            $plan = Plan::where('slug', $planSlug)->first();

            if (!$restaurant || !$plan) continue;

            $subscription = Subscription::updateOrCreate(
                ['restaurant_id' => $restaurant->id, 'status' => 'active'],
                [
                    'plan_id' => $plan->id,
                    'starts_at' => now()->subDays(30),
                    'expires_at' => now()->addDays(30),
                    'trial_ends_at' => null,
                ]
            );

            if ($plan->price > 0) {
                SubscriptionPayment::updateOrCreate(
                    ['subscription_id' => $subscription->id, 'status' => 'completed'],
                    [
                        'restaurant_id' => $restaurant->id,
                        'amount' => $plan->price,
                        'payment_method' => collect(['card', 'esewa', 'khalti'])->random(),
                        'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                        'paid_at' => now()->subDays(30),
                    ]
                );
            }
        }

        $this->command->info('Subscriptions seeded successfully.');
    }
}
