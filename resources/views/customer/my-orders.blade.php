@extends('layouts.app')

@section('title', 'My Orders - HamroMenu')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00] mb-6">My Orders</h1>

            <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
                <a href="{{ url('/my-orders') }}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200 {{ !request('status') ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644]' }}">All</a>
                <a href="{{ url('/my-orders?status=pending') }}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200 {{ request('status') === 'pending' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644]' }}">Pending</a>
                <a href="{{ url('/my-orders?status=preparing') }}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200 {{ request('status') === 'preparing' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644]' }}">Preparing</a>
                <a href="{{ url('/my-orders?status=ready') }}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200 {{ request('status') === 'ready' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644]' }}">Ready</a>
                <a href="{{ url('/my-orders?status=completed') }}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200 {{ request('status') === 'completed' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644]' }}">Completed</a>
            </div>

            @auth
                @if(isset($orders) && count($orders) > 0)
                    <div class="space-y-4">
                        @foreach($orders as $order)
                            <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-5 transition-all duration-300 hover:shadow-lg">
                                <div class="flex items-start justify-between gap-4 mb-3">
                                    <div class="min-w-0">
                                        <h3 class="font-serif font-bold text-[#562F00] truncate">{{ $order->restaurant->name ?? 'Restaurant' }}</h3>
                                        <p class="text-xs text-[#8B5E34]/60">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold flex-shrink-0
                                        {{ ($order->status ?? '') === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ ($order->status ?? '') === 'accepted' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ ($order->status ?? '') === 'preparing' ? 'bg-orange-100 text-orange-700' : '' }}
                                        {{ ($order->status ?? '') === 'ready' ? 'bg-[#607456]/10 text-[#607456]' : '' }}
                                        {{ ($order->status ?? '') === 'served' ? 'bg-[#FF9644]/10 text-[#FF9644]' : '' }}
                                        {{ ($order->status ?? '') === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ ($order->status ?? '') === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                                    ">
                                        {{ ucfirst($order->status ?? 'pending') }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-[#8B5E34]">
                                        <span class="font-medium text-[#562F00]">#{{ $order->order_number ?? $order->id }}</span>
                                        @if(isset($order->items))
                                            <span class="mx-1">&middot;</span>
                                            {{ $order->items->sum('quantity') }} items
                                        @endif
                                        <span class="mx-1">&middot;</span>
                                        <span class="font-semibold text-[#FF9644]">Rs. {{ number_format($order->total_amount ?? 0) }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if(!in_array($order->status ?? '', ['completed', 'cancelled']))
                                            <a href="{{ url('/' . $order->restaurant->slug . '/order/' . $order->id . '/track') }}" class="px-3 py-1.5 text-xs font-semibold text-[#FF9644] border border-[#FF9644] rounded-lg hover:bg-[#FF9644] hover:text-white transition-all duration-200">
                                                Track
                                            </a>
                                        @endif
                                        <a href="{{ url('/' . $order->restaurant->slug . '/order/' . $order->id . '/track') }}" class="px-3 py-1.5 text-xs font-semibold text-[#562F00] bg-[#FFCE99]/20 rounded-lg hover:bg-[#FFCE99]/40 transition-all duration-200">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8">
                        {{ $orders->withQueryString()->links('pagination::simple-bootstrap-4') }}
                    </div>
                @else
                    <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-12 text-center">
                        <svg class="w-16 h-16 text-[#FFCE99] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <h3 class="text-xl font-serif font-bold text-[#562F00] mb-2">No orders yet</h3>
                        <p class="text-[#8B5E34] mb-6">When you place an order, it will appear here.</p>
                        <a href="{{ url('/discover') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                            Discover Restaurants
                        </a>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-12 text-center">
                    <svg class="w-16 h-16 text-[#FFCE99] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <h3 class="text-xl font-serif font-bold text-[#562F00] mb-2">Login to view your orders</h3>
                    <p class="text-[#8B5E34] mb-6">Sign in to track your orders and view order history.</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                        Login
                    </a>
                </div>
            @endauth
        </div>
    </div>
</section>

@endsection
