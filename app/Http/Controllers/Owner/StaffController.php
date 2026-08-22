<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\RestaurantUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    public function index()
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();
        $staff = $restaurant->users()
            ->wherePivot('role', 'staff')
            ->withPivot('is_active')
            ->get();

        return view('owner.staff.index', compact('restaurant', 'staff'));
    }

    public function store(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
        ]);

        $password = Str::random(10);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($password),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $restaurant->users()->attach($user->id, [
            'role' => 'staff',
            'is_active' => true,
        ]);

        return redirect()->route('dashboard.owner.staff.index')
            ->with('success', "Staff member added. Temporary password: {$password}");
    }

    public function update(Request $request, User $staff)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless(
            $restaurant->users()->where('users.id', $staff->id)->exists(),
            403
        );

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|max:255|unique:users,email,{$staff->id}",
            'phone' => 'nullable|string|max:20',
        ]);

        $staff->update($request->only('name', 'email', 'phone'));

        return redirect()->route('dashboard.owner.staff.index')
            ->with('success', 'Staff member updated.');
    }

    public function destroy(User $staff)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $restaurant->users()->detach($staff->id);

        return redirect()->route('dashboard.owner.staff.index')
            ->with('success', 'Staff member removed.');
    }

    public function toggleStatus(User $staff)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $pivot = RestaurantUser::where('restaurant_id', $restaurant->id)
            ->where('user_id', $staff->id)
            ->first();

        abort_unless($pivot, 403);

        $pivot->update(['is_active' => ! $pivot->is_active]);

        return back()->with('success', 'Staff status updated.');
    }
}
