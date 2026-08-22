<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Menu\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    public function index()
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();
        $categories = $restaurant->categories()->orderBy('sort_order')->get();

        return view('owner.categories.index', compact('restaurant', 'categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $data = $request->validated();
        $data['restaurant_id'] = $restaurant->id;
        $data['slug'] = $this->generateSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'categories');
        }

        Category::create($data);

        return redirect()->route('dashboard.owner.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($category->restaurant_id === $restaurant->id, 403);

        $data = $request->validated();
        unset($data['restaurant_id']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'categories');
        }

        $category->update($data);

        return redirect()->route('dashboard.owner.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($category->restaurant_id === $restaurant->id, 403);

        $category->delete();

        return redirect()->route('dashboard.owner.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:categories,id',
            'order.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->order as $item) {
            Category::where('id', $item['id'])
                ->where('restaurant_id', $restaurant->id)
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
