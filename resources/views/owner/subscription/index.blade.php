@extends('layouts.dashboard')

@section('title', 'Subscription')
@section('page-title', 'Subscription')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="{ showChangeModal: false, selectedPlan: null }">

    {{-- Page Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-serif font-bold text-brown-dark">Subscription</h2>
        <p class="text-sm text-brown-light/70 mt-1">Manage your subscription plan and usage.</p>
    </div>

    {{-- Current Plan Card --}}
    @if($subscription)
        @php $plan = $subscription->plan; @endphp
        <div class="bg-gradient-to-r from-olive to-olive-dark rounded-2xl p-6 sm:p-8 text-white mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-white">Current Plan</span>
                    </div>
                    <h3 class="text-2xl font-serif font-bold">{{ $plan->name }}</h3>
                    <p class="text-white/80 text-sm mt-1">
                        Rs. {{ number_format($plan->price, 0) }} / {{ $plan->billing_period === 'monthly' ? 'month' : 'year' }}
                    </p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-sm text-white/70">Next billing date</p>
                    <p class="font-medium">{{ $subscription->expires_at?->format('M d, Y') ?? 'N/A' }}</p>
                    @if($subscription->cancelled_at)
                        <p class="text-xs text-white/60 mt-1">Cancelled on {{ $subscription->cancelled_at->format('M d, Y') }}</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Usage Stats --}}
    @if($plan)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            {{-- Menu Items --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-medium text-brown-light">Menu Items</h4>
                    <span class="text-sm font-bold text-olive">{{ $restaurant->menuItems()->count() }} / {{ $plan->menu_item_limit }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    @php $pct = min(100, ($restaurant->menuItems()->count() / max(1, $plan->menu_item_limit)) * 100); @endphp
                    <div class="rounded-full h-2 transition-all {{ $pct > 90 ? 'bg-red-500' : 'bg-olive' }}" style="width: {{ $pct }}%"></div>
                </div>
            </div>

            {{-- Tables --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-medium text-brown-light">Tables</h4>
                    <span class="text-sm font-bold text-olive">{{ $restaurant->tables()->count() }} / {{ $plan->table_limit }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    @php $pct = min(100, ($restaurant->tables()->count() / max(1, $plan->table_limit)) * 100); @endphp
                    <div class="rounded-full h-2 transition-all {{ $pct > 90 ? 'bg-red-500' : 'bg-olive' }}" style="width: {{ $pct }}%"></div>
                </div>
            </div>

            {{-- Staff --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-medium text-brown-light">Staff Members</h4>
                    <span class="text-sm font-bold text-olive">{{ $restaurant->users()->count() }} / {{ $plan->staff_limit }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    @php $pct = min(100, ($restaurant->users()->count() / max(1, $plan->staff_limit)) * 100); @endphp
                    <div class="rounded-full h-2 transition-all {{ $pct > 90 ? 'bg-red-500' : 'bg-olive' }}" style="width: {{ $pct }}%"></div>
                </div>
            </div>
        </div>
    @endif

    {{-- Available Plans --}}
    <div class="mb-8">
        <h3 class="text-lg font-serif font-bold text-brown-dark mb-4">Available Plans</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($plans as $planItem)
                <div class="bg-white rounded-xl shadow-sm border {{ $subscription?->plan_id === $planItem->id ? 'border-olive ring-2 ring-olive/20' : 'border-gray-100' }} p-6 relative">
                    @if($subscription?->plan_id === $planItem->id)
                        <span class="absolute top-4 right-4 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-olive text-white">Current Plan</span>
                    @endif
                    @if($planItem->is_popular)
                        <span class="absolute top-4 right-4 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Popular</span>
                    @endif

                    <h4 class="font-serif font-bold text-brown-dark text-lg">{{ $planItem->name }}</h4>
                    <div class="mt-3 mb-4">
                        <span class="text-3xl font-bold text-brown-dark">Rs. {{ number_format($planItem->price, 0) }}</span>
                        <span class="text-sm text-brown-light/60">/ {{ $planItem->billing_period === 'monthly' ? 'month' : 'year' }}</span>
                    </div>

                    <p class="text-sm text-brown-light/60 mb-4">{{ $planItem->description }}</p>

                    {{-- Limits --}}
                    <div class="space-y-2 mb-6">
                        <div class="flex items-center gap-2 text-sm text-brown-light">
                            <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $planItem->menu_item_limit }} Menu Items
                        </div>
                        <div class="flex items-center gap-2 text-sm text-brown-light">
                            <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $planItem->table_limit }} Tables
                        </div>
                        <div class="flex items-center gap-2 text-sm text-brown-light">
                            <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $planItem->staff_limit }} Staff Members
                        </div>
                        <div class="flex items-center gap-2 text-sm text-brown-light">
                            <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $planItem->manager_limit }} Managers
                        </div>
                    </div>

                    {{-- Features --}}
                    @if($planItem->features->count() > 0)
                        <div class="border-t border-gray-100 pt-4 mb-4">
                            <p class="text-xs font-medium text-brown-light/50 uppercase tracking-wider mb-2">Features</p>
                            <div class="space-y-1.5">
                                @foreach($planItem->features as $pf)
                                    @if($pf->is_enabled)
                                        <div class="flex items-center gap-2 text-sm text-brown-light">
                                            <svg class="w-3.5 h-3.5 text-olive flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            {{ $pf->feature->name ?? $pf->slug }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($subscription?->plan_id !== $planItem->id)
                        <button @click="selectedPlan = {{ $planItem->toJson() }}; showChangeModal = true"
                            class="w-full px-4 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            {{ $subscription ? 'Switch to This Plan' : 'Select Plan' }}
                        </button>
                    @else
                        <div class="w-full px-4 py-2.5 bg-olive/10 text-olive text-sm font-medium rounded-lg text-center">
                            Your Current Plan
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Subscription History --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-serif font-bold text-brown-dark">Subscription History</h3>
        </div>
        <div class="p-6">
            @if($restaurant->subscriptions->count() > 0)
                <div class="space-y-3">
                    @foreach($restaurant->subscriptions()->with('plan')->latest()->get() as $sub)
                        <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                            <div>
                                <p class="text-sm font-medium text-brown-dark">{{ $sub->plan->name ?? 'Unknown Plan' }}</p>
                                <p class="text-xs text-brown-light/50">{{ $sub->starts_at?->format('M d, Y') }} - {{ $sub->expires_at?->format('M d, Y') ?? 'Ongoing' }}</p>
                            </div>
                            @php
                                $subStatusColors = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'expired' => 'bg-gray-100 text-gray-600',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $subStatusColors[$sub->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($sub->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-brown-light/50 text-center py-4">No subscription history.</p>
            @endif
        </div>
    </div>

    {{-- Change Plan Modal --}}
    <div x-show="showChangeModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="showChangeModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full mx-auto p-6"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                <div class="w-12 h-12 rounded-full bg-olive/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>

                <h3 class="text-lg font-serif font-bold text-brown-dark text-center mb-2">Change Plan?</h3>
                <p class="text-sm text-brown-light/70 text-center mb-6">
                    You are about to switch to <strong x-text="selectedPlan?.name"></strong> plan at Rs. <span x-text="selectedPlan?.price"></span> / month.
                </p>

                <div class="flex items-center gap-3 justify-center">
                    <button @click="showChangeModal = false" class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                        Cancel
                    </button>
                    <form action="{{ route('dashboard.owner.subscription.change') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan_id" :value="selectedPlan?.id">
                        <button type="submit" class="px-5 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            Confirm Change
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
