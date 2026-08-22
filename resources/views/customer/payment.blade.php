@extends('layouts.app')

@section('title', 'Payment - HamroMenu')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="max-w-lg mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00] mb-2">Complete Payment</h1>
                <p class="text-[#8B5E34]">Order #{{ $order->order_number ?? 'N/A' }}</p>
            </div>

            <div id="payment-esewa" class="bg-white rounded-2xl shadow-xl border border-[#FFCE99]/40 overflow-hidden {{ ($order->payment_method ?? '') !== 'esewa' ? 'hidden' : '' }}">
                <div class="bg-[#60BE6A] px-6 py-5 text-center">
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <span class="text-white font-bold text-2xl">e</span>
                        <span class="text-white font-bold text-2xl">Sewa</span>
                    </div>
                    <p class="text-white/80 text-sm">Digital Payment</p>
                </div>
                <div class="p-6">
                    <div class="text-center mb-6">
                        <p class="text-sm text-[#8B5E34] mb-1">Amount to Pay</p>
                        <p class="text-3xl font-serif font-bold text-[#562F00]">Rs. {{ number_format($order->total_amount ?? 0) }}</p>
                    </div>
                    <form method="POST" action="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/pay') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="payment_method" value="esewa">
                        <div>
                            <label class="block text-sm font-medium text-[#562F00] mb-1.5">eSewa ID</label>
                            <input type="text" name="esewa_id" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#60BE6A]/50 focus:border-[#60BE6A]" placeholder="Your eSewa ID">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#562F00] mb-1.5">PIN</label>
                            <input type="password" name="esewa_pin" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#60BE6A]/50 focus:border-[#60BE6A]" placeholder="Enter your PIN">
                        </div>
                        <button type="submit" class="w-full px-6 py-3.5 bg-[#60BE6A] text-white font-bold rounded-lg transition-all duration-300 hover:bg-[#4FA655] hover:shadow-lg">
                            Pay Rs. {{ number_format($order->total_amount ?? 0) }}
                        </button>
                    </form>
                    <a href="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/track') }}" class="block text-center mt-4 text-sm text-[#8B5E34] hover:text-[#FF9644] font-medium transition-colors">Cancel</a>
                </div>
            </div>

            <div id="payment-khalti" class="bg-white rounded-2xl shadow-xl border border-[#FFCE99]/40 overflow-hidden {{ ($order->payment_method ?? '') !== 'khalti' ? 'hidden' : '' }}">
                <div class="bg-[#5C2D91] px-6 py-5 text-center">
                    <span class="text-white font-bold text-2xl">Khalti</span>
                    <p class="text-white/80 text-sm mt-1">Digital Payment</p>
                </div>
                <div class="p-6">
                    <div class="text-center mb-6">
                        <p class="text-sm text-[#8B5E34] mb-1">Amount to Pay</p>
                        <p class="text-3xl font-serif font-bold text-[#562F00]">Rs. {{ number_format($order->total_amount ?? 0) }}</p>
                    </div>
                    <form method="POST" action="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/pay') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="payment_method" value="khalti">
                        <div>
                            <label class="block text-sm font-medium text-[#562F00] mb-1.5">Phone Number</label>
                            <input type="tel" name="khalti_phone" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#5C2D91]/50 focus:border-[#5C2D91]" placeholder="98XXXXXXXX">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#562F00] mb-1.5">OTP</label>
                            <input type="text" name="khalti_otp" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#5C2D91]/50 focus:border-[#5C2D91]" placeholder="Enter OTP sent to your phone">
                        </div>
                        <button type="submit" class="w-full px-6 py-3.5 bg-[#5C2D91] text-white font-bold rounded-lg transition-all duration-300 hover:bg-[#4A2475] hover:shadow-lg">
                            Confirm Payment
                        </button>
                    </form>
                    <a href="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/track') }}" class="block text-center mt-4 text-sm text-[#8B5E34] hover:text-[#FF9644] font-medium transition-colors">Cancel</a>
                </div>
            </div>

            <div id="payment-card" class="bg-white rounded-2xl shadow-xl border border-[#FFCE99]/40 overflow-hidden {{ ($order->payment_method ?? '') !== 'card' ? 'hidden' : '' }}">
                <div class="bg-[#FF9644] px-6 py-5 text-center">
                    <svg class="w-10 h-10 text-white mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span class="text-white font-bold text-lg">Card Payment</span>
                </div>
                <div class="p-6">
                    <div class="text-center mb-6">
                        <p class="text-sm text-[#8B5E34] mb-1">Amount to Pay</p>
                        <p class="text-3xl font-serif font-bold text-[#562F00]">Rs. {{ number_format($order->total_amount ?? 0) }}</p>
                    </div>
                    <form method="POST" action="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/pay') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="payment_method" value="card">
                        <div>
                            <label class="block text-sm font-medium text-[#562F00] mb-1.5">Card Number</label>
                            <input type="text" name="card_number" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-[#562F00] mb-1.5">Expiry Date</label>
                                <input type="text" name="card_expiry" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="MM/YY" maxlength="5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#562F00] mb-1.5">CVV</label>
                                <input type="password" name="card_cvv" required class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]" placeholder="XXX" maxlength="4">
                            </div>
                        </div>
                        <button type="submit" class="w-full px-6 py-3.5 bg-[#FF9644] text-white font-bold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                            Pay Rs. {{ number_format($order->total_amount ?? 0) }}
                        </button>
                    </form>
                    <a href="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/track') }}" class="block text-center mt-4 text-sm text-[#8B5E34] hover:text-[#FF9644] font-medium transition-colors">Cancel</a>
                </div>
            </div>

            <div id="payment-cash" class="bg-white rounded-2xl shadow-xl border border-[#FFCE99]/40 overflow-hidden {{ ($order->payment_method ?? '') !== 'cash' ? 'hidden' : '' }}">
                <div class="bg-[#607456] px-6 py-5 text-center">
                    <svg class="w-10 h-10 text-white mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="text-white font-bold text-lg">Cash Payment</span>
                </div>
                <div class="p-6 text-center">
                    <div class="mb-6">
                        <p class="text-sm text-[#8B5E34] mb-1">Amount to Pay</p>
                        <p class="text-3xl font-serif font-bold text-[#562F00]">Rs. {{ number_format($order->total_amount ?? 0) }}</p>
                    </div>
                    <div class="bg-[#607456]/10 rounded-xl p-4 mb-6">
                        <p class="text-sm text-[#607456] font-medium">Pay cash when you receive your order</p>
                    </div>
                    <form method="POST" action="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/pay') }}">
                        @csrf
                        <button type="submit" class="w-full px-6 py-3.5 bg-[#607456] text-white font-bold rounded-lg transition-all duration-300 hover:bg-[#4A5A42] hover:shadow-lg">
                            I've Paid
                        </button>
                    </form>
                    <a href="{{ url('/' . ($order->restaurant->slug ?? '') . '/order/' . ($order->id ?? '') . '/track') }}" class="block text-center mt-4 text-sm text-[#8B5E34] hover:text-[#FF9644] font-medium transition-colors">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
