@extends('layouts.dashboard')

@section('title', 'Restaurant Verifications')
@section('page-title', 'Restaurant Verifications')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#3D2100]">Restaurant Verifications</h2>
            <p class="text-sm text-[#333]/60 mt-0.5">Review and manage restaurant verification requests</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Pending Review</p>
            <p class="text-xl font-bold text-yellow-600">{{ $pendingCount ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Rejected</p>
            <p class="text-xl font-bold text-red-600">{{ $rejectedCount ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Approved Today</p>
            <p class="text-xl font-bold text-green-600">{{ $approvedToday ?? 0 }}</p>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('dashboard.admin.verifications.index') }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ !request('status') ? 'bg-[#607456] text-white' : 'bg-[#EEE0CC]/30 text-[#333]/70 hover:bg-[#EEE0CC]/50' }}">
                All Pending
            </a>
            <a href="{{ route('dashboard.admin.verifications.index', ['status' => 'pending']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('status') === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-[#EEE0CC]/30 text-[#333]/70 hover:bg-[#EEE0CC]/50' }}">
                Pending
            </a>
            <a href="{{ route('dashboard.admin.verifications.index', ['status' => 'rejected']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('status') === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-[#EEE0CC]/30 text-[#333]/70 hover:bg-[#EEE0CC]/50' }}">
                Rejected
            </a>
        </div>
    </div>

    {{-- Restaurants Table --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#EEE0CC]/30">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Owner</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Business #</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Submitted</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-[#3D2100]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEE0CC]">
                    @forelse($restaurants ?? [] as $restaurant)
                        <tr class="hover:bg-[#EEE0CC]/10">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-[#607456]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-[#3D2100]">{{ $restaurant->name }}</p>
                                        <p class="text-xs text-[#333]/50">{{ $restaurant->cuisine_type ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-[#333]/70">{{ $restaurant->owner->name ?? 'N/A' }}</td>
                            <td class="px-5 py-3 text-[#333]/70">{{ $restaurant->business_registration_number ?? 'N/A' }}</td>
                            <td class="px-5 py-3 text-[#333]/60">{{ ($restaurant->created_at ?? now())->format('M d, Y') }}</td>
                            <td class="px-5 py-3">
                                @if(($restaurant->status ?? '') === 'pending')
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                                @elseif(($restaurant->status ?? '') === 'rejected')
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">Rejected</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('dashboard.admin.verifications.show', $restaurant) }}" class="p-1.5 rounded-lg hover:bg-[#607456]/10 text-[#333]/50 hover:text-[#607456] transition-colors" title="Review">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-[#333]/40">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-[#333]/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <p class="font-medium">No verification requests found</p>
                                    <p class="text-xs mt-1">All caught up!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if(isset($restaurants) && $restaurants->hasPages())
            <div class="px-5 py-4 border-t border-[#EEE0CC]">
                {{ $restaurants->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
