@extends('layouts.app')

@section('title', 'HamroMenu - Your Restaurant. Your Menu. Your Digital Experience.')
@section('description', 'Everything your restaurant needs to manage menus, QR ordering, tables, staff and customer experiences - all in one place.')

@section('content')

{{-- Hero Section --}}
<section class="relative pt-28 pb-20 lg:pt-36 lg:pb-28 overflow-hidden">
    <div class="absolute top-20 right-10 w-72 h-72 bg-accent/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 left-10 w-96 h-96 bg-olive/5 rounded-full blur-3xl"></div>
    <div class="absolute top-40 left-1/4 w-16 h-16 bg-accent/10 rounded-full animate-float"></div>
    <div class="absolute top-60 right-1/3 w-12 h-12 bg-olive/10 rounded-full animate-float-delay"></div>
    <div class="absolute bottom-20 right-1/4 w-20 h-20 bg-accent-light/20 rounded-full animate-float"></div>

    <div class="section-container relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-accent/10 border border-accent/20 rounded-full mb-8">
                <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-accent">Trusted by 500+ restaurants across Nepal</span>
            </div>

            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-brown leading-tight mb-6">
                Your Restaurant. Your Menu.
                <span class="text-gradient">Your Digital Experience.</span>
            </h1>

            <p class="text-lg md:text-xl text-brown-light max-w-2xl mx-auto mb-10 leading-relaxed">
                Everything your restaurant needs to manage menus, QR ordering, tables, staff and customer experiences &mdash; all in one place.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary text-lg px-8 py-4 w-full sm:w-auto">
                        Start Your Restaurant
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @endif
                <a href="{{ url('/#restaurants') }}" class="btn-outline text-lg px-8 py-4 w-full sm:w-auto">
                    Explore Restaurants
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-6 mt-12 text-sm text-brown-light/70">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span>4.9/5 Rating</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>Free Setup</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>No Credit Card Required</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="py-16 bg-brown/5 border-y border-accent-light/30">
    <div class="section-container">
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-serif font-bold text-brown">Trusted by restaurants across Nepal</h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-serif font-bold text-accent">500+</p>
                <p class="text-sm text-brown-light mt-2">Restaurants</p>
            </div>
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-serif font-bold text-accent">10,000+</p>
                <p class="text-sm text-brown-light mt-2">Menu Items</p>
            </div>
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-serif font-bold text-accent">50,000+</p>
                <p class="text-sm text-brown-light mt-2">Orders Processed</p>
            </div>
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-serif font-bold text-accent">100,000+</p>
                <p class="text-sm text-brown-light mt-2">Happy Customers</p>
            </div>
        </div>
    </div>
</section>

{{-- Features Grid --}}
<section id="features" class="py-20 lg:py-28">
    <div class="section-container">
        <div class="text-center mb-16">
            <span class="text-sm font-semibold text-accent uppercase tracking-wider">Features</span>
            <h2 class="section-heading mt-3">Everything your restaurant needs</h2>
            <p class="section-subheading mt-4">Powerful tools to manage every aspect of your restaurant, from digital menus to analytics.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="card p-8">
                <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-brown mb-3">Digital Menu</h3>
                <p class="text-brown-light leading-relaxed">Beautiful menus your customers love. Create stunning digital menus with photos, descriptions, and prices that update instantly.</p>
            </div>

            <div class="card p-8">
                <div class="w-14 h-14 bg-olive/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-brown mb-3">QR Ordering</h3>
                <p class="text-brown-light leading-relaxed">Scan, order, pay &mdash; seamless experience. Customers scan a QR code at their table and order directly from their phone.</p>
            </div>

            <div class="card p-8">
                <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-brown mb-3">Table Management</h3>
                <p class="text-brown-light leading-relaxed">Smart table tracking and QR codes. Manage reservations, track table status, and generate unique QR codes for each table.</p>
            </div>

            <div class="card p-8">
                <div class="w-14 h-14 bg-olive/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-brown mb-3">Staff Dashboard</h3>
                <p class="text-brown-light leading-relaxed">Keep your team organized. Assign roles, track performance, and manage your staff with an intuitive dashboard.</p>
            </div>

            <div class="card p-8">
                <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-brown mb-3">Analytics & Insights</h3>
                <p class="text-brown-light leading-relaxed">Data-driven restaurant decisions. Track popular items, peak hours, revenue trends, and customer preferences.</p>
            </div>

            <div class="card p-8">
                <div class="w-14 h-14 bg-olive/10 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-brown mb-3">Restaurant Profile</h3>
                <p class="text-brown-light leading-relaxed">Your brand, your story, your way. Create a stunning profile with your restaurant's photos, info, and hours.</p>
            </div>
        </div>
    </div>
</section>

{{-- How It Works --}}
<section id="how-it-works" class="py-20 lg:py-28 bg-brown/5">
    <div class="section-container">
        <div class="text-center mb-16">
            <span class="text-sm font-semibold text-accent uppercase tracking-wider">How It Works</span>
            <h2 class="section-heading mt-3">Simple steps to get started</h2>
            <p class="section-subheading mt-4">Whether you are a restaurant owner or a customer, getting started is easy.</p>
        </div>

        <div class="mb-16">
            <h3 class="text-2xl font-serif font-bold text-brown text-center mb-10">For Restaurants</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">1</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Register</h4>
                    <p class="text-sm text-brown-light">Create your free account in minutes</p>
                </div>
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">2</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Set Up</h4>
                    <p class="text-sm text-brown-light">Add your restaurant details and branding</p>
                </div>
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">3</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Add Menu</h4>
                    <p class="text-sm text-brown-light">Upload your menu with photos and prices</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">4</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Start Receiving Orders</h4>
                    <p class="text-sm text-brown-light">Go live and start serving customers</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-2xl font-serif font-bold text-brown text-center mb-10">For Customers</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-olive rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">1</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Scan QR</h4>
                    <p class="text-sm text-brown-light">Scan the QR code at your table</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-olive rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">2</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Browse Menu</h4>
                    <p class="text-sm text-brown-light">Explore the full menu with photos</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-olive rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">3</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Order & Pay</h4>
                    <p class="text-sm text-brown-light">Place your order and pay securely</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-olive rounded-2xl flex items-center justify-center text-white text-2xl font-serif font-bold mx-auto mb-4">4</div>
                    <h4 class="text-lg font-semibold text-brown mb-2">Track & Review</h4>
                    <p class="text-sm text-brown-light">Track your order and leave a review</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Pricing Preview --}}
<section id="pricing" class="py-20 lg:py-28">
    <div class="section-container">
        <div class="text-center mb-16">
            <span class="text-sm font-semibold text-accent uppercase tracking-wider">Pricing</span>
            <h2 class="section-heading mt-3">Plans for every restaurant</h2>
            <p class="section-subheading mt-4">Start free and scale as you grow. No hidden fees, no contracts.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="card p-8">
                <h3 class="text-lg font-serif font-bold text-brown mb-2">Free</h3>
                <p class="text-sm text-brown-light mb-6">Perfect for getting started</p>
                <div class="mb-6">
                    <span class="text-4xl font-serif font-bold text-brown">Rs 0</span>
                    <span class="text-brown-light">/month</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        1 Restaurant
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Up to 20 Menu Items
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Basic QR Menu
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Mobile Responsive
                    </li>
                </ul>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-outline w-full text-center text-sm">Get Started Free</a>
                @endif
            </div>

            <div class="card p-8">
                <h3 class="text-lg font-serif font-bold text-brown mb-2">Starter</h3>
                <p class="text-sm text-brown-light mb-6">For growing restaurants</p>
                <div class="mb-6">
                    <span class="text-4xl font-serif font-bold text-brown">Rs 999</span>
                    <span class="text-brown-light">/month</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        1 Restaurant
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Unlimited Menu Items
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        QR Ordering
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Table Management
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Basic Analytics
                    </li>
                </ul>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-outline w-full text-center text-sm">Start 14-Day Trial</a>
                @endif
            </div>

            <div class="card p-8 relative border-accent">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-accent text-white text-xs font-bold px-4 py-1 rounded-full">Most Popular</div>
                <h3 class="text-lg font-serif font-bold text-brown mb-2">Professional</h3>
                <p class="text-sm text-brown-light mb-6">For established restaurants</p>
                <div class="mb-6">
                    <span class="text-4xl font-serif font-bold text-brown">Rs 2,999</span>
                    <span class="text-brown-light">/month</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Up to 3 Restaurants
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Everything in Starter
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Staff Management
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Advanced Analytics
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Priority Support
                    </li>
                </ul>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary w-full text-center text-sm">Start 14-Day Trial</a>
                @endif
            </div>

            <div class="card p-8">
                <h3 class="text-lg font-serif font-bold text-brown mb-2">Enterprise</h3>
                <p class="text-sm text-brown-light mb-6">For restaurant chains</p>
                <div class="mb-6">
                    <span class="text-4xl font-serif font-bold text-brown">Custom</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Unlimited Restaurants
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Everything in Professional
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Custom Integrations
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Dedicated Account Manager
                    </li>
                    <li class="flex items-start gap-2 text-sm text-brown-light">
                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        SLA Guarantee
                    </li>
                </ul>
                <a href="#" class="btn-outline w-full text-center text-sm">Contact Sales</a>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ url('/#pricing') }}" class="text-accent font-semibold hover:underline inline-flex items-center gap-2">
                View All Plans
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Restaurant Showcase --}}
<section id="restaurants" class="py-20 lg:py-28 bg-brown/5">
    <div class="section-container">
        <div class="text-center mb-16">
            <span class="text-sm font-semibold text-accent uppercase tracking-wider">Discover</span>
            <h2 class="section-heading mt-3" id="discover">Featured Restaurants</h2>
            <p class="section-subheading mt-4">Explore restaurants using HamroMenu across Nepal</p>
        </div>

        @if(isset($restaurants) && count($restaurants) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($restaurants as $restaurant)
                    <div class="card overflow-hidden group">
                        <div class="relative h-48 bg-gradient-to-br from-accent-light/30 to-olive/10 overflow-hidden">
                            @if($restaurant->cover_image ?? false)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-accent/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                            @endif

                            @if($restaurant->rating ?? false)
                                <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm">
                                    <svg class="w-3.5 h-3.5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span class="text-xs font-semibold text-brown">{{ $restaurant->rating }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center flex-shrink-0 overflow-hidden -mt-10 relative border-2 border-white shadow-sm">
                                    @if($restaurant->logo ?? false)
                                        <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-lg font-serif font-bold text-accent">{{ substr($restaurant->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-lg font-serif font-bold text-brown group-hover:text-accent transition-colors">{{ $restaurant->name }}</h3>
                                    <p class="text-sm text-brown-light">{{ $restaurant->cuisine ?? 'Multi-Cuisine' }}</p>
                                </div>
                            </div>

                            @if($restaurant->location ?? false)
                                <div class="flex items-center gap-1.5 text-sm text-brown-light/70 mb-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $restaurant->location }}
                                </div>
                            @endif

                            <a href="{{ url('/restaurant/' . ($restaurant->slug ?? $restaurant->id)) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-accent hover:text-accent-hover transition-colors">
                                View Menu
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([1, 2, 3] as $i)
                    <div class="card overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-accent-light/20 to-olive/10 flex items-center justify-center">
                            <svg class="w-16 h-16 text-accent/15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="p-6">
                            <div class="h-5 bg-brown/10 rounded w-2/3 mb-2"></div>
                            <div class="h-4 bg-brown/5 rounded w-1/2 mb-4"></div>
                            <div class="h-4 bg-accent/20 rounded w-1/4"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Testimonials --}}
<section class="py-20 lg:py-28">
    <div class="section-container">
        <div class="text-center mb-16">
            <span class="text-sm font-semibold text-accent uppercase tracking-wider">Testimonials</span>
            <h2 class="section-heading mt-3">Loved by restaurant owners</h2>
            <p class="section-subheading mt-4">See what our restaurant partners have to say about HamroMenu</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="card p-8">
                <div class="flex items-center gap-1 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-brown-light leading-relaxed mb-6">"HamroMenu has completely transformed how we manage our restaurant. The QR ordering system has reduced wait times and our customers love the digital menu experience."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center text-accent font-bold text-sm">R</div>
                    <div>
                        <p class="text-sm font-semibold text-brown">Rajesh Sharma</p>
                        <p class="text-xs text-brown-light/70">Owner, Kathmandu Kitchen</p>
                    </div>
                </div>
            </div>

            <div class="card p-8">
                <div class="flex items-center gap-1 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-brown-light leading-relaxed mb-6">"The analytics dashboard gives us incredible insights. We can see which dishes are popular, track peak hours, and make data-driven decisions that have increased our revenue by 30%."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-olive/10 flex items-center justify-center text-olive font-bold text-sm">S</div>
                    <div>
                        <p class="text-sm font-semibold text-brown">Sunita Patel</p>
                        <p class="text-xs text-brown-light/70">Manager, Pokhara Bites</p>
                    </div>
                </div>
            </div>

            <div class="card p-8">
                <div class="flex items-center gap-1 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-brown-light leading-relaxed mb-6">"Setting up was incredibly easy. Within an hour, we had our full digital menu live with QR codes at every table. The support team is amazing and always there when we need them."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center text-accent font-bold text-sm">A</div>
                    <div>
                        <p class="text-sm font-semibold text-brown">Amit Gurung</p>
                        <p class="text-xs text-brown-light/70">Founder, Himalayan Flavors</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-20 lg:py-28 bg-brown relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-accent/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-olive/10 rounded-full blur-3xl"></div>

    <div class="section-container relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-white mb-6">
                Ready to transform your restaurant?
            </h2>
            <p class="text-lg text-cream-sidebar/70 mb-10 leading-relaxed">
                Join 500+ restaurants already using HamroMenu to delight their customers and grow their business.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 bg-accent text-white font-semibold rounded-lg transition-all duration-300 hover:bg-accent-hover hover:shadow-lg hover:-translate-y-0.5 text-lg">
                        Get Started Free
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @endif
                <a href="{{ url('/#restaurants') }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-cream-sidebar/30 text-cream-sidebar font-semibold rounded-lg transition-all duration-300 hover:border-white hover:text-white text-lg">
                    Explore Restaurants
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
