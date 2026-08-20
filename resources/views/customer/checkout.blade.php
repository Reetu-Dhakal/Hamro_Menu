@extends('layouts.app')

@section('title', 'Checkout - HamroMenu')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-3 mb-8">
                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/cart') }}" class="text-[#8B5E34] hover:text-[#FF9644] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00]">Checkout</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
                <div class="lg:col-span-3">
                    <form method="POST" action="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/checkout') }}" class="space-y-6">
                        @csrf

                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <h3 class="font-serif font-bold text-[#562F00] text-lg mb-4">Customer Information</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-[#562F00] mb-1.5">Full Name *</label>
                                    <input type="text" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="Your name">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#562F00] mb-1.5">Phone Number *</label>
                                    <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="98XXXXXXXX">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#562F00] mb-1.5">Email <span class="text-[#8B5E34]/50 font-normal">(optional)</span></label>
                                    <input type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="you@example.com">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#562F00] mb-1.5">Table Number <span class="text-[#8B5E34]/50 font-normal">(if from QR)</span></label>
                                    <input type="text" name="table_number" value="{{ old('table_number', session('table', '')) }}" class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="Table number">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <h3 class="font-serif font-bold text-[#562F00] text-lg mb-4">Special Notes</h3>
                            <textarea name="special_notes" rows="3" class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644] resize-none" placeholder="Any allergies, dietary requirements, or special requests...">{{ old('special_notes') }}</textarea>
                        </div>

                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <h3 class="font-serif font-bold text-[#562F00] text-lg mb-4">Payment Method</h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#FFCE99]/40 cursor-pointer transition-all duration-200 hover:border-[#FF9644] has-[:checked]:border-[#FF9644] has-[:checked]:bg-[#FF9644]/5">
                                    <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }} class="w-4 h-4 text-[#FF9644] focus:ring-[#FF9644]/50" required>
                                    <div class="flex items-center gap-3 flex-1">
                                        <div class="w-10 h-10 bg-[#607456]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
                                        <div><p class="font-semibold text-sm text-[#562F00]">Cash</p><p class="text-xs text-[#8B5E34]/60">Pay when you receive your order</p></div>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#FFCE99]/40 cursor-pointer transition-all duration-200 hover:border-[#FF9644] has-[:checked]:border-[#FF9644] has-[:checked]:bg-[#FF9644]/5">
                                    <input type="radio" name="payment_method" value="esewa" {{ old('payment_method') === 'esewa' ? 'checked' : '' }} class="w-4 h-4 text-[#FF9644] focus:ring-[#FF9644]/50">
                                    <div class="flex items-center gap-3 flex-1">
                                        <div class="w-10 h-10 bg-[#60BE6A]/10 rounded-lg flex items-center justify-center"><span class="font-bold text-[#60BE6A] text-xs">eSewa</span></div>
                                        <div><p class="font-semibold text-sm text-[#562F00]">eSewa</p><p class="text-xs text-[#8B5E34]/60">Pay with eSewa digital wallet</p></div>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#FFCE99]/40 cursor-pointer transition-all duration-200 hover:border-[#FF9644] has-[:checked]:border-[#FF9644] has-[:checked]:bg-[#FF9644]/5">
                                    <input type="radio" name="payment_method" value="khalti" {{ old('payment_method') === 'khalti' ? 'checked' : '' }} class="w-4 h-4 text-[#FF9644] focus:ring-[#FF9644]/50">
                                    <div class="flex items-center gap-3 flex-1">
                                        <div class="w-10 h-10 bg-[#5C2D91]/10 rounded-lg flex items-center justify-center"><span class="font-bold text-[#5C2D91] text-xs">Khalti</span></div>
                                        <div><p class="font-semibold text-sm text-[#562F00]">Khalti</p><p class="text-xs text-[#8B5E34]/60">Pay with Khalti digital wallet</p></div>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#FFCE99]/40 cursor-pointer transition-all duration-200 hover:border-[#FF9644] has-[:checked]:border-[#FF9644] has-[:checked]:bg-[#FF9644]/5">
                                    <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }} class="w-4 h-4 text-[#FF9644] focus:ring-[#FF9644]/50">
                                    <div class="flex items-center gap-3 flex-1">
                                        <div class="w-10 h-10 bg-[#FF9644]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#FF9644]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg></div>
                                        <div><p class="font-semibold text-sm text-[#562F00]">Credit/Debit Card</p><p class="text-xs text-[#8B5E34]/60">Visa, Mastercard, etc.</p></div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="terms" required class="w-4 h-4 mt-0.5 rounded border-[#FFCE99] text-[#FF9644] focus:ring-[#FF9644]/50">
                                <span class="text-sm text-[#8B5E34]">I agree to the restaurant's terms and conditions. I understand that my order will be processed once confirmed by the restaurant.</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full px-6 py-4 bg-[#FF9644] text-white font-bold text-lg rounded-xl transition-all duration-300 hover:bg-[#E8833A] hover:shadow-xl hover:-translate-y-0.5">
                            Place Order
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6 sticky top-28">
                        <h3 class="font-serif font-bold text-[#562F00] text-lg mb-4">Order Summary</h3>
                        <p class="text-sm text-[#8B5E34] mb-4">{{ $restaurant->name ?? 'Restaurant' }}</p>
                        <div id="checkout-items" class="space-y-3 mb-4 max-h-60 overflow-y-auto"></div>
                        <div class="border-t border-[#FFCE99]/30 pt-4 space-y-2">
                            <div class="flex justify-between text-sm text-[#8B5E34]">
                                <span>Subtotal</span>
                                <span id="checkout-subtotal">Rs. 0</span>
                            </div>
                            <div class="flex justify-between text-sm text-[#8B5E34]">
                                <span>Tax (13%)</span>
                                <span id="checkout-tax">Rs. 0</span>
                            </div>
                            <div class="flex justify-between font-bold text-[#562F00] text-lg pt-2 border-t border-[#FFCE99]/30">
                                <span>Total</span>
                                <span id="checkout-total">Rs. 0</span>
                            </div>
                        </div>
                    </div>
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

    function renderCheckout() {
        const cart = getCart();
        const container = document.getElementById('checkout-items');
        let subtotal = 0;
        let html = '';

        cart.forEach(item => {
            const data = CART_DATA.find(d => d.id === item.id) || {};
            const price = data.discount_price || data.price || 0;
            const name = data.name || 'Item #' + item.id;
            const itemTotal = price * item.quantity;
            subtotal += itemTotal;

            html += `
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-5 h-5 rounded-full bg-[#FFCE99]/30 text-[#562F00] text-xs font-bold flex items-center justify-center flex-shrink-0">${item.quantity}</span>
                        <span class="text-[#8B5E34] truncate">${name}</span>
                    </div>
                    <span class="text-[#562F00] font-medium flex-shrink-0 ml-2">Rs. ${itemTotal}</span>
                </div>
            `;
        });

        container.innerHTML = html || '<p class="text-sm text-[#8B5E34]/60">No items in cart</p>';

        const tax = Math.round(subtotal * 0.13);
        const total = subtotal + tax;
        document.getElementById('checkout-subtotal').textContent = 'Rs. ' + subtotal;
        document.getElementById('checkout-tax').textContent = 'Rs. ' + tax;
        document.getElementById('checkout-total').textContent = 'Rs. ' + total;
    }

    document.addEventListener('DOMContentLoaded', renderCheckout);
</script>
@endpush
