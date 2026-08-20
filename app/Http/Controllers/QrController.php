<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class QrController extends Controller
{
    public function handle(string $restaurantSlug, string $tableCode)
    {
        $restaurant = Restaurant::where('slug', $restaurantSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $table = RestaurantTable::where('restaurant_id', $restaurant->id)
            ->where('qr_code', $tableCode)
            ->where('is_active', true)
            ->firstOrFail();

        session(['qr_table_id' => $table->id]);

        return redirect()->route('customer.menu', [
            'slug' => $restaurant->slug,
            'table' => $table->id,
        ]);
    }
}
