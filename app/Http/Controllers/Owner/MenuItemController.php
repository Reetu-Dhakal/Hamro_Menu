<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Menu\StoreMenuItemRequest;
use App\Models\MenuItem;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class MenuItemController extends BaseController
{
    public function index(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();
        $query = $restaurant->menuItems()->with('category')->orderBy('sort_order');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $menuItems = $query->paginate(20);
        $categories = $restaurant->categories()->orderBy('sort_order')->get();

        return view('owner.menu-items.index', compact('restaurant', 'menuItems', 'categories'));
    }

    public function store(StoreMenuItemRequest $request, SubscriptionService $subscriptionService)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        if ($subscriptionService->hasReachedLimit($restaurant, 'menu_items')) {
            return redirect()->route('dashboard.owner.menu-items.index')
                ->with('error', $subscriptionService->getUpgradeMessage($restaurant, 'menu_items'));
        }

        $data = $request->validated();
        $data['restaurant_id'] = $restaurant->id;
        $data['slug'] = $this->generateSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'menu-items');
        }

        MenuItem::create($data);

        return redirect()->route('dashboard.owner.menu-items.index')
            ->with('success', 'Menu item created successfully.');
    }

    public function update(StoreMenuItemRequest $request, MenuItem $menuItem)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($menuItem->restaurant_id === $restaurant->id, 403);

        $data = $request->validated();
        unset($data['restaurant_id']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'menu-items');
        }

        $menuItem->update($data);

        return redirect()->route('dashboard.owner.menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($menuItem->restaurant_id === $restaurant->id, 403);

        $menuItem->delete();

        return redirect()->route('dashboard.owner.menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }

    public function toggleAvailability(MenuItem $menuItem)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($menuItem->restaurant_id === $restaurant->id, 403);

        $menuItem->update(['is_available' => ! $menuItem->is_available]);

        return back()->with('success', 'Menu item availability updated.');
    }

    public function reorder(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:menu_items,id',
            'order.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->order as $item) {
            MenuItem::where('id', $item['id'])
                ->where('restaurant_id', $restaurant->id)
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
