<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $featuredRestaurants = Restaurant::where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $popularRestaurants = Restaurant::where('is_active', true)
            ->orderByDesc('total_reviews')
            ->take(6)
            ->get();

        $recentRestaurants = Restaurant::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $plans = Plan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('landing', compact('featuredRestaurants', 'popularRestaurants', 'recentRestaurants', 'plans'));
    }

    public function restaurants()
    {
        $restaurants = Restaurant::where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('landing.restaurants', compact('restaurants'));
    }

    public function pricing()
    {
        $plans = Plan::where('is_active', true)
            ->with('features.feature')
            ->orderBy('sort_order')
            ->get();

        return view('landing.pricing', compact('plans'));
    }

    public function howItWorks()
    {
        return view('landing.how-it-works');
    }
}
