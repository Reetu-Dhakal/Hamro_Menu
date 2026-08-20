<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class CustomerRestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::where('is_active', true)
            ->with('activeSubscription.plan')
            ->latest()
            ->paginate(12);

        return view('customer.restaurants', compact('restaurants'));
    }

    public function show($slug)
    {
        $restaurant = Restaurant::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'activeSubscription.plan',
                'posts' => fn ($q) => $q->active()->latest()->take(5),
                'categories' => fn ($q) => $q->active()->orderBy('sort_order'),
                'categories.menuItems' => fn ($q) => $q->available(),
            ])
            ->firstOrFail();

        $reviews = $restaurant->reviews()
            ->approved()
            ->latest()
            ->with('user')
            ->paginate(10);

        return view('customer.restaurant-show', compact('restaurant', 'reviews'));
    }
}
