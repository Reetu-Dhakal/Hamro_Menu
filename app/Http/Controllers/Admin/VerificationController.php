<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class VerificationController extends BaseController
{
    public function index(Request $request)
    {
        $query = Restaurant::with('owner');

        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['pending', 'rejected']);
        }

        $restaurants = $query->latest('submitted_at')->paginate(15);

        $pendingCount = Restaurant::pending()->count();
        $rejectedCount = Restaurant::rejected()->count();
        $approvedToday = Restaurant::where('status', 'active')
            ->whereDate('verified_at', today())
            ->count();

        return view('admin.verifications.index', compact('restaurants', 'pendingCount', 'rejectedCount', 'approvedToday'));
    }

    public function show(Restaurant $restaurant)
    {
        $restaurant->load('owner', 'activeSubscription.plan', 'categories', 'menuItems');

        return view('admin.verifications.show', compact('restaurant'));
    }

    public function approve(Restaurant $restaurant)
    {
        $restaurant->update([
            'status' => 'active',
            'is_active' => true,
            'is_verified' => true,
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()->route('dashboard.admin.verifications.index')
            ->with('success', "{$restaurant->name} has been approved and is now live.");
    }

    public function reject(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $restaurant->update([
            'status' => 'rejected',
            'is_active' => false,
            'is_verified' => false,
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('dashboard.admin.verifications.index')
            ->with('success', "{$restaurant->name} verification has been rejected.");
    }
}
