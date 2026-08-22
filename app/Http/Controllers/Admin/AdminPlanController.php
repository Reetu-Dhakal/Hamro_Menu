<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class AdminPlanController extends Controller
{
    public function index()
    {
        $plans = Plan::with('features.feature')->orderBy('sort_order')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        $features = \App\Models\Feature::orderBy('name')->get();

        return view('admin.plans.form', compact('features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:plans,slug',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'billing_period' => 'required|in:monthly,yearly',
            'menu_item_limit' => 'required|integer|min:-1',
            'table_limit' => 'required|integer|min:-1',
            'staff_limit' => 'required|integer|min:-1',
            'manager_limit' => 'required|integer|min:-1',
            'storage_limit_mb' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'features' => 'nullable|array',
            'features.*' => 'exists:features,id',
        ]);

        $plan = Plan::create($request->only(
            'name', 'slug', 'description', 'price', 'billing_period',
            'menu_item_limit', 'table_limit', 'staff_limit', 'manager_limit',
            'storage_limit_mb', 'is_active', 'is_popular', 'sort_order'
        ));

        if ($request->has('features')) {
            foreach ($request->features as $featureId) {
                $plan->features()->create([
                    'feature_id' => $featureId,
                    'is_enabled' => true,
                ]);
            }
        }

        return redirect()->route('dashboard.admin.plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit(Plan $plan)
    {
        $plan->load('features');
        $features = \App\Models\Feature::orderBy('name')->get();

        return view('admin.plans.form', compact('plan', 'features'));
    }

    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:plans,slug,{$plan->id}",
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'billing_period' => 'required|in:monthly,yearly',
            'menu_item_limit' => 'required|integer|min:-1',
            'table_limit' => 'required|integer|min:-1',
            'staff_limit' => 'required|integer|min:-1',
            'manager_limit' => 'required|integer|min:-1',
            'storage_limit_mb' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'features' => 'nullable|array',
            'features.*' => 'exists:features,id',
        ]);

        $plan->update($request->only(
            'name', 'slug', 'description', 'price', 'billing_period',
            'menu_item_limit', 'table_limit', 'staff_limit', 'manager_limit',
            'storage_limit_mb', 'is_active', 'is_popular', 'sort_order'
        ));

        $plan->features()->delete();
        if ($request->has('features')) {
            foreach ($request->features as $featureId) {
                $plan->features()->create([
                    'feature_id' => $featureId,
                    'is_enabled' => true,
                ]);
            }
        }

        return redirect()->route('dashboard.admin.plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(Plan $plan)
    {
        $plan->features()->delete();
        $plan->delete();

        return redirect()->route('dashboard.admin.plans.index')->with('success', 'Plan deleted successfully.');
    }
}
