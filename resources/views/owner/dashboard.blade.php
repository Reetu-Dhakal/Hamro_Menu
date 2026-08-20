@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('sidebar-links')
<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <p class="px-4 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Main</p>
    <a href="{{ route('dashboard.owner.dashboard') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.dashboard') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="{{ route('dashboard.owner.restaurant.edit') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.restaurant.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        Restaurant Profile
    </a>
    <a href="{{ route('dashboard.owner.categories.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.categories.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        Menu Categories
    </a>
    <a href="{{ route('dashboard.owner.menu-items.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.menu-items.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        Menu Items
    </a>
    <a href="{{ route('dashboard.owner.tables.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.tables.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        Tables & QR
    </a>
    <a href="{{ route('dashboard.owner.orders.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.orders.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        Orders
    </a>
</div>

<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <p class="px-4 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Management</p>
    <a href="{{ route('dashboard.owner.staff.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.staff.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        Staff
    </a>
    <a href="{{ route('dashboard.owner.posts.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.posts.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
        Posts
    </a>
    <a href="{{ route('dashboard.owner.analytics.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.analytics.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        Analytics
    </a>
    <a href="{{ route('dashboard.owner.subscription.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.subscription.*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        Subscription
    </a>
</div>

<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <a href="{{ url('/') }}" class="sidebar-link sidebar-link-default">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Site
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="sidebar-link sidebar-link-default w-full text-left">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Logout
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-olive to-olive-dark rounded-2xl p-6 sm:p-8 text-white">
        <h2 class="text-2xl sm:text-3xl font-serif font-bold mb-2">
            Welcome back, {{ $restaurant->name }}!
        </h2>
        <p class="text-white/80 text-sm sm:text-base">
            Here's what's happening with your restaurant today.
        </p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

        {{-- Today's Orders --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-olive/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <span class="text-xs font-medium text-brown-light/70 uppercase tracking-wider">Today</span>
            </div>
            <p class="text-3xl font-bold text-brown-dark">{{ $analyticsData['total_orders'] ?? 0 }}</p>
            <p class="text-sm text-brown-light/70 mt-1">Total Orders</p>
        </div>

        {{-- Today's Revenue --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-brown-light/70 uppercase tracking-wider">Today</span>
            </div>
            <p class="text-3xl font-bold text-brown-dark">Rs. {{ number_format($analyticsData['total_revenue'] ?? 0, 0) }}</p>
            <p class="text-sm text-brown-light/70 mt-1">Revenue</p>
        </div>

        {{-- Pending Orders --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg {{ ($analyticsData['pending_orders'] ?? 0) > 0 ? 'bg-amber-50' : 'bg-gray-50' }} flex items-center justify-center">
                    <svg class="w-5 h-5 {{ ($analyticsData['pending_orders'] ?? 0) > 0 ? 'text-amber-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                @if(($analyticsData['pending_orders'] ?? 0) > 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                        Needs attention
                    </span>
                @endif
            </div>
            <p class="text-3xl font-bold {{ ($analyticsData['pending_orders'] ?? 0) > 0 ? 'text-amber-600' : 'text-brown-dark' }}">
                {{ $analyticsData['pending_orders'] ?? 0 }}
            </p>
            <p class="text-sm text-brown-light/70 mt-1">Pending Orders</p>
        </div>

        {{-- Active Menu Items --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-olive/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-brown-dark">{{ $restaurant->menuItems()->where('is_available', true)->count() }}</p>
            <p class="text-sm text-brown-light/70 mt-1">Active Menu Items</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-serif font-bold text-brown-dark">Recent Orders</h3>
                <a href="{{ route('dashboard.owner.orders.index') }}" class="text-sm font-medium text-olive hover:text-olive-dark transition-colors">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-brown-light/60 uppercase tracking-wider">
                            <th class="px-6 py-3">Order</th>
                            <th class="px-6 py-3">Table</th>
                            <th class="px-6 py-3">Items</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-3">
                                    <a href="{{ route('dashboard.owner.orders.show', $order) }}" class="font-medium text-olive hover:text-olive-dark">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-3 text-sm text-brown-light">
                                    {{ $order->table ? 'T' . $order->table->number : 'Takeaway' }}
                                </td>
                                <td class="px-6 py-3 text-sm text-brown-light">
                                    {{ $order->items->count() }} items
                                </td>
                                <td class="px-6 py-3 text-sm font-medium text-brown-dark">
                                    Rs. {{ number_format($order->total, 0) }}
                                </td>
                                <td class="px-6 py-3">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'confirmed' => 'bg-blue-100 text-blue-800',
                                            'preparing' => 'bg-indigo-100 text-indigo-800',
                                            'ready' => 'bg-green-100 text-green-800',
                                            'served' => 'bg-emerald-100 text-emerald-800',
                                            'completed' => 'bg-gray-100 text-gray-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-xs text-brown-light/70">
                                    {{ $order->created_at->format('h:i A') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-brown-light/50">
                                    No orders yet today.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="space-y-6">

            {{-- Popular Dishes --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-serif font-bold text-brown-dark">Popular Dishes</h3>
                </div>
                <div class="p-6">
                    @forelse($popularItems as $index => $item)
                        <div class="flex items-center gap-3 {{ !$loop->last ? 'mb-4 pb-4 border-b border-gray-50' : '' }}">
                            <span class="w-6 h-6 rounded-full bg-olive/10 text-olive text-xs font-bold flex items-center justify-center flex-shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-brown-dark truncate">{{ $item->name }}</p>
                                <p class="text-xs text-brown-light/60">{{ $item->total_ordered }} orders</p>
                            </div>
                            <span class="text-sm font-medium text-brown-dark">Rs. {{ number_format($item->total_revenue, 0) }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-brown-light/50 text-center py-4">No order data yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-serif font-bold text-brown-dark">Quick Actions</h3>
                </div>
                <div class="p-4 space-y-2">
                    <a href="{{ route('dashboard.owner.menu-items.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-olive/5 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-olive/10 flex items-center justify-center group-hover:bg-olive/20 transition-colors">
                            <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        </div>
                        <span class="text-sm font-medium text-brown-dark">Add Menu Item</span>
                    </a>
                    <a href="{{ route('dashboard.owner.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-olive/5 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <span class="text-sm font-medium text-brown-dark">View Orders</span>
                    </a>
                    <a href="{{ route('dashboard.owner.tables.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-olive/5 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition-colors">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </div>
                        <span class="text-sm font-medium text-brown-dark">Manage Tables</span>
                    </a>
                </div>
            </div>

            {{-- Subscription Status --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-serif font-bold text-brown-dark">Subscription</h3>
                </div>
                <div class="p-6">
                    @if($restaurant->activeSubscription)
                        @php $plan = $restaurant->activeSubscription->plan; @endphp
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-olive/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-brown-dark">{{ $plan->name }}</p>
                                <p class="text-xs text-brown-light/60">Active plan</p>
                            </div>
                        </div>

                        {{-- Usage Bars --}}
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-brown-light/70">Menu Items</span>
                                    <span class="font-medium text-brown-dark">{{ $restaurant->menuItems()->count() }} / {{ $plan->menu_item_limit }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-olive rounded-full h-1.5 transition-all" style="width: {{ min(100, ($restaurant->menuItems()->count() / max(1, $plan->menu_item_limit)) * 100) }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-brown-light/70">Tables</span>
                                    <span class="font-medium text-brown-dark">{{ $restaurant->tables()->count() }} / {{ $plan->table_limit }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-olive rounded-full h-1.5 transition-all" style="width: {{ min(100, ($restaurant->tables()->count() / max(1, $plan->table_limit)) * 100) }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-brown-light/70">Staff</span>
                                    <span class="font-medium text-brown-dark">{{ $restaurant->users()->count() }} / {{ $plan->staff_limit }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-olive rounded-full h-1.5 transition-all" style="width: {{ min(100, ($restaurant->users()->count() / max(1, $plan->staff_limit)) * 100) }}%"></div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('dashboard.owner.subscription.index') }}" class="block mt-4 text-center text-sm font-medium text-olive hover:text-olive-dark transition-colors">
                            Manage Subscription
                        </a>
                    @else
                        <div class="text-center py-4">
                            <p class="text-sm text-brown-light/70 mb-3">No active subscription</p>
                            <a href="{{ route('dashboard.owner.subscription.index') }}" class="inline-flex items-center px-4 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                                Choose a Plan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-refresh pending orders count every 30 seconds
    setInterval(function() {
        // Could add AJAX refresh here for real-time updates
    }, 30000);
</script>
@endsection
