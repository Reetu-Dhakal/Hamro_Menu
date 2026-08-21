@extends('layouts.dashboard')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="{ showAddModal: false, editingStaff: null, deleteConfirm: null, showTempPassword: null }">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Staff Management</h2>
            <p class="text-sm text-brown-light/70 mt-1">Manage your restaurant staff members.</p>
        </div>
        <button @click="showAddModal = true; editingStaff = null" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Staff
        </button>
    </div>

    {{-- Staff Table --}}
    @if($staff->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-brown-light/60 uppercase tracking-wider bg-gray-50/50">
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Phone</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($staff as $member)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-olive/10 flex items-center justify-center text-olive font-semibold text-sm flex-shrink-0">
                                            {{ substr($member->name, 0, 1) }}
                                        </div>
                                        <span class="font-medium text-brown-dark">{{ $member->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-brown-light">{{ $member->email }}</td>
                                <td class="px-6 py-4 text-sm text-brown-light">{{ $member->phone ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-olive/10 text-olive capitalize">
                                        {{ $member->pivot->role ?? 'Staff' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($member->pivot->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button @click="editingStaff = {{ $member->toJson() }}; showAddModal = true"
                                            class="p-2 text-brown-light/50 hover:text-olive hover:bg-olive/5 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('dashboard.owner.staff.toggle', $member) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 text-brown-light/50 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Toggle Status">
                                                @if($member->pivot->is_active)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                @endif
                                            </button>
                                        </form>
                                        <button @click="deleteConfirm = {{ $member->id }}"
                                            class="p-2 text-brown-light/50 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Remove">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <h3 class="text-lg font-serif font-bold text-brown-dark mb-2">No staff members</h3>
            <p class="text-sm text-brown-light/60 mb-4">Add your first staff member to help manage your restaurant.</p>
            <button @click="showAddModal = true" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Add First Staff
            </button>
        </div>
    @endif

    {{-- Add/Edit Modal --}}
    <div x-show="showAddModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="showAddModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-auto transform transition-all"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                <form :action="editingStaff ? '{{ url('dashboard/owner/staff') }}/' + (editingStaff ? editingStaff.id : '') : '{{ route('dashboard.owner.staff.store') }}'" method="POST">
                    @csrf
                    <template x-if="editingStaff">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-6 py-5 border-b border-gray-100">
                        <h3 class="text-lg font-serif font-bold text-brown-dark" x-text="editingStaff ? 'Edit Staff Member' : 'Add Staff Member'"></h3>
                    </div>

                    <div class="px-6 py-5 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" :value="editingStaff ? editingStaff.name : ''" required
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Full name">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" :value="editingStaff ? editingStaff.email : ''" required
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="email@example.com">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Phone</label>
                            <input type="text" name="phone" :value="editingStaff ? editingStaff.phone : ''"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="+977 98XXXXXXXX">
                            @error('phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        @if(!editingStaff)
                            <div class="bg-olive/5 rounded-lg p-3">
                                <p class="text-xs text-brown-light/70">
                                    <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    A temporary password will be generated. The staff member should change it on first login.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <button type="button" @click="showAddModal = false; editingStaff = null"
                            class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex items-center px-5 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingStaff ? 'Update Staff' : 'Add Staff'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation --}}
    <div x-show="deleteConfirm" x-transition class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="deleteConfirm = null"></div>
            <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full mx-auto p-6">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-lg font-serif font-bold text-brown-dark text-center mb-2">Remove Staff Member?</h3>
                <p class="text-sm text-brown-light/70 text-center mb-6">This will remove the staff member from your restaurant. Their account will remain active but they won't have access to your dashboard.</p>
                <div class="flex items-center gap-3 justify-center">
                    <button @click="deleteConfirm = null" class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                        Cancel
                    </button>
                    <form :action="'{{ url('dashboard/owner/staff') }}/' + deleteConfirm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                            Remove
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
