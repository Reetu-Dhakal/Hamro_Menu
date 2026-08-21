@extends('layouts.dashboard')

@section('title', 'Table Management')
@section('page-title', 'Table Management')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="{ showAddModal: false, editingTable: null, deleteConfirm: null }">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Table Management</h2>
            <p class="text-sm text-brown-light/70 mt-1">
                {{ $tables->count() }} / {{ $restaurant->activeSubscription?->plan?->table_limit ?? 'N/A' }} tables used
            </p>
        </div>
        <button @click="showAddModal = true; editingTable = null" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Table
        </button>
    </div>

    {{-- Tables Grid --}}
    @if($tables->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($tables as $table)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 group hover:shadow-md transition-shadow relative">
                    {{-- Status Badge --}}
                    <div class="absolute top-3 right-3">
                        @php
                            $statusColors = [
                                'available' => 'bg-green-100 text-green-800',
                                'occupied' => 'bg-red-100 text-red-800',
                                'reserved' => 'bg-amber-100 text-amber-800',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$table->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($table->status) }}
                        </span>
                    </div>

                    {{-- Table Info --}}
                    <div class="mb-4">
                        <div class="w-14 h-14 rounded-xl bg-olive/10 flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </div>
                        <h3 class="font-serif font-bold text-brown-dark text-lg">Table {{ $table->number }}</h3>
                        @if($table->name)
                            <p class="text-sm text-brown-light/60">{{ $table->name }}</p>
                        @endif
                    </div>

                    {{-- Details --}}
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center gap-2 text-sm text-brown-light/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Capacity: {{ $table->capacity }} seats</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-brown-light/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            <span class="{{ $table->is_active ? 'text-green-600' : 'text-red-500' }}">
                                {{ $table->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    {{-- QR Code --}}
                    @if($table->qr_code)
                        <div class="bg-gray-50 rounded-lg p-3 text-center mb-4">
                            <div class="w-16 h-16 mx-auto bg-white rounded-lg flex items-center justify-center border border-gray-200">
                                <svg class="w-10 h-10 text-brown-light/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            </div>
                            <p class="text-xs text-brown-light/50 mt-2">QR Code ready</p>
                        </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                        <button @click="editingTable = {{ $table->toJson() }}; showAddModal = true"
                            class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-olive/10 text-olive text-xs font-medium rounded-lg hover:bg-olive/20 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                        <a href="{{ route('dashboard.owner.tables.qr.download', $table) }}"
                            class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-50 text-blue-600 text-xs font-medium rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            QR
                        </a>
                        <form action="{{ route('dashboard.owner.tables.toggle', $table) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 {{ $table->is_active ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600' }} text-xs font-medium rounded-lg hover:opacity-80 transition-colors">
                                {{ $table->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <button @click="deleteConfirm = {{ $table->id }}"
                            class="px-2 py-2 text-brown-light/50 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </div>
            <h3 class="text-lg font-serif font-bold text-brown-dark mb-2">No tables yet</h3>
            <p class="text-sm text-brown-light/60 mb-4">Add your first table to start generating QR codes for customers.</p>
            <button @click="showAddModal = true" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Add First Table
            </button>
        </div>
    @endif

    {{-- Add/Edit Modal --}}
    <div x-show="showAddModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="showAddModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full mx-auto transform transition-all"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                <form :action="editingTable ? '{{ url('dashboard/owner/tables') }}/' + (editingTable ? editingTable.id : '') : '{{ route('dashboard.owner.tables.store') }}'" method="POST">
                    @csrf
                    <template x-if="editingTable">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-6 py-5 border-b border-gray-100">
                        <h3 class="text-lg font-serif font-bold text-brown-dark" x-text="editingTable ? 'Edit Table' : 'Add Table'"></h3>
                    </div>

                    <div class="px-6 py-5 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Table Number <span class="text-red-500">*</span></label>
                            <input type="number" name="number" :value="editingTable ? editingTable.number : ''" required min="1"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="1">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Name (optional)</label>
                            <input type="text" name="name" :value="editingTable ? editingTable.name : ''"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="e.g., Window Seat, VIP">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Capacity <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" :value="editingTable ? editingTable.capacity : 4" required min="1" max="100"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <button type="button" @click="showAddModal = false; editingTable = null"
                            class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex items-center px-5 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingTable ? 'Update Table' : 'Add Table'"></span>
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
                <h3 class="text-lg font-serif font-bold text-brown-dark text-center mb-2">Delete Table?</h3>
                <p class="text-sm text-brown-light/70 text-center mb-6">This will permanently delete this table and its QR code.</p>
                <div class="flex items-center gap-3 justify-center">
                    <button @click="deleteConfirm = null" class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                        Cancel
                    </button>
                    <form :action="'{{ url('dashboard/owner/tables') }}/' + deleteConfirm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
