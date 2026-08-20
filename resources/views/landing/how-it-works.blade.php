@extends('layouts.app')

@section('title', 'How It Works - HamroMenu')
@section('description', 'Learn how HamroMenu works for restaurant owners and customers. Simple steps to get started.')

@section('content')

<section class="pt-28 pb-6 lg:pt-36">
    <div class="section-container">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-serif font-bold text-brown leading-tight mb-4">
                How <span class="text-gradient">HamroMenu</span> Works
            </h1>
            <p class="text-lg md:text-xl text-brown-light max-w-2xl mx-auto mb-10 leading-relaxed">
                Getting started is simple. Here's how HamroMenu works for restaurants and customers.
            </p>
        </div>
    </div>
</section>

<section class="pb-20 lg:pb-28">
    <div class="section-container">

        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-accent/10 border border-accent/20 rounded-full mb-6">
                <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-accent">For Restaurant Owners</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-brown">Start your digital restaurant in minutes</h2>
        </div>

        <div class="relative max-w-5xl mx-auto">
            <div class="hidden lg:block absolute top-1/2 left-0 right-0 h-0.5 bg-accent-light/40 -translate-y-1/2"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">
                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-white font-serif font-bold text-2xl mb-5 shadow-lg shadow-accent/20 relative z-10">
                            1
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Register</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Create your HamroMenu account in minutes. Just your name, email, and restaurant details.</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-white font-serif font-bold text-2xl mb-5 shadow-lg shadow-accent/20 relative z-10">
                            2
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Set Up Your Restaurant</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Add your restaurant details, branding, hours, and location to make it uniquely yours.</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-white font-serif font-bold text-2xl mb-5 shadow-lg shadow-accent/20 relative z-10">
                            3
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Add Menu & Tables</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Create your digital menu with photos and set up tables with unique QR codes.</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-olive rounded-full flex items-center justify-center text-white font-serif font-bold text-2xl mb-5 shadow-lg shadow-olive/20 relative z-10">
                            4
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Start Receiving Orders</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Customers scan, order, and pay — you manage everything from your dashboard.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-32 text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-olive/10 border border-olive/20 rounded-full mb-6">
                <span class="w-2 h-2 bg-olive rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-olive">For Your Customers</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-brown">A seamless dining experience</h2>
        </div>

        <div class="relative max-w-5xl mx-auto">
            <div class="hidden lg:block absolute top-1/2 left-0 right-0 h-0.5 bg-olive/20 -translate-y-1/2"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">
                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-olive rounded-full flex items-center justify-center text-white mb-5 shadow-lg shadow-olive/20 relative z-10">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Scan QR Code</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Scan the table QR code or find your restaurant on HamroMenu.</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-olive rounded-full flex items-center justify-center text-white mb-5 shadow-lg shadow-olive/20 relative z-10">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Browse Menu</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Explore the full digital menu with photos, descriptions, and prices.</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-olive rounded-full flex items-center justify-center text-white mb-5 shadow-lg shadow-olive/20 relative z-10">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Order & Pay</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Add items to cart, customize your order, and pay instantly.</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-white mb-5 shadow-lg shadow-accent/20 relative z-10">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-serif font-bold text-brown mb-3">Track & Review</h3>
                        <p class="text-sm text-brown-light leading-relaxed">Track your order in real-time and leave a review after your meal.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-32">
            <div class="bg-gradient-to-br from-brown to-brown-dark rounded-2xl p-10 lg:p-16 text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-4">Ready to get started?</h2>
                <p class="text-cream-sidebar/80 mb-8 max-w-xl mx-auto text-lg">
                    Join hundreds of restaurants already using HamroMenu to delight their customers.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-accent text-white font-semibold rounded-lg hover:bg-accent-hover transition-all duration-200 shadow-lg hover:shadow-xl text-lg w-full sm:w-auto justify-center">
                            Start Your Restaurant
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @endif
                    <a href="{{ route('landing.restaurants') }}" class="inline-flex items-center px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-all duration-200 text-lg w-full sm:w-auto justify-center">
                        Browse Restaurants
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
