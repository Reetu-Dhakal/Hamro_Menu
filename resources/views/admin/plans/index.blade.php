@extends('layouts.dashboard')

@section('title', 'Subscription Plans')
@section('page-title', 'Subscription Plans')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#3D2100]">Subscription Plans</h2>
            <p class="text-sm text-[#333]/60 mt-0.5">Manage subscription plans and pricing</p>
        </div>
        <a href="{{ url('/dashboard/admin/plans/create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Plan
        </a>
    </div>

    {{-- Plans Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($plans ?? [] as $plan)
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden hover:shadow-lg transition-shadow">
                {{-- Plan Header --}}
                <div class="p-6 border-b border-[#EEE0CC]">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-[#3D2100]">{{ $plan->name }}</h3>
                        <div class="flex items-center gap-2">
                            @if($plan->is_popular)
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-[#607456]/10 text-[#607456]">Popular</span>
                            @endif
                            @if($plan->is_active)
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Inactive</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-bold text-[#3D2100]">Rs. {{ number_format($plan->price ?? 0) }}</span>
                        <span class="text-sm text-[#333]/50">/{{ $plan->billing_period === 'yearly' ? 'year' : 'month' }}</span>
                    </div>
                    @if($plan->description)
                        <p class="text-sm text-[#333]/60 mt-2">{{ $plan->description }}</p>
                    @endif
                </div>

                {{-- Plan Limits --}}
                <div class="p-6 border-b border-[#EEE0CC]">
                    <p class="text-xs font-semibold text-[#3D2100] uppercase tracking-wider mb-3">Limits</p>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-[#333]/60">Menu Items</span>
                            <span class="font-medium text-[#3D2100]">{{ $plan->menu_items_limit ?? 'Unlimited' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-[#333]/60">Tables</span>
                            <span class="font-medium text-[#3D2100]">{{ $plan->tables_limit ?? 'Unlimited' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-[#333]/60">Staff</span>
                            <span class="font-medium text-[#3D2100]">{{ $plan->staff_limit ?? 'Unlimited' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Plan Features --}}
                <div class="p-6 border-b border-[#EEE0CC]">
                    <p class="text-xs font-semibold text-[#3D2100] uppercase tracking-wider mb-3">Features</p>
                    <p class="text-sm text-[#607456] font-medium">{{ $plan->features_count ?? $plan->features->count() ?? 0 }} features included</p>
                </div>

                {{-- Plan Actions --}}
                <div class="p-6 flex items-center gap-3">
                    <a href="{{ url('/dashboard/admin/plans/' . $plan->id . '/edit') }}" class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:border-[#607456]/40 hover:bg-[#607456]/5 transition-all text-[#333]/70">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </a>
                    <form method="POST" action="{{ url('/dashboard/admin/plans/' . $plan->id) }}" onsubmit="return confirm('Are you sure you want to delete this plan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2.5 text-sm font-medium rounded-lg border border-red-200 hover:bg-red-50 hover:border-red-300 transition-all text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-xl border border-[#EEE0CC] p-12 text-center">
                    <svg class="w-16 h-16 text-[#333]/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p class="font-medium text-[#3D2100]">No plans created yet</p>
                    <p class="text-sm text-[#333]/50 mt-1">Create your first subscription plan to get started.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
