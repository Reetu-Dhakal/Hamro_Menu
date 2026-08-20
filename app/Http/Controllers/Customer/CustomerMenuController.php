<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class CustomerMenuController extends Controller
{
    public function index(Request $request, $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = $restaurant->menuItems()
            ->available()
            ->with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        $menuItems = $query->orderBy('sort_order')->get();
        $categories = $restaurant->categories()->active()->orderBy('sort_order')->get();

        $tableId = session('qr_table_id');

        return view('customer.menu', compact('restaurant', 'menuItems', 'categories', 'tableId'));
    }

    public function show($slug, $itemSlug)
    {
        return redirect()->route('customer.menu', $slug)->with('highlight_item', $itemSlug);
    }
}
