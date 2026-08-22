<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseController;
use App\Models\RestaurantTable;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends BaseController
{
    public function index()
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();
        $tables = $restaurant->tables()->orderBy('number')->get();

        return view('owner.tables.index', compact('restaurant', 'tables'));
    }

    public function store(Request $request, SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        if ($subscriptionService->hasReachedLimit($restaurant, 'tables')) {
            return redirect()->route('dashboard.owner.tables.index')
                ->with('error', $subscriptionService->getUpgradeMessage($restaurant, 'tables'));
        }

        $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'number' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $table = RestaurantTable::create([
            'restaurant_id' => $restaurant->id,
            'name' => $request->name,
            'number' => $request->number,
            'capacity' => $request->capacity,
            'qr_code' => Str::random(32),
            'is_active' => true,
            'status' => 'available',
        ]);

        return redirect()->route('dashboard.owner.tables.index')
            ->with('success', "Table {$table->number} created successfully.");
    }

    public function update(Request $request, RestaurantTable $table)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($table->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'number' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $table->update($request->only('name', 'number', 'capacity'));

        return redirect()->route('dashboard.owner.tables.index')
            ->with('success', 'Table updated successfully.');
    }

    public function destroy(RestaurantTable $table)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($table->restaurant_id === $restaurant->id, 403);

        $table->delete();

        return redirect()->route('dashboard.owner.tables.index')
            ->with('success', 'Table deleted successfully.');
    }

    public function generateQr(RestaurantTable $table)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($table->restaurant_id === $restaurant->id, 403);

        $table->update(['qr_code' => Str::random(32)]);

        return back()->with('success', 'QR code regenerated successfully.');
    }

    public function downloadQr(RestaurantTable $table)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($table->restaurant_id === $restaurant->id, 403);

        $qrUrl = route('qr.handle', [
            'restaurantSlug' => $restaurant->slug,
            'tableCode' => $table->qr_code,
        ]);

        $qrImage = \QrCode::format('png')->size(300)->generate($qrUrl);

        $filename = "table-{$table->number}-qr.png";

        return response($qrImage)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function toggleStatus(RestaurantTable $table)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($table->restaurant_id === $restaurant->id, 403);

        $table->update(['is_active' => ! $table->is_active]);

        return back()->with('success', 'Table status updated.');
    }
}
