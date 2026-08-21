@extends('layouts.dashboard')

@section('title', 'Kitchen Dashboard')
@section('page-title', 'Kitchen Dashboard')

@section('sidebar-links')
<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <p class="px-4 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Kitchen</p>
    <a href="{{ url('/dashboard/staff/dashboard') }}" class="sidebar-link sidebar-link-default {{ request()->is('staff/dashboard') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="{{ url('/dashboard/staff/orders') }}" class="sidebar-link sidebar-link-default {{ request()->is('staff/orders*') ? 'sidebar-link-active' : '' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        All Orders
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#3D2100]">Kitchen Dashboard</h2>
            <p class="text-sm text-[#333]/60">{{ $restaurant->name ?? '' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <div id="current-time" class="text-sm font-medium text-[#3D2100] bg-white px-4 py-2 rounded-lg border border-[#EEE0CC]">
                <span id="time-display"></span>
            </div>
            <div class="flex items-center gap-1 px-3 py-2 rounded-lg bg-green-50 border border-green-200">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-xs font-medium text-green-700">Live</span>
            </div>
        </div>
    </div>

    {{-- Kanban Board --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 min-h-[60vh]">

        {{-- INCOMING --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-[#EEE0CC] bg-yellow-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-yellow-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Incoming
                    </h3>
                    <span class="w-6 h-6 bg-yellow-200 text-yellow-700 rounded-full flex items-center justify-center text-xs font-bold" id="incoming-count">{{ count($incomingOrders ?? []) }}</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-3" id="incoming-orders">
                @forelse($incomingOrders ?? [] as $order)
                    <div class="bg-yellow-50/50 border border-yellow-200 rounded-xl p-4 order-card" data-order-id="{{ $order->id }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-lg font-bold text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</span>
                            <span class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-2 py-0.5 rounded-full">NEW</span>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-4 h-4 text-[#333]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            <span class="text-sm font-bold text-[#3D2100]">Table {{ $order->table_number ?? 'N/A' }}</span>
                            <span class="text-xs text-[#333]/40 ml-auto">{{ \Carbon\Carbon::parse($order->created_at ?? now())->diffForHumans() }}</span>
                        </div>
                        <div class="space-y-1 mb-3">
                            @foreach($order->items ?? [] as $item)
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="font-semibold text-[#607456]">{{ $item->quantity ?? 1 }}×</span>
                                    <span class="text-[#333]/70">{{ $item->name ?? $item->menu_item->name ?? 'Item' }}</span>
                                </div>
                            @endforeach
                        </div>
                        @if($order->special_instructions ?? null)
                            <div class="bg-orange-50 border border-orange-200 rounded-lg px-3 py-2 mb-3">
                                <p class="text-xs font-medium text-orange-700 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $order->special_instructions }}
                                </p>
                            </div>
                        @endif
                        <form method="POST" action="{{ url('/dashboard/staff/orders/' . $order->id . '/status') }}">
                            @csrf
                            <input type="hidden" name="status" value="preparing">
                            <button type="submit" class="w-full py-2.5 bg-[#607456] text-white text-sm font-semibold rounded-lg hover:bg-[#607456]/90 transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Accept
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-[#333]/30">
                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        <p class="text-sm font-medium">No incoming orders</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- PREPARING --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-[#EEE0CC] bg-blue-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-blue-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Preparing
                    </h3>
                    <span class="w-6 h-6 bg-blue-200 text-blue-700 rounded-full flex items-center justify-center text-xs font-bold" id="preparing-count">{{ count($preparingOrders ?? []) }}</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-3" id="preparing-orders">
                @forelse($preparingOrders ?? [] as $order)
                    <div class="bg-blue-50/50 border border-blue-200 rounded-xl p-4 order-card" data-order-id="{{ $order->id }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-lg font-bold text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</span>
                            <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full">COOKING</span>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-4 h-4 text-[#333]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            <span class="text-sm font-bold text-[#3D2100]">Table {{ $order->table_number ?? 'N/A' }}</span>
                            <span class="text-xs text-blue-600 font-medium ml-auto timer" data-started="{{ ($order->accepted_at ?? $order->created_at ?? now())->timestamp }}">{{ \Carbon\Carbon::parse($order->accepted_at ?? $order->created_at ?? now())->diffForHumans() }}</span>
                        </div>
                        <div class="space-y-1 mb-3">
                            @foreach($order->items ?? [] as $item)
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="font-semibold text-[#607456]">{{ $item->quantity ?? 1 }}×</span>
                                    <span class="text-[#333]/70">{{ $item->name ?? $item->menu_item->name ?? 'Item' }}</span>
                                </div>
                            @endforeach
                        </div>
                        <form method="POST" action="{{ url('/dashboard/staff/orders/' . $order->id . '/status') }}">
                            @csrf
                            <input type="hidden" name="status" value="ready">
                            <button type="submit" class="w-full py-2.5 bg-orange-500 text-white text-sm font-semibold rounded-lg hover:bg-orange-600 transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Mark Ready
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-[#333]/30">
                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <p class="text-sm font-medium">No orders being prepared</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- READY --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-[#EEE0CC] bg-orange-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-orange-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        Ready
                    </h3>
                    <span class="w-6 h-6 bg-orange-200 text-orange-700 rounded-full flex items-center justify-center text-xs font-bold" id="ready-count">{{ count($readyOrders ?? []) }}</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-3" id="ready-orders">
                @forelse($readyOrders ?? [] as $order)
                    <div class="bg-orange-50/50 border border-orange-200 rounded-xl p-4 order-card" data-order-id="{{ $order->id }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-lg font-bold text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</span>
                            <span class="text-xs font-semibold text-orange-600 bg-orange-100 px-2 py-0.5 rounded-full">READY</span>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-4 h-4 text-[#333]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            <span class="text-sm font-bold text-[#3D2100]">Table {{ $order->table_number ?? 'N/A' }}</span>
                            <span class="text-xs text-orange-600 font-medium ml-auto">{{ \Carbon\Carbon::parse($order->ready_at ?? now())->diffForHumans() }}</span>
                        </div>
                        <div class="space-y-1 mb-3">
                            @foreach($order->items ?? [] as $item)
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="font-semibold text-[#607456]">{{ $item->quantity ?? 1 }}×</span>
                                    <span class="text-[#333]/70">{{ $item->name ?? $item->menu_item->name ?? 'Item' }}</span>
                                </div>
                            @endforeach
                        </div>
                        <form method="POST" action="{{ url('/dashboard/staff/orders/' . $order->id . '/status') }}">
                            @csrf
                            <input type="hidden" name="status" value="served">
                            <button type="submit" class="w-full py-2.5 bg-[#607456] text-white text-sm font-semibold rounded-lg hover:bg-[#607456]/90 transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Served
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-[#333]/30">
                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <p class="text-sm font-medium">No orders ready</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- SERVED --}}
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-[#EEE0CC] bg-green-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-green-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Served Today
                    </h3>
                    <span class="w-6 h-6 bg-green-200 text-green-700 rounded-full flex items-center justify-center text-xs font-bold" id="served-count">{{ $servedCount ?? count($servedOrders ?? []) }}</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-3" id="served-orders">
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div class="bg-green-50 rounded-xl p-3 text-center">
                        <p class="text-2xl font-bold text-green-700">{{ $servedCount ?? 0 }}</p>
                        <p class="text-xs text-green-600">Completed</p>
                    </div>
                    <div class="bg-[#EEE0CC]/50 rounded-xl p-3 text-center">
                        <p class="text-2xl font-bold text-[#3D2100]">{{ $todayTotal ?? 0 }}</p>
                        <p class="text-xs text-[#333]/50">Today's Total</p>
                    </div>
                </div>
                @forelse($servedOrders ?? [] as $order)
                    <div class="bg-green-50/50 border border-green-100 rounded-xl p-3 opacity-70" data-order-id="{{ $order->id }}">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</span>
                            <span class="text-xs text-green-600">Table {{ $order->table_number ?? '' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-[#333]/30">
                        <p class="text-sm font-medium">No orders served yet today</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const dateStr = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
        document.getElementById('time-display').textContent = dateStr + ' | ' + timeStr;
    }
    updateClock();
    setInterval(updateClock, 1000);

    setInterval(function() {
        location.reload();
    }, 5000);
</script>
@endsection
