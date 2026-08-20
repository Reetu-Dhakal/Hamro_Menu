@extends('layouts.dashboard')

@section('title', 'Manager Dashboard')
@section('page-title', 'Manager Dashboard')

@section('sidebar-links')
<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <p class="px-4 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Management</p>
    <a href="{{ url('/manager/dashboard') }}" class="sidebar-link sidebar-link-default {{ request()->is('manager/dashboard') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="{{ url('/manager/orders') }}" class="sidebar-link sidebar-link-default {{ request()->is('manager/orders*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        Orders
    </a>
    <a href="{{ url('/manager/tables') }}" class="sidebar-link sidebar-link-default {{ request()->is('manager/tables*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        Tables
    </a>
    <a href="{{ url('/manager/staff') }}" class="sidebar-link sidebar-link-default {{ request()->is('manager/staff*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        Staff
    </a>
    <a href="{{ url('/manager/reports') }}" class="sidebar-link sidebar-link-default {{ request()->is('manager/reports*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        Reports
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#3D2100]">Manager Dashboard</h2>
            <p class="text-sm text-[#333]/60">{{ $restaurant->name ?? '' }}</p>
        </div>
        <div class="text-sm font-medium text-[#3D2100] bg-white px-4 py-2 rounded-lg border border-[#EEE0CC]" id="current-time"></div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Today's Revenue</p>
                    <p class="text-xl font-bold text-[#3D2100]">Rs. {{ number_format($todayRevenue ?? 0) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Today's Orders</p>
                    <p class="text-xl font-bold text-[#3D2100]">{{ $todayOrders ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Pending Orders</p>
                    <p class="text-xl font-bold text-[#3D2100]">{{ $pendingOrders ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#607456]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <div>
                    <p class="text-xs text-[#333]/60">Active Tables</p>
                    <p class="text-xl font-bold text-[#3D2100]">{{ $activeTables ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Orders --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Incoming Orders --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#EEE0CC] flex items-center justify-between">
                    <h3 class="text-base font-semibold text-[#3D2100]">Incoming Orders</h3>
                    <span class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-2 py-0.5 rounded-full">{{ count($incomingOrders ?? []) }} new</span>
                </div>
                <div class="divide-y divide-[#EEE0CC]">
                    @forelse($incomingOrders ?? [] as $order)
                        <div class="px-6 py-4 hover:bg-[#EEE0CC]/10 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <span class="text-lg font-bold text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</span>
                                    <span class="text-sm text-[#333]/50">Table {{ $order->table_number ?? 'N/A' }}</span>
                                </div>
                                <span class="text-xs text-[#333]/40">{{ \Carbon\Carbon::parse($order->created_at ?? now())->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-[#333]/70 mb-3">
                                @foreach($order->items ?? [] as $item)
                                    <span class="bg-[#EEE0CC]/30 px-2 py-0.5 rounded text-xs">{{ $item->quantity ?? 1 }}× {{ $item->name ?? $item->menu_item->name ?? 'Item' }}</span>
                                @endforeach
                            </div>
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ url('/manager/orders/' . $order->id . '/accept') }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 bg-[#607456] text-white text-xs font-semibold rounded-lg hover:bg-[#607456]/90 transition-colors">Accept</button>
                                </form>
                                <form method="POST" action="{{ url('/manager/orders/' . $order->id . '/cancel') }}" onsubmit="return confirm('Cancel this order?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-600 text-xs font-semibold rounded-lg hover:bg-red-50 transition-colors">Cancel</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-[#333]/40 text-sm">No incoming orders</div>
                    @endforelse
                </div>
            </div>

            {{-- Active Orders --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#EEE0CC]">
                    <h3 class="text-base font-semibold text-[#3D2100]">Active Orders</h3>
                </div>
                <div class="divide-y divide-[#EEE0CC]">
                    @forelse($activeOrders ?? [] as $order)
                        <div class="px-6 py-4 hover:bg-[#EEE0CC]/10 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <span class="text-lg font-bold text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</span>
                                    <span class="text-sm text-[#333]/50">Table {{ $order->table_number ?? 'N/A' }}</span>
                                </div>
                                @php
                                    $statusBadge = match($order->status ?? 'pending') {
                                        'preparing' => 'bg-blue-100 text-blue-700',
                                        'ready' => 'bg-orange-100 text-orange-700',
                                        default => 'bg-yellow-100 text-yellow-700',
                                    };
                                @endphp
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusBadge }}">{{ ucfirst($order->status ?? 'pending') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if(($order->status ?? '') === 'preparing')
                                    <form method="POST" action="{{ url('/manager/orders/' . $order->id . '/ready') }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 bg-orange-500 text-white text-xs font-semibold rounded-lg hover:bg-orange-600 transition-colors">Mark Ready</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-[#333]/40 text-sm">No active orders</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="space-y-6">

            {{-- Table Status --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-base font-semibold text-[#3D2100] mb-4">Table Status</h3>
                <div class="grid grid-cols-3 gap-3">
                    @forelse($tables ?? [] as $table)
                        <div class="rounded-xl p-3 text-center border-2 transition-all
                            {{ ($table->status ?? '') === 'available' ? 'border-green-300 bg-green-50' : (($table->status ?? '') === 'occupied' ? 'border-red-300 bg-red-50' : 'border-yellow-300 bg-yellow-50') }}">
                            <p class="text-lg font-bold text-[#3D2100]">{{ $table->number ?? $table->name ?? $loop->index + 1 }}</p>
                            <p class="text-xs font-medium
                                {{ ($table->status ?? '') === 'available' ? 'text-green-600' : (($table->status ?? '') === 'occupied' ? 'text-red-600' : 'text-yellow-600') }}">
                                {{ ucfirst($table->status ?? 'available') }}
                            </p>
                            @if(($table->status ?? '') === 'occupied' && isset($table->current_order))
                                <p class="text-xs text-[#333]/40 mt-1">#{{ $table->current_order->order_number ?? $table->current_order->id }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-3 text-center text-[#333]/40 text-sm py-4">No tables configured</div>
                    @endforelse
                </div>
                <div class="flex items-center gap-4 mt-4 text-xs">
                    <div class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-400"></span> Available</div>
                    <div class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-400"></span> Occupied</div>
                    <div class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-yellow-400"></span> Reserved</div>
                </div>
            </div>

            {{-- Staff Status --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-base font-semibold text-[#3D2100] mb-4">Staff on Duty</h3>
                <div class="space-y-3">
                    @forelse($activeStaff ?? [] as $staff)
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#607456]/10 flex items-center justify-center text-[#607456] text-xs font-semibold">
                                {{ substr($staff->name ?? 'S', 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-[#3D2100] truncate">{{ $staff->name ?? 'Staff' }}</p>
                                <p class="text-xs text-[#333]/50">{{ ucfirst($staff->role ?? 'staff') }}</p>
                            </div>
                            <span class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></span>
                        </div>
                    @empty
                        <p class="text-sm text-[#333]/40 text-center py-2">No staff on duty</p>
                    @endforelse
                </div>
            </div>

            {{-- Quick Reports --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-base font-semibold text-[#3D2100] mb-4">Quick Reports</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Today's Sales</span>
                        <span class="text-sm font-bold text-[#3D2100]">Rs. {{ number_format($todayRevenue ?? 0) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Avg. Prep Time</span>
                        <span class="text-sm font-bold text-[#3D2100]">{{ $avgPrepTime ?? '0' }} min</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Most Ordered</span>
                        <span class="text-sm font-bold text-[#3D2100]">{{ $mostOrdered ?? 'N/A' }}</span>
                    </div>
                </div>
                <a href="{{ url('/manager/reports') }}" class="block w-full mt-4 text-center px-4 py-2.5 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:border-[#607456]/40 hover:bg-[#607456]/5 transition-all text-[#607456]">
                    View Full Reports
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('current-time').textContent = now.toLocaleString('en-US', {
            weekday: 'short', month: 'short', day: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);

    setInterval(function() {
        location.reload();
    }, 30000);
</script>
@endsection
