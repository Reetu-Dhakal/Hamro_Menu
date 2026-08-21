@extends('layouts.dashboard')

@section('title', 'Subscriptions')
@section('page-title', 'Subscriptions')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-xl font-bold text-[#3D2100]">Subscriptions</h2>
        <p class="text-sm text-[#333]/60 mt-0.5">Manage all restaurant subscriptions</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
        <form method="GET" action="{{ url('/dashboard/admin/subscriptions') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex gap-2 flex-wrap">
                @php
                    $statusFilter = request('status');
                    $filters = [
                        '' => 'All',
                        'active' => 'Active',
                        'cancelled' => 'Cancelled',
                        'expired' => 'Expired',
                        'trialing' => 'Trial',
                        'past_due' => 'Past Due',
                    ];
                @endphp
                @foreach($filters as $value => $label)
                    <a href="{{ url('/dashboard/admin/subscriptions') }}?status={{ $value }}"
                        class="px-4 py-2 text-sm font-medium rounded-lg transition-all
                            {{ $statusFilter === $value ? 'bg-[#607456] text-white' : 'border border-[#EEE0CC] text-[#333]/60 hover:border-[#607456]/40 hover:text-[#607456]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </form>
    </div>

    {{-- Subscriptions Table --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#EEE0CC]/30">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Plan</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Start Date</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Expires</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-[#3D2100]">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEE0CC]">
                    @forelse($subscriptions ?? [] as $sub)
                        <tr class="hover:bg-[#EEE0CC]/10">
                            <td class="px-5 py-3">
                                <p class="font-medium text-[#3D2100]">{{ $sub->restaurant->name ?? 'N/A' }}</p>
                                <p class="text-xs text-[#333]/50">{{ $sub->restaurant->owner->email ?? '' }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-[#607456]/10 text-[#607456]">{{ $sub->plan->name ?? 'N/A' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                        'expired' => 'bg-gray-100 text-gray-600',
                                        'trialing' => 'bg-blue-100 text-blue-700',
                                        'past_due' => 'bg-yellow-100 text-yellow-700',
                                    ];
                                @endphp
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusColors[$sub->status ?? 'active'] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst(str_replace('_', ' ', $sub->status ?? 'active')) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-[#333]/60">{{ ($sub->starts_at ?? now())->format('M d, Y') }}</td>
                            <td class="px-5 py-3 text-[#333]/60">{{ ($sub->ends_at ?? null)?->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="px-5 py-3 text-right font-medium text-[#3D2100]">Rs. {{ number_format($sub->amount ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-[#333]/40">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-[#333]/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                    <p class="font-medium">No subscriptions found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($subscriptions) && $subscriptions->hasPages())
            <div class="px-5 py-4 border-t border-[#EEE0CC]">
                {{ $subscriptions->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
