@extends('layouts.dashboard')

@section('title', 'Menu Categories')
@section('page-title', 'Menu Categories')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="{ showAddModal: false, editingCategory: null, deleteConfirm: null }">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Menu Categories</h2>
            <p class="text-sm text-brown-light/70 mt-1">
                {{ $categories->count() }} / {{ $restaurant->activeSubscription?->plan?->menu_item_limit ?? 'N/A' }} categories used
            </p>
        </div>
        <button @click="showAddModal = true; editingCategory = null" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Category
        </button>
    </div>

    {{-- Categories List --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        @if($categories->count() > 0)
            <div class="divide-y divide-gray-50">
                @foreach($categories as $category)
                    <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/50 transition-colors group" data-id="{{ $category->id }}">
                        {{-- Drag Handle --}}
                        <div class="cursor-grab text-brown-light/30 hover:text-brown-light/60 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/></svg>
                        </div>

                        {{-- Category Image --}}
                        <div class="w-10 h-10 rounded-lg bg-olive/10 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            @endif
                        </div>

                        {{-- Category Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-brown-dark">{{ $category->name }}</p>
                            @if($category->description)
                                <p class="text-xs text-brown-light/60 truncate">{{ $category->description }}</p>
                            @endif
                        </div>

                        {{-- Item Count --}}
                        <div class="hidden sm:flex items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-olive/10 text-olive">
                                {{ $category->menuItems()->count() }} items
                            </span>
                        </div>

                        {{-- Active Status --}}
                        <div class="hidden sm:block">
                            @if($category->is_active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button @click="editingCategory = {{ $category->toJson() }}; showAddModal = true"
                                class="p-2 text-brown-light/50 hover:text-olive hover:bg-olive/5 rounded-lg transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form action="{{ route('dashboard.owner.categories.update', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="is_active" value="{{ $category->is_active ? '0' : '1' }}">
                                <input type="hidden" name="name" value="{{ $category->name }}">
                                <button type="submit" class="p-2 text-brown-light/50 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Toggle Active">
                                    @if($category->is_active)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </button>
                            </form>
                            <button @click="deleteConfirm = {{ $category->id }}"
                                class="p-2 text-brown-light/50 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-lg font-serif font-bold text-brown-dark mb-2">No categories yet</h3>
                <p class="text-sm text-brown-light/60 mb-4">Create your first menu category to get started.</p>
                <button @click="showAddModal = true" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add First Category
                </button>
            </div>
        @endif
    </div>

    {{-- Add/Edit Modal --}}
    <div x-show="showAddModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="showAddModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-auto transform transition-all"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                <form :action="editingCategory ? '{{ url('dashboard/owner/categories') }}/' + (editingCategory ? editingCategory.id : '') : '{{ route('dashboard.owner.categories.store') }}'" method="POST" enctype="multipart/form-data">
                    @csrf
                    <template x-if="editingCategory">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-6 py-5 border-b border-gray-100">
                        <h3 class="text-lg font-serif font-bold text-brown-dark" x-text="editingCategory ? 'Edit Category' : 'Add Category'"></h3>
                    </div>

                    <div class="px-6 py-5 space-y-4">
                        <div>
                            <label for="modal-name" class="block text-sm font-medium text-brown-dark mb-1.5">Category Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="modal-name" :value="editingCategory ? editingCategory.name : ''" required
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="e.g., Appetizers, Main Course">
                        </div>

                        <div>
                            <label for="modal-description" class="block text-sm font-medium text-brown-dark mb-1.5">Description</label>
                            <textarea name="description" id="modal-description" rows="2"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Brief description of this category..."
                                x-text="editingCategory ? editingCategory.description : ''"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Category Image</label>
                            <input type="file" name="image" accept="image/*" class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <button type="button" @click="showAddModal = false; editingCategory = null"
                            class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex items-center px-5 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingCategory ? 'Update Category' : 'Add Category'"></span>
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
                <h3 class="text-lg font-serif font-bold text-brown-dark text-center mb-2">Delete Category?</h3>
                <p class="text-sm text-brown-light/70 text-center mb-6">This will permanently delete this category. Menu items in this category will be unassigned.</p>
                <div class="flex items-center gap-3 justify-center">
                    <button @click="deleteConfirm = null" class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                        Cancel
                    </button>
                    <form :action="'{{ url('dashboard/owner/categories') }}/' + deleteConfirm" method="POST">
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
