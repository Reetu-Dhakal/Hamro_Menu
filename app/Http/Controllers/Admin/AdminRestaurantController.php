<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class AdminRestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::with('owner');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('city', 'like', "%{$request->search}%")
                    ->orWhere('cuisine', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $restaurants = $query->latest()->paginate(20);

        return view('admin.restaurants.index', compact('restaurants'));
    }

    public function show(Restaurant $restaurant)
    {
        $restaurant->load(['owner', 'activeSubscription.plan', 'categories', 'menuItems']);

        return view('admin.restaurants.show', compact('restaurant'));
    }

    public function toggleActive(Restaurant $restaurant)
    {
        $restaurant->update(['is_active' => ! $restaurant->is_active]);

        $status = $restaurant->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Restaurant {$status}.");
    }

    public function toggleFeatured(Restaurant $restaurant)
    {
        $restaurant->update(['is_featured' => ! $restaurant->is_featured]);

        $status = $restaurant->is_featured ? 'featured' : 'unfeatured';

        return back()->with('success', "Restaurant {$status}.");
    }
}
