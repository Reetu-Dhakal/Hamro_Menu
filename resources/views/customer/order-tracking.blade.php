@extends('layouts.app')

@section('title', 'Track Order - HamroMenu')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-3 mb-8">
                <a href="{{ url('/customer/orders') }}" class="text-[#8B5E34] hover:text-[#FF9644] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-serif font-bold text-[#562F00]">Track Order</h1>
                    <p class="text-sm text-[#8B5E34]">Order #{{ $order->order_number ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6 mb-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-sm text-[#8B5E34]">{{ $order->restaurant->name ?? 'Restaurant' }}</p>
                        @if($order->table_number ?? false)
                            <p class="text-xs text-[#8B5E34]/60">Table {{ $order->table_number }}</p>
                        @endif
                    </div>
                    <span id="status-badge" class="px-3 py-1.5 rounded-full text-xs font-bold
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

                <div class="relative mb-8" id="timeline">
                    @php
                        $statuses = ['pending', 'accepted', 'preparing', 'ready', 'served', 'completed'];
                        $statusLabels = ['Pending', 'Accepted', 'Preparing', 'Ready', 'Served', 'Completed'];
                        $currentIndex = array_search($order->status ?? 'pending', $statuses);
                        if ($currentIndex === false) $currentIndex = 0;
                    @endphp

                    <div class="flex justify-between relative">
                        <div class="absolute top-5 left-0 right-0 h-0.5 bg-[#FFCE99]/40"></div>
                        <div class="absolute top-5 left-0 h-0.5 bg-[#FF9644] transition-all duration-500" style="width: {{ $currentIndex > 0 ? ($currentIndex / (count($statuses) - 1)) * 100 : 0 }}%"></div>

                        @foreach($statuses as $i => $status)
                            <div class="relative z-10 flex flex-col items-center" style="width: {{ 100 / count($statuses) }}%">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300
                                    {{ $i <= $currentIndex ? 'bg-[#FF9644] text-white shadow-lg' : 'bg-white border-2 border-[#FFCE99]/60 text-[#8B5E34]/40' }}">
                                    @if($i < $currentIndex)
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    @elseif($i === $currentIndex)
                                        <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                                    @else
                                        <span class="text-xs font-bold">{{ $i + 1 }}</span>
                                    @endif
                                </div>
                                <span class="text-xs mt-2 font-medium text-center {{ $i <= $currentIndex ? 'text-[#562F00]' : 'text-[#8B5E34]/40' }}">{{ $statusLabels[$i] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="status-message" class="text-center p-4 bg-[#FFCE99]/10 rounded-xl">
                    <p class="text-sm text-[#8B5E34]">
                        @if(($order->status ?? '') === 'pending')
                            Waiting for the restaurant to accept your order...
                        @elseif(($order->status ?? '') === 'accepted')
                            The restaurant has accepted your order and will start preparing soon.
                        @elseif(($order->status ?? '') === 'preparing')
                            Your order is being prepared with care!
                        @elseif(($order->status ?? '') === 'ready')
                            Your order is ready! It will be served shortly.
                        @elseif(($order->status ?? '') === 'served')
                            Your order has been served. Enjoy your meal!
                        @elseif(($order->status ?? '') === 'completed')
                            Order completed. Thank you!
                        @else
                            Order status: {{ ucfirst($order->status ?? 'unknown') }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                <h3 class="font-serif font-bold text-[#562F00] mb-4">Order Details</h3>
                @if(isset($order->items) && count($order->items) > 0)
                    <div class="space-y-2 mb-4">
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-[#8B5E34]">{{ $item->quantity }}x {{ $item->menu_item->name ?? $item->name ?? 'Item' }}</span>
                                <span class="font-medium text-[#562F00]">Rs. {{ number_format($item->price * $item->quantity) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="border-t border-[#FFCE99]/30 pt-3 flex justify-between font-bold text-[#562F00]">
                    <span>Total</span>
                    <span>Rs. {{ number_format($order->total_amount ?? 0) }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const ORDER_ID = {{ $order->id ?? 0 }};
    let currentStatus = '{{ $order->status ?? "pending" }}';

    function refreshOrderStatus() {
        fetch('/api/orders/' + ORDER_ID + '/status')
            .then(response => response.json())
            .then(data => {
                if (data.status && data.status !== currentStatus) {
                    location.reload();
                }
            })
            .catch(() => {});
    }

    setInterval(refreshOrderStatus, 10000);
</script>
@endpush
