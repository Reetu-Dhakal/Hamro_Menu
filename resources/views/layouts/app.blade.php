<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'HamroMenu') . ' - Restaurant Menu & Ordering Platform')</title>
    <meta name="description" content="@yield('description', 'Everything your restaurant needs to manage menus, QR ordering, tables, staff and customer experiences — all in one place.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-cream text-brown font-sans antialiased">

    {{-- Navigation --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-cream/80 backdrop-blur-md border-b border-accent-light/30 transition-all duration-300">
        <div class="section-container">
            <div class="flex items-center justify-between h-16 lg:h-20">
                {{-- Logo --}}
                <a href="{{ route('home') ?? '/' }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-accent rounded-lg flex items-center justify-center text-white transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span class="text-xl font-serif font-bold text-brown">
                        Hamro<span class="text-accent">Menu</span>
                    </span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ url('/#restaurants') }}" class="text-sm font-medium text-brown-light hover:text-accent transition-colors duration-200">Restaurants</a>
                    <a href="{{ url('/#features') }}" class="text-sm font-medium text-brown-light hover:text-accent transition-colors duration-200">Features</a>
                    <a href="{{ url('/#pricing') }}" class="text-sm font-medium text-brown-light hover:text-accent transition-colors duration-200">Pricing</a>
                    <a href="{{ url('/#how-it-works') }}" class="text-sm font-medium text-brown-light hover:text-accent transition-colors duration-200">How It Works</a>
                    <a href="{{ url('/#discover') }}" class="text-sm font-medium text-brown-light hover:text-accent transition-colors duration-200">Discover Restaurants</a>
                </div>

                {{-- Desktop Auth Buttons --}}
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-ghost text-sm">Dashboard</a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn-ghost text-sm">Login</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary text-sm">Get Started</a>
                        @endif
                    @endauth
                </div>

                {{-- Mobile Hamburger Button --}}
                <button
                    id="mobile-menu-btn"
                    type="button"
                    class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-lg hover:bg-accent-light/20 transition-colors"
                    aria-label="Toggle menu"
                >
                    <svg id="hamburger-open" class="w-6 h-6 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="hamburger-close" class="w-6 h-6 text-brown hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="lg:hidden hidden bg-cream border-t border-accent-light/30 shadow-lg">
            <div class="section-container py-4 space-y-1">
                <a href="{{ url('/#restaurants') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-brown-light hover:bg-accent-light/20 hover:text-accent transition-colors">Restaurants</a>
                <a href="{{ url('/#features') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-brown-light hover:bg-accent-light/20 hover:text-accent transition-colors">Features</a>
                <a href="{{ url('/#pricing') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-brown-light hover:bg-accent-light/20 hover:text-accent transition-colors">Pricing</a>
                <a href="{{ url('/#how-it-works') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-brown-light hover:bg-accent-light/20 hover:text-accent transition-colors">How It Works</a>
                <a href="{{ url('/#discover') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-brown-light hover:bg-accent-light/20 hover:text-accent transition-colors">Discover Restaurants</a>
                <hr class="border-accent-light/30 my-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-accent hover:bg-accent-light/20 transition-colors">Dashboard</a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-brown-light hover:bg-accent-light/20 hover:text-accent transition-colors">Login</a>
                    @endif
                    @if (Route::has('register'))
                        <div class="px-4 pt-2">
                            <a href="{{ route('register') }}" class="btn-primary text-sm w-full text-center">Get Started</a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-brown text-cream-dark">
        <div class="section-container py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12">
                {{-- Brand Column --}}
                <div class="lg:col-span-1">
                    <a href="{{ route('home') ?? '/' }}" class="flex items-center gap-2 mb-4">
                        <div class="w-9 h-9 bg-accent rounded-lg flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <span class="text-xl font-serif font-bold text-white">
                            Hamro<span class="text-accent">Menu</span>
                        </span>
                    </a>
                    <p class="text-cream-sidebar/70 text-sm leading-relaxed mb-6">
                        Everything your restaurant needs to manage menus, QR ordering, tables, staff and customer experiences — all in one place.
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-9 h-9 rounded-full bg-olive/40 flex items-center justify-center text-cream-sidebar hover:bg-accent hover:text-white transition-all duration-200" aria-label="Facebook">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-full bg-olive/40 flex items-center justify-center text-cream-sidebar hover:bg-accent hover:text-white transition-all duration-200" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-full bg-olive/40 flex items-center justify-center text-cream-sidebar hover:bg-accent hover:text-white transition-all duration-200" aria-label="Twitter">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- For Restaurants --}}
                <div>
                    <h4 class="font-serif font-bold text-white mb-4">For Restaurants</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/#features') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Digital Menu</a></li>
                        <li><a href="{{ url('/#features') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">QR Ordering</a></li>
                        <li><a href="{{ url('/#features') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Table Management</a></li>
                        <li><a href="{{ url('/#features') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Staff Dashboard</a></li>
                        <li><a href="{{ url('/#pricing') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Pricing Plans</a></li>
                    </ul>
                </div>

                {{-- For Customers --}}
                <div>
                    <h4 class="font-serif font-bold text-white mb-4">For Customers</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/#discover') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Discover Restaurants</a></li>
                        <li><a href="{{ url('/#how-it-works') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">How It Works</a></li>
                        <li><a href="{{ url('/#restaurants') }}" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Browse Menus</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Track Orders</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Write Reviews</a></li>
                    </ul>
                </div>

                {{-- Company --}}
                <div>
                    <h4 class="font-serif font-bold text-white mb-4">Company</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">About Us</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Blog</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Careers</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Contact</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-sm text-cream-sidebar/70 hover:text-accent transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <hr class="border-olive/30 mt-12 mb-8">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-sm text-cream-sidebar/50">
                    &copy; {{ date('Y') }} HamroMenu. All rights reserved. Made with
                    <span class="text-accent">&#9829;</span> in Nepal.
                </p>
                <div class="flex items-center gap-6">
                    <a href="#" class="text-xs text-cream-sidebar/50 hover:text-accent transition-colors">Privacy</a>
                    <a href="#" class="text-xs text-cream-sidebar/50 hover:text-accent transition-colors">Terms</a>
                    <a href="#" class="text-xs text-cream-sidebar/50 hover:text-accent transition-colors">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Toast Notification Container --}}
    <div id="toast-container" class="fixed top-24 right-4 z-[100] space-y-3 hidden">
        @if(session('success'))
            <div class="toast bg-olive text-white px-6 py-4 rounded-lg shadow-xl flex items-center gap-3 min-w-[300px] animate-[slideInLeft_0.3s_ease-out]" role="alert">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-white/70 hover:text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
        @endif
        @if(session('error'))
            <div class="toast bg-red-500 text-white px-6 py-4 rounded-lg shadow-xl flex items-center gap-3 min-w-[300px] animate-[slideInLeft_0.3s_ease-out]" role="alert">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-white/70 hover:text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
        @endif
    </div>

    {{-- Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu toggle
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const hamburgerOpen = document.getElementById('hamburger-open');
            const hamburgerClose = document.getElementById('hamburger-close');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    hamburgerOpen.classList.toggle('hidden');
                    hamburgerClose.classList.toggle('hidden');
                });
            }

            // Navbar scroll effect
            const navbar = document.getElementById('navbar');
            if (navbar) {
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 20) {
                        navbar.classList.add('shadow-md');
                        navbar.classList.remove('bg-cream/80');
                        navbar.classList.add('bg-cream/95');
                    } else {
                        navbar.classList.remove('shadow-md');
                        navbar.classList.remove('bg-cream/95');
                        navbar.classList.add('bg-cream/80');
                    }
                });
            }

            // Close mobile menu on link click
            const mobileLinks = mobileMenu ? mobileMenu.querySelectorAll('a') : [];
            mobileLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                    hamburgerOpen.classList.remove('hidden');
                    hamburgerClose.classList.add('hidden');
                });
            });

            // Auto-dismiss toasts
            const toasts = document.querySelectorAll('.toast');
            toasts.forEach(function(toast) {
                setTimeout(function() {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100%)';
                    toast.style.transition = 'all 0.3s ease-out';
                    setTimeout(function() { toast.remove(); }, 300);
                }, 5000);
            });

            // Show toast container if it has children
            const toastContainer = document.getElementById('toast-container');
            if (toastContainer && toastContainer.children.length > 0) {
                toastContainer.classList.remove('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
