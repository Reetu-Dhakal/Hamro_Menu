<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();
        $subscription = $restaurant->activeSubscription;
        $plans = Plan::where('is_active', true)->with('features.feature')->orderBy('sort_order')->get();

        return view('owner.subscription.index', compact('restaurant', 'subscription', 'plans'));
    }

    public function changePlan(Request $request, SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $subscriptionService->createSubscription($restaurant, $request->plan_id, 'demo');

        return redirect()->route('dashboard.owner.subscription.index')
            ->with('success', 'Plan changed successfully.');
    }

    public function cancel(SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $subscriptionService->cancelSubscription($restaurant);

        return redirect()->route('dashboard.owner.subscription.index')
            ->with('success', 'Subscription cancelled successfully.');
    }
}
