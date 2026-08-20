@extends('layouts.app')

@section('title', ($restaurant->name ?? 'Restaurant') . ' Menu - HamroMenu')

@section('content')

<div class="bg-white border-b border-[#FFCE99]/40 sticky top-16 z-30">
    <div class="section-container py-3 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id)) }}" class="flex-shrink-0 text-[#8B5E34] hover:text-[#FF9644] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="font-serif font-bold text-[#562F00] truncate text-sm md:text-base">{{ $restaurant->name ?? 'Restaurant' }}</h1>
                <p class="text-xs text-[#8B5E34]/60 hidden sm:block">Digital Menu</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative hidden sm:block">
                <input type="text" id="menu-search" placeholder="Search menu..." class="pl-9 pr-4 py-2 rounded-lg border border-[#FFCE99]/60 bg-[#FFFDF1] text-[#562F00] text-sm placeholder:text-[#8B5E34]/50 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644] w-48 lg:w-64 transition-all duration-200">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#8B5E34]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button onclick="toggleCart()" class="relative p-2 rounded-lg hover:bg-[#FFCE99]/20 transition-colors">
                <svg class="w-5 h-5 text-[#562F00]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                <span id="cart-count-badge" class="absolute -top-1 -right-1 w-5 h-5 bg-[#FF9644] text-white text-xs font-bold rounded-full flex items-center justify-center hidden">0</span>
            </button>
        </div>
    </div>
</div>

@if(session('table'))
    <div class="bg-[#607456]/10 border-b border-[#607456]/20">
        <div class="section-container py-2 flex items-center justify-center gap-2 text-sm text-[#607456] font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            You are seated at Table {{ session('table') }}
        </div>
    </div>
@endif

<section class="section-container py-6 md:py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="hidden lg:block w-56 flex-shrink-0">
            <div class="sticky top-36">
                <h3 class="text-xs font-semibold text-[#8B5E34]/60 uppercase tracking-wider mb-3 px-2">Categories</h3>
                <nav class="space-y-1" id="category-nav">
                    <button onclick="scrollToCategory('all')" class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium bg-[#FF9644] text-white transition-all duration-200 category-btn" data-category="all">All Items</button>
                    @if(isset($categories))
                        @foreach($categories as $category)
                            <button onclick="scrollToCategory('cat-{{ $category->id }}')" class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium text-[#8B5E34] hover:bg-[#FFCE99]/20 hover:text-[#FF9644] transition-all duration-200 category-btn" data-category="cat-{{ $category->id }}">{{ $category->name }}</button>
                        @endforeach
                    @endif
                </nav>
            </div>
        </aside>

        <div class="lg:hidden overflow-x-auto pb-2 mb-2 -mx-4 px-4">
            <div class="flex gap-2 min-w-max" id="category-nav-mobile">
                <button onclick="scrollToCategory('all')" class="px-4 py-2 rounded-full text-sm font-medium bg-[#FF9644] text-white whitespace-nowrap transition-all duration-200 category-btn" data-category="all">All</button>
                @if(isset($categories))
                    @foreach($categories as $category)
                        <button onclick="scrollToCategory('cat-{{ $category->id }}')" class="px-4 py-2 rounded-full text-sm font-medium text-[#8B5E34] bg-white border border-[#FFCE99]/60 whitespace-nowrap hover:border-[#FF9644] hover:text-[#FF9644] transition-all duration-200 category-btn" data-category="cat-{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                @endif
            </div>
        </div>

        <main class="flex-1 min-w-0">
            <div id="category-all" class="mb-10 menu-category" data-name="all">
                <h2 class="text-2xl font-serif font-bold text-[#562F00] mb-5">All Items</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @if(isset($menuItems))
                        @foreach($menuItems as $item)
                            <div class="menu-item bg-white rounded-xl shadow-md border border-[#FFCE99]/40 overflow-hidden transition-all duration-300 hover:shadow-lg group" data-name="{{ strtolower($item->name) }}">
                                <div class="h-40 bg-gradient-to-br from-[#FFCE99]/30 to-[#607456]/10 relative overflow-hidden">
                                    @if($item->image ?? false)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <span class="text-4xl">{{ $item->is_vegetarian ? '🥗' : '🍽️' }}</span>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 flex flex-wrap gap-1">
                                        @if($item->is_popular ?? false)
                                            <span class="px-2 py-0.5 bg-[#FF9644] text-white text-xs font-bold rounded-full">Popular</span>
                                        @endif
                                        @if($item->is_recommended ?? false)
                                            <span class="px-2 py-0.5 bg-[#607456] text-white text-xs font-bold rounded-full">Recommended</span>
                                        @endif
                                    </div>
                                    <div class="absolute top-2 right-2 flex gap-1">
                                        @if($item->is_vegetarian ?? false)
                                            <span class="w-6 h-6 bg-green-500 text-white text-xs font-bold rounded-full flex items-center justify-center" title="Vegetarian">V</span>
                                        @endif
                                        @if($item->is_vegan ?? false)
                                            <span class="w-6 h-6 bg-green-600 text-white text-xs font-bold rounded-full flex items-center justify-center" title="Vegan">VG</span>
                                        @endif
                                        @if($item->is_gluten_free ?? false)
                                            <span class="w-6 h-6 bg-amber-600 text-white text-xs font-bold rounded-full flex items-center justify-center" title="Gluten Free">GF</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <h3 class="font-serif font-bold text-[#562F00] text-sm leading-tight">{{ $item->name }}</h3>
                                        @if($item->spice_level ?? 0)
                                            <div class="flex gap-0.5 flex-shrink-0">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <span class="text-xs {{ $i <= $item->spice_level ? 'opacity-100' : 'opacity-20' }}">🌶️</span>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                    @if($item->description ?? false)
                                        <p class="text-xs text-[#8B5E34] line-clamp-2 mb-3 leading-relaxed">{{ $item->description }}</p>
                                    @endif
                                    <div class="flex items-center justify-between mt-auto">
                                        <div>
                                            @if($item->discount_price ?? false)
                                                <span class="text-xs text-[#8B5E34]/50 line-through">Rs. {{ number_format($item->price) }}</span>
                                                <span class="text-[#FF9644] font-bold text-sm ml-1">Rs. {{ number_format($item->discount_price) }}</span>
                                            @else
                                                <span class="text-[#FF9644] font-bold text-sm">Rs. {{ number_format($item->price) }}</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2" id="cart-controls-{{ $item->id }}">
                                            <button onclick="addToCart({{ $item->id }}, '{{ $restaurant->slug ?? $restaurant->id }}')" class="px-3 py-1.5 bg-[#FF9644] text-white text-xs font-semibold rounded-lg hover:bg-[#E8833A] transition-all duration-200 hover:shadow-md">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            @if(isset($categories))
                @foreach($categories as $category)
                    <div id="category-cat-{{ $category->id }}" class="mb-10 menu-category" data-name="{{ strtolower($category->name) }}">
                        <h2 class="text-2xl font-serif font-bold text-[#562F00] mb-5">{{ $category->name }}</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                            @if(isset($category->menuItems))
                                @foreach($category->menuItems as $item)
                                    <div class="menu-item bg-white rounded-xl shadow-md border border-[#FFCE99]/40 overflow-hidden transition-all duration-300 hover:shadow-lg group" data-name="{{ strtolower($item->name) }}">
                                        <div class="h-40 bg-gradient-to-br from-[#FFCE99]/30 to-[#607456]/10 relative overflow-hidden">
                                            @if($item->image ?? false)
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <span class="text-4xl">{{ $item->is_vegetarian ? '🥗' : '🍽️' }}</span>
                                                </div>
                                            @endif
                                            <div class="absolute top-2 left-2 flex flex-wrap gap-1">
                                                @if($item->is_popular ?? false)
                                                    <span class="px-2 py-0.5 bg-[#FF9644] text-white text-xs font-bold rounded-full">Popular</span>
                                                @endif
                                                @if($item->is_recommended ?? false)
                                                    <span class="px-2 py-0.5 bg-[#607456] text-white text-xs font-bold rounded-full">Recommended</span>
                                                @endif
                                            </div>
                                            <div class="absolute top-2 right-2 flex gap-1">
                                                @if($item->is_vegetarian ?? false)
                                                    <span class="w-6 h-6 bg-green-500 text-white text-xs font-bold rounded-full flex items-center justify-center">V</span>
                                                @endif
                                                @if($item->is_vegan ?? false)
                                                    <span class="w-6 h-6 bg-green-600 text-white text-xs font-bold rounded-full flex items-center justify-center">VG</span>
                                                @endif
                                                @if($item->is_gluten_free ?? false)
                                                    <span class="w-6 h-6 bg-amber-600 text-white text-xs font-bold rounded-full flex items-center justify-center">GF</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="p-4">
                                            <div class="flex items-start justify-between gap-2 mb-1">
                                                <h3 class="font-serif font-bold text-[#562F00] text-sm leading-tight">{{ $item->name }}</h3>
                                                @if($item->spice_level ?? 0)
                                                    <div class="flex gap-0.5 flex-shrink-0">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <span class="text-xs {{ $i <= $item->spice_level ? 'opacity-100' : 'opacity-20' }}">🌶️</span>
                                                        @endfor
                                                    </div>
                                                @endif
                                            </div>
                                            @if($item->description ?? false)
                                                <p class="text-xs text-[#8B5E34] line-clamp-2 mb-3 leading-relaxed">{{ $item->description }}</p>
                                            @endif
                                            <div class="flex items-center justify-between mt-auto">
                                                <div>
                                                    @if($item->discount_price ?? false)
                                                        <span class="text-xs text-[#8B5E34]/50 line-through">Rs. {{ number_format($item->price) }}</span>
                                                        <span class="text-[#FF9644] font-bold text-sm ml-1">Rs. {{ number_format($item->discount_price) }}</span>
                                                    @else
                                                        <span class="text-[#FF9644] font-bold text-sm">Rs. {{ number_format($item->price) }}</span>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-2" id="cart-controls-{{ $item->id }}">
                                                    <button onclick="addToCart({{ $item->id }}, '{{ $restaurant->slug ?? $restaurant->id }}')" class="px-3 py-1.5 bg-[#FF9644] text-white text-xs font-semibold rounded-lg hover:bg-[#E8833A] transition-all duration-200 hover:shadow-md">Add</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </main>
    </div>
</section>

<div id="cart-overlay" class="fixed inset-0 bg-black/50 z-40 hidden" onclick="toggleCart()"></div>

<aside id="cart-sidebar" class="fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 flex flex-col">
    <div class="flex items-center justify-between p-5 border-b border-[#FFCE99]/40">
        <div>
            <h2 class="font-serif font-bold text-[#562F00] text-lg">Your Cart</h2>
            <p class="text-xs text-[#8B5E34]/60" id="cart-restaurant-name">{{ $restaurant->name ?? '' }}</p>
        </div>
        <button onclick="toggleCart()" class="p-2 rounded-lg hover:bg-[#FFCE99]/20 transition-colors">
            <svg class="w-5 h-5 text-[#562F00]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div id="cart-items" class="flex-1 overflow-y-auto p-5 space-y-4">
        <div id="cart-empty" class="text-center py-12">
            <svg class="w-16 h-16 text-[#FFCE99] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            <p class="text-[#8B5E34] font-medium">Your cart is empty</p>
            <p class="text-xs text-[#8B5E34]/60 mt-1">Add items from the menu to get started</p>
        </div>
        <div id="cart-items-list" class="space-y-3 hidden"></div>
    </div>
    <div id="cart-footer" class="border-t border-[#FFCE99]/40 p-5 space-y-3 hidden">
        <div class="flex justify-between text-sm text-[#8B5E34]">
            <span>Subtotal</span>
            <span id="cart-subtotal">Rs. 0</span>
        </div>
        <div class="flex justify-between text-sm text-[#8B5E34]">
            <span>Tax (13%)</span>
            <span id="cart-tax">Rs. 0</span>
        </div>
        <div class="flex justify-between font-bold text-[#562F00] text-lg pt-2 border-t border-[#FFCE99]/40">
            <span>Total</span>
            <span id="cart-total">Rs. 0</span>
        </div>
        <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/cart') }}" class="block w-full text-center px-6 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
            Proceed to Checkout
        </a>
    </div>
</aside>

@endsection

@push('scripts')
<script>
    const CART_KEY = 'hamromenu_cart';
    const RESTAURANT_SLUG = '{{ $restaurant->slug ?? $restaurant->id }}';

    function getCart() {
        const cart = localStorage.getItem(CART_KEY + '_' + RESTAURANT_SLUG);
        return cart ? JSON.parse(cart) : [];
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY + '_' + RESTAURANT_SLUG, JSON.stringify(cart));
        renderCart();
        updateCartBadge();
    }

    function addToCart(itemId, restaurantSlug) {
        const cart = getCart();
        const existing = cart.find(i => i.id === itemId);
        if (existing) {
            existing.quantity++;
        } else {
            cart.push({ id: itemId, quantity: 1, instructions: '' });
        }
        saveCart(cart);
        updateCartItemUI(itemId, cart);
        showAddedToast();
    }

    function updateQuantity(itemId, delta) {
        const cart = getCart();
        const item = cart.find(i => i.id === itemId);
        if (item) {
            item.quantity += delta;
            if (item.quantity <= 0) {
                removeFromCart(itemId);
                return;
            }
        }
        saveCart(cart);
        updateCartItemUI(itemId, cart);
    }

    function removeFromCart(itemId) {
        let cart = getCart();
        cart = cart.filter(i => i.id !== itemId);
        saveCart(cart);
    }

    function updateInstructions(itemId, instructions) {
        const cart = getCart();
        const item = cart.find(i => i.id === itemId);
        if (item) {
            item.instructions = instructions;
            saveCart(cart);
        }
    }

    function updateCartItemUI(itemId, cart) {
        const container = document.getElementById('cart-controls-' + itemId);
        if (!container) return;
        const item = cart.find(i => i.id === itemId);
        if (item) {
            container.innerHTML = `
                <button onclick="updateQuantity(${itemId}, -1)" class="w-7 h-7 rounded-full bg-[#FFCE99]/40 text-[#562F00] font-bold text-sm flex items-center justify-center hover:bg-[#FFCE99] transition-colors">-</button>
                <span class="text-sm font-semibold text-[#562F00] w-5 text-center">${item.quantity}</span>
                <button onclick="updateQuantity(${itemId}, 1)" class="w-7 h-7 rounded-full bg-[#FF9644] text-white font-bold text-sm flex items-center justify-center hover:bg-[#E8833A] transition-colors">+</button>
            `;
        } else {
            container.innerHTML = `<button onclick="addToCart(${itemId}, '${RESTAURANT_SLUG}')" class="px-3 py-1.5 bg-[#FF9644] text-white text-xs font-semibold rounded-lg hover:bg-[#E8833A] transition-all duration-200 hover:shadow-md">Add</button>`;
        }
    }

    function renderCart() {
        const cart = getCart();
        const listEl = document.getElementById('cart-items-list');
        const emptyEl = document.getElementById('cart-empty');
        const footerEl = document.getElementById('cart-footer');

        if (cart.length === 0) {
            emptyEl.classList.remove('hidden');
            listEl.classList.add('hidden');
            footerEl.classList.add('hidden');
            return;
        }

        emptyEl.classList.add('hidden');
        listEl.classList.remove('hidden');
        footerEl.classList.remove('hidden');

        let html = '';
        let subtotal = 0;

        cart.forEach(item => {
            const price = item.discount_price || item.price || 0;
            const itemTotal = price * item.quantity;
            subtotal += itemTotal;
            html += `
                <div class="bg-[#FFFDF1] rounded-xl p-3 border border-[#FFCE99]/30">
                    <div class="flex items-start gap-3">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-sm text-[#562F00] truncate">${item.name || 'Item #' + item.id}</h4>
                            <p class="text-[#FF9644] font-bold text-sm">Rs. ${price}</p>
                        </div>
                        <button onclick="removeFromCart(${item.id})" class="text-[#8B5E34]/40 hover:text-red-500 transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center gap-2">
                            <button onclick="updateQuantity(${item.id}, -1)" class="w-7 h-7 rounded-full bg-[#FFCE99]/40 text-[#562F00] font-bold text-sm flex items-center justify-center hover:bg-[#FFCE99] transition-colors">-</button>
                            <span class="text-sm font-semibold text-[#562F00] w-5 text-center">${item.quantity}</span>
                            <button onclick="updateQuantity(${item.id}, 1)" class="w-7 h-7 rounded-full bg-[#FF9644] text-white font-bold text-sm flex items-center justify-center hover:bg-[#E8833A] transition-colors">+</button>
                        </div>
                        <span class="text-sm font-bold text-[#562F00]">Rs. ${itemTotal}</span>
                    </div>
                    <input type="text" placeholder="Special instructions..." value="${item.instructions || ''}" onchange="updateInstructions(${item.id}, this.value)" class="w-full mt-2 px-3 py-1.5 text-xs border border-[#FFCE99]/40 rounded-lg bg-white text-[#562F00] placeholder:text-[#8B5E34]/40 focus:outline-none focus:ring-1 focus:ring-[#FF9644]/50">
                </div>
            `;
        });

        listEl.innerHTML = html;

        const tax = Math.round(subtotal * 0.13);
        const total = subtotal + tax;
        document.getElementById('cart-subtotal').textContent = 'Rs. ' + subtotal;
        document.getElementById('cart-tax').textContent = 'Rs. ' + tax;
        document.getElementById('cart-total').textContent = 'Rs. ' + total;
    }

    function updateCartBadge() {
        const cart = getCart();
        const count = cart.reduce((sum, item) => sum + item.quantity, 0);
        const badge = document.getElementById('cart-count-badge');
        if (count > 0) {
            badge.textContent = count;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }

    function toggleCart() {
        const sidebar = document.getElementById('cart-sidebar');
        const overlay = document.getElementById('cart-overlay');
        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
    }

    function showAddedToast() {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-6 right-6 bg-[#607456] text-white px-5 py-3 rounded-lg shadow-xl text-sm font-medium z-50 animate-[fadeInUp_0.3s_ease-out]';
        toast.textContent = 'Added to cart!';
        document.body.appendChild(toast);
        setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity 0.3s'; setTimeout(() => toast.remove(), 300); }, 2000);
    }

    function scrollToCategory(categoryId) {
        const el = document.getElementById('category-' + categoryId);
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.classList.remove('bg-[#FF9644]', 'text-white');
            btn.classList.add('text-[#8B5E34]');
        });
        document.querySelectorAll(`.category-btn[data-category="${categoryId}"]`).forEach(btn => {
            btn.classList.add('bg-[#FF9644]', 'text-white');
            btn.classList.remove('text-[#8B5E34]');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderCart();
        updateCartBadge();

        document.getElementById('menu-search')?.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('.menu-item').forEach(item => {
                const name = item.dataset.name || '';
                item.style.display = name.includes(query) ? '' : 'none';
            });
        });

        document.querySelectorAll('.menu-category').forEach(section => {
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const cat = entry.target.dataset.name;
                        document.querySelectorAll('.category-btn').forEach(btn => {
                            btn.classList.remove('bg-[#FF9644]', 'text-white');
                            btn.classList.add('text-[#8B5E34]');
                        });
                        document.querySelectorAll(`.category-btn[data-category="${cat}"]`).forEach(btn => {
                            btn.classList.add('bg-[#FF9644]', 'text-white');
                            btn.classList.remove('text-[#8B5E34]');
                        });
                    }
                });
            }, { rootMargin: '-100px 0px -60% 0px' });
            observer.observe(section);
        });
    });
</script>
@endpush
