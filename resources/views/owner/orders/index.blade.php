@extends('layouts.dashboard')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="{ refreshInterval: null }" x-init="refreshInterval = setInterval(() => { /* AJAX refresh */ }, 30000)" x-on:cleanup.window="clearInterval(refreshInterval)">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Orders</h2>
            <p class="text-sm text-brown-light/70 mt-1">Manage and track all restaurant orders.</p>
        </div>
    </div>

    {{-- Status Filter Tabs --}}
    <div class="border-b border-gray-200 mb-6 overflow-x-auto">
        <nav class="flex gap-1 min-w-max" aria-label="Order status filters">
            @php
                $statuses = [
                    '' => 'All',
                    'pending' => 'Pending',
                    'accepted' => 'Accepted',
                    'preparing' => 'Preparing',
                    'ready' => 'Ready',
                    'served' => 'Served',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ];
                $currentStatus = request('status', '');
            @endphp
            @foreach($statuses as $value => $label)
                <a href="{{ route('dashboard.owner.orders.index', array_filter(['status' => $value ?: null])) }}"
                    class="px-4 py-2.5 text-sm font-medium rounded-t-lg border-b-2 transition-colors whitespace-nowrap
                    {{ $currentStatus === $value ? 'border-olive text-olive bg-olive/5' : 'border-transparent text-brown-light/60 hover:text-brown-light hover:border-gray-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Orders Table --}}
    @if($orders->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-brown-light/60 uppercase tracking-wider bg-gray-50/50">
                            <th class="px-6 py-3">Order #</th>
                            <th class="px-6 py-3">Table</th>
                            <th class="px-6 py-3">Customer</th>
                            <th class="px-6 py-3">Items</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Time</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('dashboard.owner.orders.show', $order) }}" class="font-medium text-olive hover:text-olive-dark">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-brown-light">
                                    @if($order->table)
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                            T{{ $order->table->number }}
                                        </span>
                                    @else
                                        <span class="text-brown-light/50 italic">Takeaway</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-brown-dark">
                                    {{ $order->guest_name ?? $order->user?->name ?? 'Guest' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-brown-light">
                                    {{ $order->items->count() }} items
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-brown-dark">
                                    Rs. {{ number_format($order->total, 0) }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'accepted' => 'bg-blue-100 text-blue-800',
                                            'preparing' => 'bg-indigo-100 text-indigo-800',
                                            'ready' => 'bg-green-100 text-green-800',
                                            'served' => 'bg-emerald-100 text-emerald-800',
                                            'completed' => 'bg-gray-100 text-gray-600',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-brown-light/60">
                                    {{ $order->created_at->format('M d, h:i A') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('dashboard.owner.orders.show', $order) }}"
                                            class="p-2 text-brown-light/50 hover:text-olive hover:bg-olive/5 rounded-lg transition-colors" title="View Details">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        @if(in_array($order->status, ['pending', 'accepted', 'preparing', 'ready']))
                                            <div class="relative" x-data="{ open: false }">
                                                <button @click="open = !open" class="p-2 text-brown-light/50 hover:text-olive hover:bg-olive/5 rounded-lg transition-colors" title="Update Status">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                                </button>
                                                <div x-show="open" @click.away="open = false" x-transition
                                                    class="absolute right-0 mt-1 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-10" style="display: none;">
                                                    @php
                                                        $nextStatuses = [
                                                            'pending' => ['accepted' => 'Accept Order'],
                                                            'accepted' => ['preparing' => 'Start Preparing'],
                                                            'preparing' => ['ready' => 'Mark Ready'],
                                                            'ready' => ['served' => 'Mark Served'],
                                                        ];
                                                    @endphp
                                                    @foreach($nextStatuses[$order->status] ?? [] as $nextStatus => $label)
                                                        <form action="{{ route('dashboard.owner.orders.status', $order) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="status" value="{{ $nextStatus }}">
                                                            <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-brown-dark hover:bg-olive/5 transition-colors">
                                                                {{ $label }}
                                                            </button>
                                                        </form>
                                                    @endforeach
                                                    @if($order->status !== 'cancelled')
                                                        <form action="{{ route('dashboard.owner.orders.cancel', $order) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors" onclick="return confirm('Cancel this order?')">
                                                                Cancel Order
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $orders->withQueryString()->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h3 class="text-lg font-serif font-bold text-brown-dark mb-2">No orders found</h3>
            <p class="text-sm text-brown-light/60">
                @if(request('status'))
                    No {{ strtolower($statuses[request('status')] ?? request('status')) }} orders found. Try a different filter.
                @else
                    Orders will appear here when customers start placing them.
                @endif
            </p>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Auto-refresh orders every 30 seconds
    let lastRefresh = Date.now();

    setInterval(function() {
        // Could implement AJAX polling here
        // For now, page refreshes on navigation
    }, 30000);
</script>
@endsection
