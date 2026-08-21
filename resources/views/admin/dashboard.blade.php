@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Primary Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#333]/70">Total Restaurants</p>
                    <p class="text-2xl font-bold text-[#3D2100] mt-1">{{ $totalRestaurants ?? 0 }}</p>
                </div>
                <div class="w-11 h-11 bg-[#607456]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="flex items-center gap-1 mt-3">
                @if(($restaurantsGrowth ?? 0) >= 0)
                    <span class="text-xs font-semibold text-green-600 flex items-center gap-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        {{ $restaurantsGrowth ?? 0 }}%
                    </span>
                @else
                    <span class="text-xs font-semibold text-red-500 flex items-center gap-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        {{ abs($restaurantsGrowth ?? 0) }}%
                    </span>
                @endif
                <span class="text-xs text-[#333]/50">vs last month</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#EEE0CC] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#333]/70">Active Subscriptions</p>
                    <p class="text-2xl font-bold text-[#3D2100] mt-1">{{ $activeSubscriptions ?? 0 }}</p>
                </div>
                <div class="w-11 h-11 bg-[#607456]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="w-full bg-[#EEE0CC] rounded-full h-1.5">
                    <div class="bg-[#607456] h-1.5 rounded-full" style="width: {{ $subscriptionRate ?? 0 }}%"></div>
                </div>
                <p class="text-xs text-[#333]/50 mt-1">{{ $subscriptionRate ?? 0 }}% conversion rate</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#EEE0CC] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#333]/70">Monthly Revenue</p>
                    <p class="text-2xl font-bold text-[#3D2100] mt-1">Rs. {{ number_format($monthlyRevenue ?? 0) }}</p>
                </div>
                <div class="w-11 h-11 bg-[#607456]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="flex items-center gap-1 mt-3">
                @if(($revenueGrowth ?? 0) >= 0)
                    <span class="text-xs font-semibold text-green-600 flex items-center gap-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        {{ $revenueGrowth ?? 0 }}%
                    </span>
                @else
                    <span class="text-xs font-semibold text-red-500 flex items-center gap-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        {{ abs($revenueGrowth ?? 0) }}%
                    </span>
                @endif
                <span class="text-xs text-[#333]/50">vs last month</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#EEE0CC] p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#333]/70">Total Orders</p>
                    <p class="text-2xl font-bold text-[#3D2100] mt-1">{{ number_format($totalOrders ?? 0) }}</p>
                </div>
                <div class="w-11 h-11 bg-[#607456]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
            <div class="flex items-center gap-1 mt-3">
                @if(($ordersGrowth ?? 0) >= 0)
                    <span class="text-xs font-semibold text-green-600 flex items-center gap-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        {{ $ordersGrowth ?? 0 }}%
                    </span>
                @else
                    <span class="text-xs font-semibold text-red-500 flex items-center gap-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        {{ abs($ordersGrowth ?? 0) }}%
                    </span>
                @endif
                <span class="text-xs text-[#333]/50">vs last month</span>
            </div>
        </div>
    </div>

    {{-- Secondary Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 lg:gap-6">
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Pending Approvals</p>
                    <p class="text-lg font-bold text-[#3D2100]">{{ $pendingApprovals ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Active Users</p>
                    <p class="text-lg font-bold text-[#3D2100]">{{ $activeUsers ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Free Plans</p>
                    <p class="text-lg font-bold text-[#3D2100]">{{ $freePlans ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-[#607456]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Paid Plans</p>
                    <p class="text-lg font-bold text-[#3D2100]">{{ $paidPlans ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Revenue Trend --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-base font-semibold text-[#3D2100] mb-6">Revenue Trend</h3>
            <div class="flex items-end gap-3 h-48">
                @php
                    $revenueData = $revenueTrend ?? [12000, 19000, 15000, 25000, 22000, 30000];
                    $months = $revenueMonths ?? ['Jan','Feb','Mar','Apr','May','Jun'];
                    $maxRevenue = max($revenueData) ?: 1;
                @endphp
                @foreach($revenueData as $index => $revenue)
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <span class="text-xs font-medium text-[#333]/70">Rs.{{ number_format($revenue / 1000) }}k</span>
                        <div class="w-full bg-[#607456] rounded-t-md transition-all duration-500 hover:bg-[#607456]/80" style="height: {{ ($revenue / $maxRevenue) * 100 }}%"></div>
                        <span class="text-xs text-[#333]/50">{{ $months[$index] ?? '' }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- New Registrations --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
            <h3 class="text-base font-semibold text-[#3D2100] mb-6">New Registrations</h3>
            <div class="flex items-end gap-3 h-48">
                @php
                    $registrationData = $registrationsTrend ?? [5, 8, 12, 7, 15, 10];
                    $maxReg = max($registrationData) ?: 1;
                @endphp
                @foreach($registrationData as $index => $count)
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <span class="text-xs font-medium text-[#333]/70">{{ $count }}</span>
                        <div class="w-full bg-[#EEE0CC] rounded-t-md transition-all duration-500 hover:bg-[#EEE0CC]/80 border border-[#607456]/30" style="height: {{ ($count / $maxReg) * 100 }}%"></div>
                        <span class="text-xs text-[#333]/50">{{ $months[$index] ?? '' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Registrations --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#EEE0CC] flex items-center justify-between">
                <h3 class="text-base font-semibold text-[#3D2100]">Recent Registrations</h3>
                <a href="{{ url('/dashboard/admin/restaurants') }}" class="text-xs font-medium text-[#607456] hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#EEE0CC]/30">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Owner</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Plan</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEE0CC]">
                        @forelse($recentRestaurants ?? [] as $restaurant)
                            <tr class="hover:bg-[#EEE0CC]/10">
                                <td class="px-5 py-3 font-medium text-[#3D2100]">{{ $restaurant->name }}</td>
                                <td class="px-5 py-3 text-[#333]/70">{{ $restaurant->owner->name ?? 'N/A' }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-[#607456]/10 text-[#607456]">{{ $restaurant->plan->name ?? 'Free' }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    @if($restaurant->status === 'active')
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                                    @elseif($restaurant->status === 'pending')
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-[#333]/60">{{ $restaurant->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-[#333]/40">No recent registrations</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Subscriptions --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#EEE0CC] flex items-center justify-between">
                <h3 class="text-base font-semibold text-[#3D2100]">Recent Subscriptions</h3>
                <a href="{{ url('/dashboard/admin/subscriptions') }}" class="text-xs font-medium text-[#607456] hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#EEE0CC]/30">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Plan</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Amount</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEE0CC]">
                        @forelse($recentSubscriptions ?? [] as $sub)
                            <tr class="hover:bg-[#EEE0CC]/10">
                                <td class="px-5 py-3 font-medium text-[#3D2100]">{{ $sub->restaurant->name ?? 'N/A' }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-[#607456]/10 text-[#607456]">{{ $sub->plan->name ?? 'N/A' }}</span>
                                </td>
                                <td class="px-5 py-3 font-medium text-[#3D2100]">Rs. {{ number_format($sub->amount ?? 0) }}</td>
                                <td class="px-5 py-3 text-[#333]/60">{{ ($sub->created_at ?? now())->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-[#333]/40">No recent subscriptions</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
        <h3 class="text-base font-semibold text-[#3D2100] mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ url('/dashboard/admin/restaurants') }}" class="flex items-center gap-3 p-4 rounded-xl border border-[#EEE0CC] hover:border-[#607456]/40 hover:bg-[#607456]/5 transition-all group">
                <div class="w-10 h-10 bg-[#607456]/10 rounded-lg flex items-center justify-center group-hover:bg-[#607456]/20 transition-colors">
                    <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#3D2100] text-sm">View All Restaurants</p>
                    <p class="text-xs text-[#333]/50">Manage restaurant listings</p>
                </div>
            </a>
            <a href="{{ url('/dashboard/admin/plans') }}" class="flex items-center gap-3 p-4 rounded-xl border border-[#EEE0CC] hover:border-[#607456]/40 hover:bg-[#607456]/5 transition-all group">
                <div class="w-10 h-10 bg-[#607456]/10 rounded-lg flex items-center justify-center group-hover:bg-[#607456]/20 transition-colors">
                    <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#3D2100] text-sm">Manage Plans</p>
                    <p class="text-xs text-[#333]/50">Create and edit plans</p>
                </div>
            </a>
            <a href="{{ url('/dashboard/admin/payments') }}" class="flex items-center gap-3 p-4 rounded-xl border border-[#EEE0CC] hover:border-[#607456]/40 hover:bg-[#607456]/5 transition-all group">
                <div class="w-10 h-10 bg-[#607456]/10 rounded-lg flex items-center justify-center group-hover:bg-[#607456]/20 transition-colors">
                    <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#3D2100] text-sm">View Payments</p>
                    <p class="text-xs text-[#333]/50">Payment history & reports</p>
                </div>
            </a>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // Auto-refresh functionality
    setInterval(function() {
        // Can add real-time updates here
    }, 30000);
</script>
@endsection
