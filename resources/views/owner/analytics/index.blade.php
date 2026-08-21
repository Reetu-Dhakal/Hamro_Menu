@extends('layouts.dashboard')

@section('title', 'Analytics')
@section('page-title', 'Analytics')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Analytics</h2>
            <p class="text-sm text-brown-light/70 mt-1">Track your restaurant's performance and insights.</p>
        </div>
    </div>

    {{-- Date Range Selector --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('dashboard.owner.analytics.index', ['period' => 'today']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('period', 'week') === 'today' ? 'bg-olive text-white' : 'bg-gray-50 text-brown-light hover:bg-gray-100' }}">Today</a>
            <a href="{{ route('dashboard.owner.analytics.index', ['period' => 'week']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('period', 'week') === 'week' ? 'bg-olive text-white' : 'bg-gray-50 text-brown-light hover:bg-gray-100' }}">7 Days</a>
            <a href="{{ route('dashboard.owner.analytics.index', ['period' => 'month']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('period', 'week') === 'month' ? 'bg-olive text-white' : 'bg-gray-50 text-brown-light hover:bg-gray-100' }}">30 Days</a>
            <a href="{{ route('dashboard.owner.analytics.index', ['period' => 'quarter']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('period', 'week') === 'quarter' ? 'bg-olive text-white' : 'bg-gray-50 text-brown-light hover:bg-gray-100' }}">This Month</a>
        </div>
    </div>

    {{-- Key Metrics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-olive">
            <p class="text-sm text-brown-light/70 mb-1">Total Orders</p>
            <p class="text-2xl font-bold text-brown-dark">{{ $orderStats['total_orders'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-green-500">
            <p class="text-sm text-brown-light/70 mb-1">Revenue</p>
            <p class="text-2xl font-bold text-brown-dark">Rs. {{ number_format($dashboard['total_revenue'] ?? 0, 0) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-blue-500">
            <p class="text-sm text-brown-light/70 mb-1">Avg. Order Value</p>
            <p class="text-2xl font-bold text-brown-dark">Rs. {{ number_format($dashboard['average_order_value'] ?? 0, 0) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-amber-500">
            <p class="text-sm text-brown-light/70 mb-1">Avg. Prep Time</p>
            <p class="text-2xl font-bold text-brown-dark">{{ $orderStats['average_preparation_time'] ?? 0 }} min</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Order Status Distribution --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-serif font-bold text-brown-dark mb-4">Order Status</h3>
            @php
                $statusCounts = $orderStats['status_counts'] ?? [];
                $maxCount = max(1, ...array_values($statusCounts));
                $statusLabels = [
                    'pending' => 'Pending',
                    'accepted' => 'Confirmed',
                    'preparing' => 'Preparing',
                    'ready' => 'Ready',
                    'served' => 'Served',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ];
                $statusBarColors = [
                    'pending' => 'bg-amber-500',
                    'accepted' => 'bg-blue-500',
                    'preparing' => 'bg-indigo-500',
                    'ready' => 'bg-green-500',
                    'served' => 'bg-emerald-500',
                    'completed' => 'bg-gray-500',
                    'cancelled' => 'bg-red-500',
                ];
            @endphp
            <div class="space-y-3">
                @forelse($statusCounts as $status => $count)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-brown-light">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                            <span class="font-medium text-brown-dark">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="{{ $statusBarColors[$status] ?? 'bg-gray-400' }} rounded-full h-2 transition-all" style="width: {{ ($count / $maxCount) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-brown-light/50 text-center py-4">No order data available.</p>
                @endforelse
            </div>
        </div>

        {{-- Revenue Chart (CSS Bar Chart) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-serif font-bold text-brown-dark mb-4">Revenue Trend</h3>
            @php
                $revenueData = $revenueData ?? [];
                $maxRevenue = max(1, ...array_column($revenueData, 'revenue'));
            @endphp
            @if(count($revenueData) > 0)
                <div class="flex items-end gap-1 h-40">
                    @foreach($revenueData as $data)
                        <div class="flex-1 flex flex-col items-center gap-1">
                            <div class="w-full bg-olive rounded-t transition-all hover:bg-olive-dark cursor-pointer relative group"
                                style="height: {{ max(4, ($data['revenue'] / $maxRevenue) * 100) }}%">
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-brown-dark text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    Rs. {{ number_format($data['revenue'], 0) }}
                                </div>
                            </div>
                            <span class="text-[10px] text-brown-light/50">{{ \Carbon\Carbon::parse($data['date'])->format('M d') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="h-40 flex items-center justify-center text-sm text-brown-light/50">
                    No revenue data available.
                </div>
            @endif
        </div>

        {{-- Category Performance --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-serif font-bold text-brown-dark mb-4">Category Performance</h3>
            @php
                $maxCatRevenue = max(1, ...array_column($categoryPerformance, 'total_revenue'));
            @endphp
            <div class="space-y-3">
                @forelse($categoryPerformance as $category)
                    <div class="flex items-center gap-3">
                        <div class="w-24 text-sm text-brown-dark font-medium truncate">{{ $category->name }}</div>
                        <div class="flex-1">
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-olive rounded-full h-2 transition-all" style="width: {{ ($category->total_revenue / $maxCatRevenue) * 100 }}%"></div>
                            </div>
                        </div>
                        <div class="w-20 text-right text-sm font-medium text-brown-dark">Rs. {{ number_format($category->total_revenue, 0) }}</div>
                    </div>
                @empty
                    <p class="text-sm text-brown-light/50 text-center py-4">No category data available.</p>
                @endforelse
            </div>
        </div>

        {{-- Peak Hours --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-serif font-bold text-brown-dark mb-4">Peak Ordering Hours</h3>
            @php
                $maxPeakCount = max(1, ...array_column($peakHours, 'order_count'));
            @endphp
            @if(count($peakHours) > 0)
                <div class="flex items-end gap-0.5 h-32">
                    @foreach($peakHours as $hour)
                        <div class="flex-1 flex flex-col items-center gap-1">
                            <div class="w-full bg-amber-400 rounded-t transition-all hover:bg-amber-500 cursor-pointer relative group"
                                style="height: {{ max(4, ($hour->order_count / $maxPeakCount) * 100) }}%">
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-brown-dark text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    {{ $hour->order_count }} orders
                                </div>
                            </div>
                            <span class="text-[10px] text-brown-light/50">{{ $hour->hour }}h</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="h-32 flex items-center justify-center text-sm text-brown-light/50">
                    No peak hours data available.
                </div>
            @endif
        </div>

        {{-- Popular Items Ranking --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 lg:col-span-2">
            <h3 class="font-serif font-bold text-brown-dark mb-4">Top Selling Items</h3>
            @php
                $popularItems = $dashboard['popular_items'] ?? [];
            @endphp
            @if(count($popularItems) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-xs font-medium text-brown-light/60 uppercase tracking-wider">
                                <th class="pb-3 pr-4">#</th>
                                <th class="pb-3 pr-4">Item</th>
                                <th class="pb-3 pr-4">Orders</th>
                                <th class="pb-3">Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($popularItems as $index => $item)
                                <tr>
                                    <td class="py-3 pr-4">
                                        <span class="w-6 h-6 rounded-full bg-olive/10 text-olive text-xs font-bold flex items-center justify-center">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td class="py-3 pr-4 font-medium text-brown-dark">{{ $item->name }}</td>
                                    <td class="py-3 pr-4 text-sm text-brown-light">{{ $item->total_ordered }} sold</td>
                                    <td class="py-3 text-sm font-medium text-brown-dark">Rs. {{ number_format($item->total_revenue, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-brown-light/50 text-center py-4">No sales data available yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
