<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Review;
use Illuminate\Http\Request;

class CustomerReviewController extends Controller
{
    public function store(Request $request, $slug)
    {
        $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:2000',
            'order_id' => 'nullable|exists:orders,id',
        ]);

        Review::create([
            'restaurant_id' => $restaurant->id,
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => true,
        ]);

        $avgRating = $restaurant->reviews()->approved()->avg('rating');
        $totalReviews = $restaurant->reviews()->approved()->count();
        $restaurant->update([
            'rating' => round($avgRating, 1),
            'total_reviews' => $totalReviews,
        ]);

        return back()->with('success', 'Review submitted successfully.');
    }

    public function reply(Request $request, Review $review)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($review->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'owner_reply' => 'required|string|max:2000',
        ]);

        $review->update(['owner_reply' => $request->owner_reply]);

        return back()->with('success', 'Reply submitted.');
    }
}
