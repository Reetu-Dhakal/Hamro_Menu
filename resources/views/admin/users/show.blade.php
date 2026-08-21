@extends('layouts.dashboard')

@section('title', 'User Details')
@section('page-title', $user->name ?? 'User Details')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Back Link --}}
    <a href="{{ url('/dashboard/admin/users') }}" class="inline-flex items-center gap-2 text-sm text-[#607456] hover:underline font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Users
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- User Info Card --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-[#607456]/10 flex items-center justify-center text-[#607456] font-bold text-2xl">
                        {{ substr($user->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-[#3D2100]">{{ $user->name ?? 'N/A' }}</h3>
                        <p class="text-sm text-[#333]/60">{{ $user->email ?? '' }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            @php
                                $roleColors = [
                                    'admin' => 'bg-red-100 text-red-700',
                                    'owner' => 'bg-[#607456]/10 text-[#607456]',
                                    'manager' => 'bg-blue-100 text-blue-700',
                                    'staff' => 'bg-yellow-100 text-yellow-700',
                                    'customer' => 'bg-gray-100 text-gray-600',
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $roleColors[$user->role ?? 'customer'] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role ?? 'customer') }}
                            </span>
                            @if($user->email_verified_at)
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Verified</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Unverified</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 pt-6 border-t border-[#EEE0CC]">
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Phone</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $user->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Joined</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ ($user->created_at ?? now())->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- Associated Restaurants --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#EEE0CC]">
                    <h3 class="text-lg font-bold text-[#3D2100]">Associated Restaurants</h3>
                </div>
                <div class="p-6">
                    @forelse($user->restaurants ?? [] as $restaurant)
                        <div class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#EEE0CC]/10 {{ !$loop->last ? 'border-b border-[#EEE0CC]' : '' }}">
                            <div class="w-10 h-10 bg-[#607456]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-[#3D2100]">{{ $restaurant->name }}</p>
                                <p class="text-xs text-[#333]/50">{{ $restaurant->cuisine_type ?? '' }}</p>
                            </div>
                            <a href="{{ url('/dashboard/admin/restaurants/' . $restaurant->id) }}" class="text-xs font-medium text-[#607456] hover:underline">View</a>
                        </div>
                    @empty
                        <p class="text-sm text-[#333]/40 text-center py-4">No restaurants associated</p>
                    @endforelse
                </div>
            </div>

            {{-- Order History --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#EEE0CC]">
                    <h3 class="text-lg font-bold text-[#3D2100]">Order History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#EEE0CC]/30">
                            <tr>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Order #</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                                <th class="text-right px-5 py-3 text-xs font-semibold text-[#3D2100]">Amount</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EEE0CC]">
                            @forelse($user->orders ?? [] as $order)
                                <tr class="hover:bg-[#EEE0CC]/10">
                                    <td class="px-5 py-3 font-medium text-[#3D2100]">#{{ $order->order_number ?? $order->id }}</td>
                                    <td class="px-5 py-3 text-[#333]/70">{{ $order->restaurant->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-3 text-right font-medium text-[#3D2100]">Rs. {{ number_format($order->total ?? 0) }}</td>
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
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusColors[$order->status ?? 'pending'] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($order->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-[#333]/60">{{ ($order->created_at ?? now())->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-[#333]/40">No order history</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column: Activity --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Account Activity</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div>
                            <p class="text-sm text-[#333]/70">Account created</p>
                            <p class="text-xs text-[#333]/40">{{ ($user->created_at ?? now())->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    @if($user->email_verified_at)
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm text-[#333]/70">Email verified</p>
                                <p class="text-xs text-[#333]/40">{{ $user->email_verified_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                    @if($user->last_login_at ?? null)
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm text-[#333]/70">Last login</p>
                                <p class="text-xs text-[#333]/40">{{ ($user->last_login_at ?? now())->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Quick Stats</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Total Orders</span>
                        <span class="text-lg font-bold text-[#3D2100]">{{ $user->orders->count() ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Total Spent</span>
                        <span class="text-lg font-bold text-[#3D2100]">Rs. {{ number_format($user->orders->sum('total') ?? 0) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#333]/60">Restaurants</span>
                        <span class="text-lg font-bold text-[#3D2100]">{{ $user->restaurants->count() ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
