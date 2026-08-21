@extends('layouts.dashboard')

@section('title', 'All Users')
@section('page-title', 'All Users')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-xl font-bold text-[#3D2100]">All Users</h2>
        <p class="text-sm text-[#333]/60 mt-0.5">Manage platform users</p>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
        <form method="GET" action="{{ url('/dashboard/admin/users') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#333]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none">
                </div>
            </div>
            <select name="role" class="px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-white">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="owner" {{ request('role') === 'owner' ? 'selected' : '' }}>Owner</option>
                <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
            </select>
            <button type="submit" class="px-6 py-2.5 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">Filter</button>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#EEE0CC]/30">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">User</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Email</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Role</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Joined</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-[#3D2100]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEE0CC]">
                    @forelse($users ?? [] as $user)
                        <tr class="hover:bg-[#EEE0CC]/10">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#607456]/10 flex items-center justify-center text-[#607456] font-semibold text-sm flex-shrink-0">
                                        {{ substr($user->name ?? 'U', 0, 1) }}
                                    </div>
                                    <p class="font-medium text-[#3D2100]">{{ $user->name ?? 'N/A' }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-[#333]/70">{{ $user->email ?? 'N/A' }}</td>
                            <td class="px-5 py-3">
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
                            </td>
                            <td class="px-5 py-3 text-[#333]/60">{{ ($user->created_at ?? now())->format('M d, Y') }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end">
                                    <a href="{{ url('/dashboard/admin/users/' . $user->id) }}" class="p-1.5 rounded-lg hover:bg-[#607456]/10 text-[#333]/50 hover:text-[#607456] transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-[#333]/40">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-[#333]/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    <p class="font-medium">No users found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($users) && $users->hasPages())
            <div class="px-5 py-4 border-t border-[#EEE0CC]">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
