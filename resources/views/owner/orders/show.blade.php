@extends('layouts.dashboard')

@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Breadcrumb --}}
    <div class="mb-6">
        <a href="{{ route('dashboard.owner.orders.index') }}" class="inline-flex items-center text-sm text-olive hover:text-olive-dark transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Orders
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Order Details --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Order Header --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-2xl font-serif font-bold text-brown-dark">{{ $order->order_number }}</h2>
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
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-brown-light/60 mt-1">Placed {{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
                    </div>
                </div>
            </div>

            {{-- Order Timeline --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-serif font-bold text-brown-dark mb-4">Order Timeline</h3>
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-100"></div>
                    <div class="space-y-4">
                        @forelse($order->trackings->sortByDesc('created_at') as $tracking)
                            <div class="relative flex items-start gap-4">
                                <div class="w-8 h-8 rounded-full bg-olive/10 flex items-center justify-center flex-shrink-0 z-10">
                                    @if($tracking->status === 'cancelled')
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    @else
                                        <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-brown-dark">{{ ucfirst($tracking->status) }}</p>
                                    @if($tracking->note)
                                        <p class="text-xs text-brown-light/60 mt-0.5">{{ $tracking->note }}</p>
                                    @endif
                                    <p class="text-xs text-brown-light/40 mt-1">{{ $tracking->created_at->format('h:i A') }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-brown-light/50 text-center py-4">No status updates yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Order Items --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-serif font-bold text-brown-dark">Order Items</h3>
                </div>
                <div class="divide-y divide-gray-50">
                    @foreach($order->items as $item)
                        <div class="px-6 py-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden">
                                @if($item->menuItem?->image)
                                    <img src="{{ asset('storage/' . $item->menuItem->image) }}" alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-brown-dark text-sm">{{ $item->menuItem->name ?? 'Deleted Item' }}</p>
                                @if($item->notes)
                                    <p class="text-xs text-brown-light/60 mt-0.5">Note: {{ $item->notes }}</p>
                                @endif
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-medium text-brown-dark">x{{ $item->quantity }}</p>
                                <p class="text-xs text-brown-light/60">Rs. {{ number_format($item->total, 0) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Action Buttons --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-serif font-bold text-brown-dark mb-4">Actions</h3>
                <div class="space-y-2">
                    @php
                        $nextStatuses = [
                            'pending' => ['accepted' => 'Accept Order'],
                            'accepted' => ['preparing' => 'Start Preparing'],
                            'preparing' => ['ready' => 'Mark Ready'],
                            'ready' => ['served' => 'Mark Served'],
                            'served' => ['completed' => 'Complete Order'],
                        ];
                    @endphp
                    @foreach($nextStatuses[$order->status] ?? [] as $nextStatus => $label)
                        <form action="{{ route('dashboard.owner.orders.status', $order) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="{{ $nextStatus }}">
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ $label }}
                            </button>
                        </form>
                    @endforeach
                    @if(!in_array($order->status, ['completed', 'cancelled']))
                        <form action="{{ route('dashboard.owner.orders.cancel', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition-colors" onclick="return confirm('Cancel this order?')">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-serif font-bold text-brown-dark mb-4">Order Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-brown-light/70">Subtotal</span>
                        <span class="font-medium text-brown-dark">Rs. {{ number_format($order->subtotal, 0) }}</span>
                    </div>
                    @if($order->tax_amount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-brown-light/70">Tax ({{ number_format($order->tax_rate, 1) }}%)</span>
                            <span class="font-medium text-brown-dark">Rs. {{ number_format($order->tax_amount, 0) }}</span>
                        </div>
                    @endif
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-brown-light/70">Discount</span>
                            <span class="font-medium text-green-600">- Rs. {{ number_format($order->discount_amount, 0) }}</span>
                        </div>
                    @endif
                    <div class="border-t border-gray-100 pt-3 flex justify-between">
                        <span class="font-medium text-brown-dark">Total</span>
                        <span class="text-lg font-bold text-brown-dark">Rs. {{ number_format($order->total, 0) }}</span>
                    </div>
                </div>
            </div>

            {{-- Payment Status --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-serif font-bold text-brown-dark mb-4">Payment</h3>
                <div class="flex items-center gap-3">
                    @php
                        $paymentColors = [
                            'paid' => 'bg-green-100 text-green-800',
                            'pending' => 'bg-amber-100 text-amber-800',
                            'failed' => 'bg-red-100 text-red-800',
                            'refunded' => 'bg-gray-100 text-gray-600',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($order->payment_status ?? 'pending') }}
                    </span>
                </div>
                @if($order->payment_method)
                    <p class="text-xs text-brown-light/60 mt-2">via {{ ucfirst($order->payment_method) }}</p>
                @endif
            </div>

            {{-- Customer Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-serif font-bold text-brown-dark mb-4">Customer</h3>
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4 text-brown-light/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="text-brown-dark">{{ $order->guest_name ?? $order->user?->name ?? 'Guest' }}</span>
                    </div>
                    @if($order->guest_phone || $order->user?->phone)
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-brown-light/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-brown-dark">{{ $order->guest_phone ?? $order->user?->phone }}</span>
                        </div>
                    @endif
                    @if($order->table)
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-brown-light/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            <span class="text-brown-dark">Table {{ $order->table->number }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Special Instructions --}}
            @if($order->notes)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-serif font-bold text-brown-dark mb-4">Special Instructions</h3>
                    <p class="text-sm text-brown-light/70">{{ $order->notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
