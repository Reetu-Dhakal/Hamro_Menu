@extends('layouts.dashboard')

@section('title', 'All Restaurants')
@section('page-title', 'All Restaurants')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#3D2100]">All Restaurants</h2>
            <p class="text-sm text-[#333]/60 mt-0.5">Manage all registered restaurants</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Total</p>
            <p class="text-xl font-bold text-[#3D2100]">{{ $totalRestaurants ?? $restaurants->total() ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Active</p>
            <p class="text-xl font-bold text-green-600">{{ $activeCount ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Pending</p>
            <p class="text-xl font-bold text-yellow-600">{{ $pendingCount ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
            <p class="text-xs text-[#333]/60">Suspended</p>
            <p class="text-xl font-bold text-red-600">{{ $suspendedCount ?? 0 }}</p>
        </div>
    </div>

    {{-- Search/Filter --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
        <form method="GET" action="{{ url('/dashboard/admin/restaurants') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#333]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search restaurants..." class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                </div>
            </div>
            <select name="status" class="px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-white">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            <select name="plan" class="px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-white">
                <option value="">All Plans</option>
                @foreach($plans ?? [] as $plan)
                    <option value="{{ $plan->slug }}" {{ request('plan') === $plan->slug ? 'selected' : '' }}>{{ $plan->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-2.5 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">Filter</button>
        </form>
    </div>

    {{-- Restaurants Table --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#EEE0CC]/30">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Owner</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Cuisine</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Plan</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Rating</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Featured</th>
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
                                        <p class="text-xs text-[#333]/50">{{ $restaurant->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-[#333]/70">{{ $restaurant->owner->name ?? 'N/A' }}</td>
                            <td class="px-5 py-3 text-[#333]/70">{{ $restaurant->cuisine_type ?? 'N/A' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-[#607456]/10 text-[#607456]">{{ $restaurant->plan->name ?? 'Free' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                @if($restaurant->status === 'active')
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                                @elseif($restaurant->status === 'pending')
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span class="text-sm text-[#333]/70">{{ $restaurant->rating ?? '0.0' }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                @if($restaurant->is_featured)
                                    <svg class="w-5 h-5 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @else
                                    <svg class="w-5 h-5 text-[#333]/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ url('/dashboard/admin/restaurants/' . $restaurant->id) }}" class="p-1.5 rounded-lg hover:bg-[#607456]/10 text-[#333]/50 hover:text-[#607456] transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ url('/dashboard/admin/restaurants/' . $restaurant->id . '/toggle-active') }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-1.5 rounded-lg hover:bg-green-50 text-[#333]/50 hover:text-green-600 transition-colors" title="{{ $restaurant->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ url('/dashboard/admin/restaurants/' . $restaurant->id . '/toggle-featured') }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-1.5 rounded-lg hover:bg-yellow-50 text-[#333]/50 hover:text-yellow-500 transition-colors" title="Toggle Featured">
                                            <svg class="w-4 h-4 {{ $restaurant->is_featured ? 'text-yellow-500 fill-current' : '' }}" fill="{{ $restaurant->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-[#333]/40">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-[#333]/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <p class="font-medium">No restaurants found</p>
                                    <p class="text-xs mt-1">Try adjusting your search or filter criteria</p>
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
