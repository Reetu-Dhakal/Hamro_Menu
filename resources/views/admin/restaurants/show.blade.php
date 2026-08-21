@extends('layouts.dashboard')

@section('title', 'Restaurant Details')
@section('page-title', $restaurant->name ?? 'Restaurant Details')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Back Link --}}
    <a href="{{ url('/dashboard/admin/restaurants') }}" class="inline-flex items-center gap-2 text-sm text-[#607456] hover:underline font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Restaurants
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column: Restaurant & Owner Info --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Restaurant Info Card --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <div class="flex items-start justify-between mb-4">
                    <h3 class="text-lg font-bold text-[#3D2100]">Restaurant Information</h3>
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                        {{ ($restaurant->status ?? '') === 'active' ? 'bg-green-100 text-green-700' : (($restaurant->status ?? '') === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($restaurant->status ?? 'active') }}
                    </span>
                </div>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 bg-[#607456]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-8 h-8 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-[#3D2100]">{{ $restaurant->name ?? 'N/A' }}</h4>
                        <p class="text-sm text-[#333]/60">{{ $restaurant->slug ?? '' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Cuisine Type</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->cuisine_type ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Phone</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Email</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Address</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Rating</p>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="text-sm font-medium text-[#3D2100]">{{ $restaurant->rating ?? '0.0' }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Featured</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ ($restaurant->is_featured ?? false) ? 'Yes' : 'No' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-[#333]/50 mb-1">Description</p>
                        <p class="text-sm text-[#333]/70">{{ $restaurant->description ?? 'No description provided.' }}</p>
                    </div>
                </div>
            </div>

            {{-- Owner Info --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Owner Information</h3>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#607456]/10 flex items-center justify-center text-[#607456] font-semibold text-lg">
                        {{ substr($restaurant->owner->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-[#3D2100]">{{ $restaurant->owner->name ?? 'N/A' }}</p>
                        <p class="text-sm text-[#333]/60">{{ $restaurant->owner->email ?? 'N/A' }}</p>
                        <p class="text-xs text-[#333]/40 mt-0.5">Member since {{ ($restaurant->owner->created_at ?? now())->format('M Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#EEE0CC]">
                    <h3 class="text-lg font-bold text-[#3D2100]">Recent Orders</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#EEE0CC]/30">
                            <tr>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Order #</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Table</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Amount</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EEE0CC]">
                            @forelse($recentOrders ?? [] as $order)
                                <tr class="hover:bg-[#EEE0CC]/10">
                                    <td class="px-5 py-3 font-medium text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</td>
                                    <td class="px-5 py-3 text-[#333]/70">Table {{ $order->table_number ?? 'N/A' }}</td>
                                    <td class="px-5 py-3 font-medium text-[#3D2100]">Rs. {{ number_format($order->total ?? 0) }}</td>
                                    <td class="px-5 py-3">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'preparing' => 'bg-blue-100 text-blue-700',
                                                'ready' => 'bg-orange-100 text-orange-700',
                                                'served' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusColors[$order->status ?? 'pending'] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($order->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-[#333]/60">{{ ($order->created_at ?? now())->format('M d, Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-[#333]/40">No recent orders</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Reviews Summary --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#EEE0CC]">
                    <h3 class="text-lg font-bold text-[#3D2100]">Reviews Summary</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[#3D2100]">{{ $restaurant->rating ?? '0.0' }}</p>
                            <div class="flex items-center gap-0.5 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= round($restaurant->rating ?? 0) ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <p class="text-xs text-[#333]/50 mt-1">{{ $reviewCount ?? 0 }} reviews</p>
                        </div>
                    </div>
                    @forelse($recentReviews ?? [] as $review)
                        <div class="border-t border-[#EEE0CC] py-4 first:border-0 first:pt-0">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-8 h-8 rounded-full bg-[#607456]/10 flex items-center justify-center text-[#607456] text-xs font-semibold">
                                    {{ substr($review->user->name ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-[#3D2100]">{{ $review->user->name ?? 'Anonymous' }}</p>
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3 h-3 {{ $i <= ($review->rating ?? 0) ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-xs text-[#333]/40 ml-auto">{{ ($review->created_at ?? now())->format('M d, Y') }}</span>
                            </div>
                            <p class="text-sm text-[#333]/70">{{ $review->comment ?? '' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#333]/40 text-center py-4">No reviews yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Stats & Actions --}}
        <div class="space-y-6">

            {{-- Subscription Details --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Subscription</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Plan</span>
                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-[#607456]/10 text-[#607456]">{{ $restaurant->subscription->plan->name ?? 'Free' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Status</span>
                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ ($restaurant->subscription->status ?? '') === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($restaurant->subscription->status ?? 'inactive') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Expires</span>
                        <span class="text-sm font-medium text-[#3D2100]">{{ ($restaurant->subscription->ends_at ?? null)?->format('M d, Y') ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            {{-- Menu Stats --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Menu Stats</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Categories</span>
                        <span class="text-lg font-bold text-[#3D2100]">{{ $menuCategoryCount ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Menu Items</span>
                        <span class="text-lg font-bold text-[#3D2100]">{{ $menuItemCount ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Tables</span>
                        <span class="text-lg font-bold text-[#3D2100]">{{ $tableCount ?? 0 }}</span>
                    </div>
                </div>
            </div>

            {{-- Order Stats --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Order Stats</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Total Orders</span>
                        <span class="text-lg font-bold text-[#3D2100]">{{ $totalOrderCount ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Today's Orders</span>
                        <span class="text-lg font-bold text-[#607456]">{{ $todayOrderCount ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Total Revenue</span>
                        <span class="text-lg font-bold text-[#3D2100]">Rs. {{ number_format($totalRevenue ?? 0) }}</span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Actions</h3>
                <div class="space-y-3">
                    <form method="POST" action="{{ url('/dashboard/admin/restaurants/' . ($restaurant->id ?? 0) . '/toggle-active') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:bg-[#607456]/5 hover:border-[#607456]/30 transition-all text-[#333]/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ ($restaurant->status ?? '') === 'active' ? 'Deactivate Restaurant' : 'Activate Restaurant' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ url('/dashboard/admin/restaurants/' . ($restaurant->id ?? 0) . '/toggle-featured') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:bg-yellow-50 hover:border-yellow-300 transition-all text-[#333]/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            {{ ($restaurant->is_featured ?? false) ? 'Remove from Featured' : 'Mark as Featured' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ url('/dashboard/admin/restaurants/' . ($restaurant->id ?? 0) . '/suspend') }}" onsubmit="return confirm('Are you sure you want to suspend this restaurant?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-red-200 hover:bg-red-50 hover:border-red-300 transition-all text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            Suspend Restaurant
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
