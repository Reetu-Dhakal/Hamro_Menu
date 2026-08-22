<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'HamroMenu') }}</title>
    <meta name="description" content="@yield('description', 'HamroMenu restaurant management dashboard')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        .sidebar-link {
            @apply flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 overflow-hidden;
        }
        .sidebar-link-default {
            @apply text-cream-sidebar/70 hover:bg-olive-dark/50 hover:text-white;
        }
        .sidebar-link-active {
            @apply bg-accent text-white shadow-md;
        }
    </style>
</head>
<body class="bg-cream/50 text-brown font-sans antialiased" x-data="dashboardLayout()">

    <div class="flex min-h-screen">

        {{-- Sidebar Overlay (Mobile) --}}
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

        {{-- Sidebar --}}
        <aside
            id="sidebar"
            @mouseenter="if(!mobileOpen) expanded = true"
            @mouseleave="if(!mobileOpen) expanded = false"
            :class="expanded ? 'w-64' : 'w-[72px]'"
            class="fixed top-0 left-0 h-full bg-olive z-50 transition-all duration-300 ease-in-out flex flex-col
                   -translate-x-full lg:translate-x-0"
        >

            {{-- Sidebar Header / Logo --}}
            <div class="flex items-center px-4 py-5 border-b border-olive-dark/50 min-h-[68px]">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center text-white flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span
                        :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'"
                        class="text-lg font-serif font-bold text-white whitespace-nowrap overflow-hidden transition-all duration-300"
                    >
                        Hamro<span class="text-accent-light">Menu</span>
                    </span>
                </a>
            </div>

            {{-- Sidebar Navigation --}}
            <nav class="flex-1 overflow-y-auto overflow-x-hidden py-4 px-2.5 space-y-1">
                @yield('sidebar-links')
            </nav>

            {{-- Sidebar Toggle --}}
            <div class="px-2.5 py-1 border-t border-olive-dark/50">
                <button
                    @click="expanded = !expanded"
                    class="sidebar-link sidebar-link-default w-full justify-center lg:justify-start"
                    :title="expanded ? 'Collapse' : 'Expand'"
                >
                    <svg
                        :class="expanded ? 'rotate-180' : ''"
                        class="w-5 h-5 flex-shrink-0 transition-transform duration-300"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                    <span
                        :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'"
                        class="whitespace-nowrap overflow-hidden transition-all duration-300"
                    >
                        Collapse
                    </span>
                </button>
            </div>

            {{-- Sidebar Footer - User Info --}}
            <div class="border-t border-olive-dark/50 p-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-cream-sidebar/20 flex items-center justify-center text-cream-sidebar font-semibold text-sm flex-shrink-0">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div
                        :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'"
                        class="min-w-0 whitespace-nowrap overflow-hidden transition-all duration-300"
                    >
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-xs text-cream-sidebar/50 truncate">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                    <div
                        :class="expanded ? 'opacity-100 w-auto ml-auto' : 'opacity-0 w-0'"
                        class="flex-shrink-0 overflow-hidden transition-all duration-300"
                    >
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-cream-sidebar/50 hover:text-accent transition-colors" title="Logout">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div
            :class="expanded ? 'lg:ml-64' : 'lg:ml-[72px]'"
            class="flex-1 transition-all duration-300 ease-in-out"
        >

            {{-- Top Navigation Bar --}}
            <header class="sticky top-0 z-30 bg-cream/90 backdrop-blur-md border-b border-accent-light/30">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                    {{-- Left: Mobile menu button + Page Title --}}
                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()" class="lg:hidden text-brown hover:text-accent transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h1 class="text-lg font-serif font-bold text-brown hidden sm:block">@yield('page-title', 'Dashboard')</h1>
                    </div>

                    {{-- Right: Actions --}}
                    <div class="flex items-center gap-3">
                        {{-- Notifications --}}
                        <button class="relative w-10 h-10 flex items-center justify-center rounded-lg hover:bg-accent-light/20 transition-colors text-brown-light hover:text-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span class="absolute top-2 right-2 w-2 h-2 bg-accent rounded-full"></span>
                        </button>

                        {{-- View Site Link --}}
                        <a href="{{ url('/') }}" target="_blank" class="hidden sm:flex items-center gap-2 px-4 py-2 text-sm font-medium text-brown-light hover:text-accent border border-accent-light/40 rounded-lg hover:border-accent transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            View Site
                        </a>

                        {{-- User Dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-accent-light/20 transition-colors">
                                <div class="w-8 h-8 rounded-full bg-accent/10 flex items-center justify-center text-accent font-semibold text-sm">
                                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                                </div>
                                <span class="hidden sm:block text-sm font-medium text-brown">{{ Auth::user()->name ?? 'User' }}</span>
                                <svg class="w-4 h-4 text-brown-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div
                                x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                @click.away="open = false"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-accent-light/30 py-2 hidden"
                                style="display: none;"
                            >
                                <div class="px-4 py-2 border-b border-accent-light/20">
                                    <p class="text-sm font-medium text-brown">{{ Auth::user()->name ?? 'User' }}</p>
                                    <p class="text-xs text-brown-light/70">{{ Auth::user()->email ?? '' }}</p>
                                </div>
                                <hr class="my-1 border-accent-light/20">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-6 bg-olive/10 border border-olive/20 text-olive-dark px-5 py-4 rounded-xl flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="ml-auto"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="ml-auto"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function dashboardLayout() {
            return {
                expanded: false,
                mobileOpen: false,
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const layout = Alpine.$data(sidebar);

            layout.mobileOpen = !layout.mobileOpen;

            if (layout.mobileOpen) {
                layout.expanded = true;
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                layout.expanded = false;
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
    </script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
