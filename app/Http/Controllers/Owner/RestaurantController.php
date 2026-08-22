<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Restaurant\UpdateRestaurantRequest;
use Illuminate\Http\Request;

class RestaurantController extends BaseController
{
    public function edit()
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        return view('owner.restaurant.edit', compact('restaurant'));
    }

    public function update(UpdateRestaurantRequest $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadImage($request->file('logo'), 'restaurants/logos');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->uploadImage($request->file('cover_image'), 'restaurants/covers');
        }

        $restaurant->update($data);

        return redirect()->route('dashboard.owner.restaurant.edit')
            ->with('success', 'Restaurant updated successfully.');
    }

    public function updateBranding(Request $request)
    {
        $request->validate([
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        if ($request->hasFile('logo')) {
            $restaurant->update([
                'logo' => $this->uploadImage($request->file('logo'), 'restaurants/logos'),
            ]);
        }

        if ($request->hasFile('cover_image')) {
            $restaurant->update([
                'cover_image' => $this->uploadImage($request->file('cover_image'), 'restaurants/covers'),
            ]);
        }

        return redirect()->route('dashboard.owner.restaurant.edit')
            ->with('success', 'Branding updated successfully.');
    }
}
