<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;

class AdminFeatureController extends Controller
{
    public function index()
    {
        $features = Feature::orderBy('name')->get();

        return view('admin.features.index', compact('features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:features,slug',
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:100',
        ]);

        Feature::create($request->only('name', 'slug', 'description', 'category'));

        return redirect()->route('dashboard.admin.features.index')->with('success', 'Feature created successfully.');
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:features,slug,{$feature->id}",
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:100',
        ]);

        $feature->update($request->only('name', 'slug', 'description', 'category'));

        return redirect()->route('dashboard.admin.features.index')->with('success', 'Feature updated successfully.');
    }

    public function destroy(Feature $feature)
    {
        $feature->plans()->detach();
        $feature->delete();

        return redirect()->route('dashboard.admin.features.index')->with('success', 'Feature deleted successfully.');
    }
}
