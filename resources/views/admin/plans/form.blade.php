@extends('layouts.dashboard')

@section('title', isset($plan) ? 'Edit Plan' : 'Create Plan')
@section('page-title', isset($plan) ? 'Edit Plan' : 'Create Plan')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Back Link --}}
    <a href="{{ url('/dashboard/admin/plans') }}" class="inline-flex items-center gap-2 text-sm text-[#607456] hover:underline font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Plans
    </a>

    <form method="POST" action="{{ isset($plan) ? url('/dashboard/admin/plans/' . $plan->id) : url('/dashboard/admin/plans') }}" class="space-y-6">
        @csrf
        @if(isset($plan))
            @method('PUT')
        @endif

        {{-- Basic Info --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-lg font-bold text-[#3D2100] mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-[#3D2100] mb-1">Plan Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $plan->name ?? '') }}" required
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none"
                        placeholder="e.g., Basic, Premium, Enterprise">
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="slug" class="block text-sm font-medium text-[#3D2100] mb-1">Slug</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $plan->slug ?? '') }}"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-gray-50"
                        placeholder="auto-generated-from-name">
                    @error('slug') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-[#3D2100] mb-1">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none resize-none"
                        placeholder="Describe what this plan includes...">{{ old('description', $plan->description ?? '') }}</textarea>
                    @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-lg font-bold text-[#3D2100] mb-4">Pricing</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-medium text-[#3D2100] mb-1">Price (Rs.)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $plan->price ?? 0) }}" min="0" step="1" required
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="billing_period" class="block text-sm font-medium text-[#3D2100] mb-1">Billing Period</label>
                    <select name="billing_period" id="billing_period" required
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-white">
                        <option value="monthly" {{ old('billing_period', $plan->billing_period ?? 'monthly') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="yearly" {{ old('billing_period', $plan->billing_period ?? '') === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('billing_period') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Limits --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-lg font-bold text-[#3D2100] mb-4">Limits</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="menu_items_limit" class="block text-sm font-medium text-[#3D2100] mb-1">Menu Items Limit</label>
                    <input type="number" name="menu_items_limit" id="menu_items_limit" value="{{ old('menu_items_limit', $plan->menu_items_limit ?? 50) }}" min="0"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('menu_items_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tables_limit" class="block text-sm font-medium text-[#3D2100] mb-1">Tables Limit</label>
                    <input type="number" name="tables_limit" id="tables_limit" value="{{ old('tables_limit', $plan->tables_limit ?? 10) }}" min="0"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('tables_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="staff_limit" class="block text-sm font-medium text-[#3D2100] mb-1">Staff Limit</label>
                    <input type="number" name="staff_limit" id="staff_limit" value="{{ old('staff_limit', $plan->staff_limit ?? 5) }}" min="0"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('staff_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="managers_limit" class="block text-sm font-medium text-[#3D2100] mb-1">Managers Limit</label>
                    <input type="number" name="managers_limit" id="managers_limit" value="{{ old('managers_limit', $plan->managers_limit ?? 1) }}" min="0"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('managers_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="storage_limit" class="block text-sm font-medium text-[#3D2100] mb-1">Storage (MB)</label>
                    <input type="number" name="storage_limit" id="storage_limit" value="{{ old('storage_limit', $plan->storage_limit ?? 100) }}" min="0"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('storage_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Features --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-lg font-bold text-[#3D2100] mb-4">Features</h3>
            @php
                $selectedFeatures = old('features', isset($plan) ? $plan->features->pluck('id')->toArray() : []);
                $featureCategories = $featureCategories ?? [];
            @endphp
            <div class="space-y-4">
                @forelse($featureCategories as $category)
                    <div class="border border-[#EEE0CC] rounded-lg p-4">
                        <p class="text-sm font-semibold text-[#3D2100] mb-3">{{ $category->name }}</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($category->features ?? [] as $feature)
                                <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg hover:bg-[#EEE0CC]/20 transition-colors">
                                    <input type="checkbox" name="features[]" value="{{ $feature->id }}"
                                        {{ in_array($feature->id, $selectedFeatures) ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#607456] border-[#333]/30 rounded focus:ring-[#607456]/20">
                                    <span class="text-sm text-[#333]/70">{{ $feature->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#333]/40 text-center py-4">No feature categories available</p>
                @endforelse
            </div>
            @error('features') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Settings --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-lg font-bold text-[#3D2100] mb-4">Settings</h3>
            <div class="space-y-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}
                        class="w-5 h-5 text-[#607456] border-[#333]/30 rounded focus:ring-[#607456]/20">
                    <div>
                        <p class="text-sm font-medium text-[#3D2100]">Active</p>
                        <p class="text-xs text-[#333]/50">Make this plan available for selection</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_popular" value="0">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $plan->is_popular ?? false) ? 'checked' : '' }}
                        class="w-5 h-5 text-[#607456] border-[#333]/30 rounded focus:ring-[#607456]/20">
                    <div>
                        <p class="text-sm font-medium text-[#3D2100]">Popular</p>
                        <p class="text-xs text-[#333]/50">Highlight this plan as popular/recommended</p>
                    </div>
                </label>
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-[#3D2100] mb-1">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $plan->sort_order ?? 0) }}" min="0"
                        class="w-full max-w-xs px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                    @error('sort_order') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/dashboard/admin/plans') }}" class="px-6 py-2.5 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:bg-[#EEE0CC]/20 transition-all text-[#333]/70">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">
                {{ isset($plan) ? 'Update Plan' : 'Create Plan' }}
            </button>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('name').addEventListener('input', function() {
        const slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection
