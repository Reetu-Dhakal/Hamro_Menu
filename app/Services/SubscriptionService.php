<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function canPerformAction(Restaurant $restaurant, string $action): bool
    {
        $subscription = $restaurant->activeSubscription;

        if (! $subscription) {
            return false;
        }

        $plan = $subscription->plan;

        return match ($action) {
            'manage_menu' => $this->getMenuItemsCount($restaurant) < $plan->menu_item_limit,
            'manage_tables' => $this->getTablesCount($restaurant) < $plan->table_limit,
            'manage_staff' => $this->getStaffCount($restaurant) < $plan->staff_limit,
            default => true,
        };
    }

    public function getMenuItemsCount(Restaurant $restaurant): int
    {
        return $restaurant->menuItems()->count();
    }

    public function getTablesCount(Restaurant $restaurant): int
    {
        return $restaurant->tables()->count();
    }

    public function getStaffCount(Restaurant $restaurant): int
    {
        return $restaurant->users()->count();
    }

    public function hasReachedLimit(Restaurant $restaurant, string $type): bool
    {
        $subscription = $restaurant->activeSubscription;

        if (! $subscription) {
            return true;
        }

        $plan = $subscription->plan;

        return match ($type) {
            'menu_items' => $this->getMenuItemsCount($restaurant) >= $plan->menu_item_limit,
            'tables' => $this->getTablesCount($restaurant) >= $plan->table_limit,
            'staff' => $this->getStaffCount($restaurant) >= $plan->staff_limit,
            'managers' => $restaurant->users()->wherePivot('role', 'manager')->count() >= $plan->manager_limit,
            default => true,
        };
    }

    public function getUpgradeMessage(Restaurant $restaurant, string $type): string
    {
        $currentPlan = $restaurant->activeSubscription?->plan?->name ?? 'Free';

        return match ($type) {
            'menu_items' => "You've reached the menu item limit for the {$currentPlan} plan. Upgrade to add more menu items.",
            'tables' => "You've reached the table limit for the {$currentPlan} plan. Upgrade to add more tables.",
            'staff' => "You've reached the staff limit for the {$currentPlan} plan. Upgrade to add more staff members.",
            'managers' => "You've reached the manager limit for the {$currentPlan} plan. Upgrade to add more managers.",
            default => 'You\'ve reached the limit for your current plan. Please upgrade to continue.',
        };
    }

    public function createSubscription(Restaurant $restaurant, int $planId, string $paymentMethod): Subscription
    {
        return DB::transaction(function () use ($restaurant, $planId, $paymentMethod) {
            $restaurant->activeSubscription()->update(['status' => 'cancelled']);

            $plan = Plan::findOrFail($planId);

            $subscription = Subscription::create([
                'restaurant_id' => $restaurant->id,
                'plan_id' => $planId,
                'status' => 'active',
                'starts_at' => now(),
                'expires_at' => $plan->billing_period === 'monthly'
                    ? now()->addMonth()
                    : now()->addYear(),
            ]);

            SubscriptionPayment::create([
                'subscription_id' => $subscription->id,
                'amount' => $plan->price,
                'payment_method' => $paymentMethod,
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            return $subscription;
        });
    }

    public function cancelSubscription(Restaurant $restaurant): bool
    {
        $subscription = $restaurant->activeSubscription;

        if (! $subscription) {
            return false;
        }

        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return true;
    }

    public function isPlanFeatureEnabled(Restaurant $restaurant, string $featureSlug): bool
    {
        $subscription = $restaurant->activeSubscription;

        if (! $subscription) {
            return false;
        }

        return $subscription->plan->features()
            ->where('is_enabled', true)
            ->whereHas('feature', fn($q) => $q->where('slug', $featureSlug))
            ->exists();
    }
}
