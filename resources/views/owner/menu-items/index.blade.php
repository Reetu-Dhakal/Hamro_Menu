@extends('layouts.dashboard')

@section('title', 'Menu Items')
@section('page-title', 'Menu Items')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="menuItemsApp()">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Menu Items</h2>
            <p class="text-sm text-brown-light/70 mt-1">
                {{ $menuItems->total() }} / {{ $restaurant->activeSubscription?->plan?->menu_item_limit ?? 'N/A' }} menu items used
            </p>
            @php
                $itemCount = $restaurant->menuItems()->count();
                $limit = $restaurant->activeSubscription?->plan?->menu_item_limit ?? 1;
                $percentage = min(100, ($itemCount / max(1, $limit)) * 100);
            @endphp
            <div class="w-full max-w-xs bg-gray-100 rounded-full h-1.5 mt-2">
                <div class="bg-olive rounded-full h-1.5 transition-all" style="width: {{ $percentage }}%"></div>
            </div>
        </div>
        <button @click="openModal(null)" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Menu Item
        </button>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form action="{{ route('dashboard.owner.menu-items.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-brown-light/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search menu items..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border-gray-200 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                </div>
            </div>
            <div class="sm:w-48">
                <select name="category_id" class="w-full rounded-lg border-gray-200 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->menuItems()->count() }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2.5 bg-olive/10 text-olive text-sm font-medium rounded-lg hover:bg-olive/20 transition-colors">
                Filter
            </button>
        </form>
    </div>

    {{-- Items Grid --}}
    @if($menuItems->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($menuItems as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-shadow">
                    {{-- Item Image --}}
                    <div class="relative h-40 bg-gray-100">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif

                        {{-- Badges --}}
                        <div class="absolute top-2 left-2 flex flex-wrap gap-1">
                            @if($item->is_popular)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                    Popular
                                </span>
                            @endif
                            @if($item->is_featured)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    Featured
                                </span>
                            @endif
                        </div>

                        {{-- Availability Toggle --}}
                        <div class="absolute top-2 right-2">
                            <form action="{{ route('dashboard.owner.menu-items.toggle', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $item->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} hover:opacity-80 transition-opacity">
                                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Item Info --}}
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <h3 class="font-medium text-brown-dark text-sm leading-tight">{{ $item->name }}</h3>
                            <div class="flex items-center gap-1 flex-shrink-0">
                                @if($item->is_vegetarian)
                                    <span class="w-4 h-4 rounded-full bg-green-500 text-white flex items-center justify-center text-[8px] font-bold" title="Vegetarian">V</span>
                                @endif
                                @if($item->is_vegan)
                                    <span class="w-4 h-4 rounded-full bg-green-700 text-white flex items-center justify-center text-[8px] font-bold" title="Vegan">VG</span>
                                @endif
                                @if($item->is_gluten_free)
                                    <span class="w-4 h-4 rounded-full bg-amber-500 text-white flex items-center justify-center text-[8px] font-bold" title="Gluten Free">GF</span>
                                @endif
                            </div>
                        </div>

                        <p class="text-xs text-brown-light/60 mb-2">{{ $item->category->name ?? 'Uncategorized' }}</p>

                        @if($item->spice_level > 0)
                            <div class="flex items-center gap-0.5 mb-2">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-3 h-3 {{ $i < $item->spice_level ? 'text-red-500' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
                                @endfor
                            </div>
                        @endif

                        <div class="flex items-center justify-between">
                            <div class="flex items-baseline gap-2">
                                @if($item->discount_price)
                                    <span class="text-sm font-bold text-olive">Rs. {{ number_format($item->discount_price, 0) }}</span>
                                    <span class="text-xs text-brown-light/50 line-through">Rs. {{ number_format($item->price, 0) }}</span>
                                @else
                                    <span class="text-sm font-bold text-brown-dark">Rs. {{ number_format($item->price, 0) }}</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="openModal({{ $item->toJson() }})" class="p-1.5 text-brown-light/50 hover:text-olive hover:bg-olive/5 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('dashboard.owner.menu-items.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this menu item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-brown-light/50 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $menuItems->withQueryString()->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <h3 class="text-lg font-serif font-bold text-brown-dark mb-2">No menu items found</h3>
            <p class="text-sm text-brown-light/60 mb-4">
                @if(request('search') || request('category_id'))
                    Try adjusting your filters or search term.
                @else
                    Add your first menu item to get started.
                @endif
            </p>
            <button @click="openModal(null)" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Add Menu Item
            </button>
        </div>
    @endif

    {{-- Add/Edit Modal --}}
    <div x-show="showModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="showModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl max-w-2xl w-full mx-auto transform transition-all max-h-[90vh] overflow-y-auto"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                <form :action="editingItem ? '{{ url('dashboard/owner/menu-items') }}/' + (editingItem ? editingItem.id : '') : '{{ route('dashboard.owner.menu-items.store') }}'"
                    method="POST" enctype="multipart/form-data" class="flex flex-col max-h-[90vh]">
                    @csrf
                    <template x-if="editingItem">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
                        <h3 class="text-lg font-serif font-bold text-brown-dark" x-text="editingItem ? 'Edit Menu Item' : 'Add Menu Item'"></h3>
                        <button type="button" @click="showModal = false" class="text-brown-light/50 hover:text-brown-dark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="px-6 py-5 space-y-4 flex-1 overflow-y-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" :value="editingItem ? editingItem.name : ''" required
                                    class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Item name">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Category <span class="text-red-500">*</span></label>
                                <select name="category_id" required class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                                    <option value="">Select category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Price (Rs.) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" :value="editingItem ? editingItem.price : ''" required step="0.01" min="0"
                                    class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="0.00">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Discount Price (Rs.)</label>
                                <input type="number" name="discount_price" :value="editingItem ? editingItem.discount_price : ''" step="0.01" min="0"
                                    class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Optional">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Spice Level</label>
                                <input type="range" name="spice_level" min="0" max="5" :value="editingItem ? editingItem.spice_level : 0"
                                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-olive">
                                <div class="flex justify-between text-xs text-brown-light/50 mt-1">
                                    <span>Mild</span>
                                    <span>Hot</span>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Description</label>
                                <textarea name="description" rows="2"
                                    class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Brief description..."
                                    x-text="editingItem ? editingItem.description : ''"></textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-brown-dark mb-1.5">Image</label>
                                <input type="file" name="image" accept="image/*"
                                    class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                            </div>
                        </div>

                        {{-- Toggle Switches --}}
                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-sm font-medium text-brown-dark mb-3">Options</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_available" value="0">
                                    <input type="checkbox" name="is_available" value="1" :checked="editingItem ? editingItem.is_available : true"
                                        class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                    <span class="text-sm text-brown-dark">Available</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_popular" value="0">
                                    <input type="checkbox" name="is_popular" value="1" :checked="editingItem ? editingItem.is_popular : false"
                                        class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                    <span class="text-sm text-brown-dark">Popular</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_featured" value="0">
                                    <input type="checkbox" name="is_featured" value="1" :checked="editingItem ? editingItem.is_featured : false"
                                        class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                    <span class="text-sm text-brown-dark">Featured</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_vegetarian" value="0">
                                    <input type="checkbox" name="is_vegetarian" value="1" :checked="editingItem ? editingItem.is_vegetarian : false"
                                        class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                    <span class="text-sm text-brown-dark">Vegetarian</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_vegan" value="0">
                                    <input type="checkbox" name="is_vegan" value="1" :checked="editingItem ? editingItem.is_vegan : false"
                                        class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                    <span class="text-sm text-brown-dark">Vegan</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_gluten_free" value="0">
                                    <input type="checkbox" name="is_gluten_free" value="1" :checked="editingItem ? editingItem.is_gluten_free : false"
                                        class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                    <span class="text-sm text-brown-dark">Gluten Free</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3 flex-shrink-0">
                        <button type="button" @click="showModal = false"
                            class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex items-center px-5 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingItem ? 'Update Item' : 'Add Item'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function menuItemsApp() {
        return {
            showModal: false,
            editingItem: null,

            openModal(item) {
                this.editingItem = item;
                this.showModal = true;
            }
        };
    }
</script>
@endsection
