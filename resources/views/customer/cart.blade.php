@extends('layouts.app')

@section('title', 'Cart - HamroMenu')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center gap-3 mb-8">
                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/menu') }}" class="text-[#8B5E34] hover:text-[#FF9644] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00]">Your Cart</h1>
                    <p class="text-sm text-[#8B5E34]">{{ $restaurant->name ?? 'Restaurant' }}</p>
                </div>
            </div>

            <div id="cart-empty-state" class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-12 text-center">
                <svg class="w-20 h-20 text-[#FFCE99] mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                <h2 class="text-xl font-serif font-bold text-[#562F00] mb-2">Your cart is empty</h2>
                <p class="text-[#8B5E34] mb-6">Add some delicious items from the menu to get started.</p>
                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/menu') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Browse Menu
                </a>
            </div>

            <div id="cart-content" class="hidden space-y-6">
                <div id="cart-items-container" class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 divide-y divide-[#FFCE99]/20"></div>

                <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                    <h3 class="font-serif font-bold text-[#562F00] mb-4">Order Summary</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm text-[#8B5E34]">
                            <span>Subtotal</span>
                            <span id="cart-subtotal">Rs. 0</span>
                        </div>
                        <div class="flex justify-between text-sm text-[#8B5E34]">
                            <span>Tax (13%)</span>
                            <span id="cart-tax">Rs. 0</span>
                        </div>
                        <div class="flex justify-between font-bold text-[#562F00] text-lg pt-3 border-t border-[#FFCE99]/30">
                            <span>Total</span>
                            <span id="cart-total">Rs. 0</span>
                        </div>
                    </div>
                    <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/checkout') }}" class="block w-full text-center px-6 py-3.5 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg mt-6">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const CART_KEY = 'hamromenu_cart';
    const RESTAURANT_SLUG = '{{ $restaurant->slug ?? $restaurant->id }}';
    const CART_DATA = @json($cartItems ?? []);

    function getCart() {
        const cart = localStorage.getItem(CART_KEY + '_' + RESTAURANT_SLUG);
        return cart ? JSON.parse(cart) : [];
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY + '_' + RESTAURANT_SLUG, JSON.stringify(cart));
        renderCart();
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

    function renderCart() {
        const cart = getCart();
        const emptyState = document.getElementById('cart-empty-state');
        const content = document.getElementById('cart-content');
        const container = document.getElementById('cart-items-container');

        if (cart.length === 0) {
            emptyState.classList.remove('hidden');
            content.classList.add('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        content.classList.remove('hidden');

        let html = '';
        let subtotal = 0;

        cart.forEach(item => {
            const data = CART_DATA.find(d => d.id === item.id) || {};
            const price = data.discount_price || data.price || 0;
            const name = data.name || 'Item #' + item.id;
            const itemTotal = price * item.quantity;
            subtotal += itemTotal;

            html += `
                <div class="p-4 flex gap-4">
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-[#FFCE99]/30 to-[#607456]/10 flex items-center justify-center flex-shrink-0 overflow-hidden">
                        ${data.image ? '<img src="/storage/' + data.image + '" class="w-full h-full object-cover">' : '<span class="text-2xl">🍽️</span>'}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <h4 class="font-semibold text-[#562F00] text-sm">${name}</h4>
                            <button onclick="removeFromCart(${item.id})" class="text-[#8B5E34]/40 hover:text-red-500 transition-colors flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                        <p class="text-[#FF9644] font-bold text-sm">Rs. ${price}</p>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center gap-2">
                                <button onclick="updateQuantity(${item.id}, -1)" class="w-7 h-7 rounded-full bg-[#FFCE99]/40 text-[#562F00] font-bold text-sm flex items-center justify-center hover:bg-[#FFCE99] transition-colors">-</button>
                                <span class="text-sm font-semibold text-[#562F00] w-5 text-center">${item.quantity}</span>
                                <button onclick="updateQuantity(${item.id}, 1)" class="w-7 h-7 rounded-full bg-[#FF9644] text-white font-bold text-sm flex items-center justify-center hover:bg-[#E8833A] transition-colors">+</button>
                            </div>
                            <span class="text-sm font-bold text-[#562F00]">Rs. ${itemTotal}</span>
                        </div>
                        <input type="text" placeholder="Special instructions..." value="${item.instructions || ''}" onchange="updateInstructions(${item.id}, this.value)" class="w-full mt-2 px-3 py-1.5 text-xs border border-[#FFCE99]/40 rounded-lg bg-[#FFFDF1] text-[#562F00] placeholder:text-[#8B5E34]/40 focus:outline-none focus:ring-1 focus:ring-[#FF9644]/50">
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;

        const tax = Math.round(subtotal * 0.13);
        const total = subtotal + tax;
        document.getElementById('cart-subtotal').textContent = 'Rs. ' + subtotal;
        document.getElementById('cart-tax').textContent = 'Rs. ' + tax;
        document.getElementById('cart-total').textContent = 'Rs. ' + total;
    }

    document.addEventListener('DOMContentLoaded', renderCart);
</script>
@endpush
