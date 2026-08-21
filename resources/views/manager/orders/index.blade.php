@extends('layouts.dashboard')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('sidebar-links')
    @include('manager._sidebar')
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-serif font-bold text-[#3D2100]">Orders</h1>
        <div class="flex gap-2">
            @foreach(['all', 'pending', 'accepted', 'preparing', 'ready', 'served', 'completed'] as $status)
                <a href="{{ request()->fullUrlWithQuery(['status' => $status === 'all' ? null : $status]) }}"
                   class="px-3 py-1.5 text-sm rounded-lg {{ (request('status', 'all') === $status) ? 'bg-[#607456] text-white' : 'bg-white text-[#562F00] hover:bg-[#EEE0CC]' }}">
                    {{ ucfirst($status) }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-[#FFCE99]/30 overflow-hidden">
        <table class="w-full">
            <thead class="bg-[#EEE0CC]/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Order #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Table</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Items</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Time</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#562F00] uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#FFCE99]/20">
                @forelse($orders as $order)
                    <tr class="hover:bg-[#FFFDF1]/50">
                        <td class="px-4 py-3 font-semibold text-[#562F00]">#{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-[#562F00]">{{ $order->table->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm text-[#562F00]">{{ $order->items->count() }} items</td>
                        <td class="px-4 py-3 font-semibold text-[#562F00]">Rs. {{ number_format($order->total, 2) }}</td>
                        <td class="px-4 py-3">
                            @php
                                $colors = ['pending'=>'bg-yellow-100 text-yellow-800', 'accepted'=>'bg-blue-100 text-blue-800', 'preparing'=>'bg-orange-100 text-orange-800', 'ready'=>'bg-purple-100 text-purple-800', 'served'=>'bg-green-100 text-green-800', 'completed'=>'bg-green-100 text-green-800', 'cancelled'=>'bg-red-100 text-red-800'];
                            @endphp
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $colors[$order->status] ?? '' }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-[#562F00]/70">{{ $order->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            @if(in_array($order->status, ['pending', 'accepted', 'preparing', 'ready', 'served']))
                                @php
                                    $nextStatus = match($order->status) {
                                        'pending' => 'accepted',
                                        'accepted' => 'preparing',
                                        'preparing' => 'ready',
                                        'ready' => 'served',
                                        'served' => 'completed',
                                    };
                                @endphp
                                <form method="POST" action="{{ route('dashboard.manager.orders.status', $order->id) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                                    <button type="submit" class="px-3 py-1 text-xs font-medium bg-[#607456] text-white rounded-lg hover:bg-[#4A5A42] transition">
                                        Mark {{ ucfirst($nextStatus) }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-[#562F00]/50">
                            <p class="text-lg">No orders found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
