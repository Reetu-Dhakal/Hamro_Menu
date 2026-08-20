<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class CustomerFavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
        ]);

        $existing = Favorite::where('user_id', auth()->id())
            ->where('favorable_type', Restaurant::class)
            ->where('favorable_id', $request->restaurant_id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from favorites.');
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'favorable_type' => Restaurant::class,
            'favorable_id' => $request->restaurant_id,
        ]);

        return back()->with('success', 'Added to favorites.');
    }
}
