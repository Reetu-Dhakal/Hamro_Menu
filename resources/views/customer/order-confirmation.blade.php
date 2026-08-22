@extends('layouts.app')

@section('title', 'Order Confirmed - HamroMenu')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="max-w-lg mx-auto text-center">
            <div class="bg-white rounded-2xl shadow-xl border border-[#FFCE99]/40 p-8 md:p-12">
                <div class="w-20 h-20 bg-[#607456]/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00] mb-2">Order Placed Successfully!</h1>
                <p class="text-[#8B5E34] mb-8">Thank you for your order. The restaurant will confirm shortly.</p>

                <div class="bg-[#FFFDF1] rounded-xl p-5 mb-8 text-left space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-[#8B5E34]">Order Number</span>
                        <span class="font-bold text-[#562F00]">#{{ $order->order_number ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-[#8B5E34]">Restaurant</span>
                        <span class="font-semibold text-[#562F00]">{{ $order->restaurant->name ?? 'Restaurant' }}</span>
                    </div>
                    @if($order->table_number ?? false)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-[#8B5E34]">Table</span>
                            <span class="font-semibold text-[#562F00]">{{ $order->table_number }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-[#8B5E34]">Payment</span>
                        <span class="font-semibold text-[#562F00] capitalize">{{ str_replace('_', ' ', $order->payment_method ?? 'Cash') }}</span>
                    </div>
                    @if($order->estimated_time ?? false)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-[#8B5E34]">Estimated Time</span>
                            <span class="font-semibold text-[#607456]">{{ $order->estimated_time }} min</span>
                        </div>
                    @endif
                </div>

                @if(isset($order->items) && count($order->items) > 0)
                    <div class="bg-[#FFFDF1] rounded-xl p-5 mb-8 text-left">
                        <h3 class="font-serif font-bold text-[#562F00] mb-3">Order Items</h3>
                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-[#8B5E34]">{{ $item->quantity }}x {{ $item->menu_item->name ?? $item->name ?? 'Item' }}</span>
                                    <span class="font-medium text-[#562F00]">Rs. {{ number_format($item->price * $item->quantity) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="border-t border-[#FFCE99]/30 mt-3 pt-3 flex justify-between font-bold text-[#562F00]">
                            <span>Total</span>
                            <span>Rs. {{ number_format($order->total_amount ?? 0) }}</span>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/track') }}" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Track Your Order
                    </a>
                    <a href="{{ url('/' . ($order->restaurant->slug ?? $order->restaurant_id ?? '')) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-[#FFCE99] text-[#562F00] font-semibold rounded-lg transition-all duration-300 hover:border-[#FF9644] hover:text-[#FF9644]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Restaurant
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
