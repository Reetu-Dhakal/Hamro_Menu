<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseController;
use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use App\Models\Category;
use App\Models\MenuItem;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OnboardingController extends BaseController
{
    public function show()
    {
        $restaurant = auth()->user()->ownedRestaurants()->first();
        $step = $this->getCurrentStep($restaurant);

        return view('owner.onboarding.show', compact('restaurant', 'step'));
    }

    public function storeRestaurant(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cuisine' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $restaurant = Restaurant::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'slug' => $this->generateSlug($request->name),
            'description' => $request->description,
            'cuisine' => $request->cuisine,
            'address' => $request->address,
            'city' => $request->city,
            'phone' => $request->phone,
            'email' => $request->email,
            'is_active' => true,
        ]);

        return redirect()->route('dashboard.onboarding')->with('success', 'Restaurant created.');
    }

    public function storeBranding(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            $restaurant->update(['logo' => $this->uploadImage($request->file('logo'), 'restaurants/logos')]);
        }

        if ($request->hasFile('cover_image')) {
            $restaurant->update(['cover_image' => $this->uploadImage($request->file('cover_image'), 'restaurants/covers')]);
        }

        return redirect()->route('dashboard.onboarding')->with('success', 'Branding updated.');
    }

    public function selectPlan(Request $request, SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $subscriptionService->createSubscription($restaurant, $request->plan_id, 'demo');

        return redirect()->route('dashboard.onboarding')->with('success', 'Plan selected.');
    }

    public function storeMenuCategory(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Category::create([
            'restaurant_id' => $restaurant->id,
            'name' => $request->name,
            'slug' => $this->generateSlug($request->name),
            'description' => $request->description,
            'sort_order' => $restaurant->categories()->count(),
            'is_active' => true,
        ]);

        return redirect()->route('dashboard.onboarding')->with('success', 'Category created.');
    }

    public function storeMenuItem(Request $request, SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($subscriptionService->hasReachedLimit($restaurant, 'menu_items')) {
            return redirect()->route('dashboard.onboarding')
                ->with('error', 'Menu item limit reached for current plan.');
        }

        $data = [
            'restaurant_id' => $restaurant->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $this->generateSlug($request->name),
            'price' => $request->price,
            'description' => $request->description,
            'is_available' => true,
            'sort_order' => $restaurant->menuItems()->where('category_id', $request->category_id)->count(),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'menu-items');
        }

        MenuItem::create($data);

        return redirect()->route('dashboard.onboarding')->with('success', 'Menu item added.');
    }

    public function storeTables(Request $request, SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'tables' => 'required|array|min:1',
            'tables.*.name' => 'nullable|string|max:255',
            'tables.*.number' => 'required|integer|min:1',
            'tables.*.capacity' => 'required|integer|min:1|max:100',
        ]);

        foreach ($request->tables as $tableData) {
            if ($subscriptionService->hasReachedLimit($restaurant, 'tables')) {
                break;
            }

            RestaurantTable::create([
                'restaurant_id' => $restaurant->id,
                'name' => $tableData['name'] ?? null,
                'number' => $tableData['number'],
                'capacity' => $tableData['capacity'],
                'qr_code' => Str::random(32),
                'is_active' => true,
                'status' => 'available',
            ]);
        }

        return redirect()->route('dashboard.onboarding')->with('success', 'Tables created.');
    }

    public function complete()
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $restaurant->update(['timezone' => config('app.timezone')]);

        return redirect()->route('dashboard.owner.dashboard')->with('success', 'Onboarding complete! Welcome to your dashboard.');
    }

    protected function getCurrentStep(?Restaurant $restaurant): int
    {
        if (! $restaurant) {
            return 1;
        }

        if (! $restaurant->logo && ! $restaurant->cover_image) {
            return 2;
        }

        if (! $restaurant->activeSubscription) {
            return 3;
        }

        if ($restaurant->categories()->count() === 0) {
            return 5;
        }

        if ($restaurant->menuItems()->count() === 0) {
            return 6;
        }

        if ($restaurant->tables()->count() === 0) {
            return 7;
        }

        return 8;
    }
}
