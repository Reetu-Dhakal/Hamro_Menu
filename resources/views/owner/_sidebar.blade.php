<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <div :class="expanded ? 'opacity-100 h-auto pb-1' : 'opacity-0 h-0 pb-0'" class="overflow-hidden transition-all duration-300">
        <p class="px-1.5 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Main</p>
    </div>

    <a href="{{ route('dashboard.owner.dashboard') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.dashboard') ? 'sidebar-link-active' : '' }}" title="Dashboard">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Dashboard</span>
    </a>
    <a href="{{ route('dashboard.owner.restaurant.edit') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.restaurant.*') ? 'sidebar-link-active' : '' }}" title="Restaurant Profile">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Restaurant Profile</span>
    </a>
    <a href="{{ route('dashboard.owner.categories.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.categories.*') ? 'sidebar-link-active' : '' }}" title="Menu Categories">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Menu Categories</span>
    </a>
    <a href="{{ route('dashboard.owner.menu-items.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.menu-items.*') ? 'sidebar-link-active' : '' }}" title="Menu Items">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Menu Items</span>
    </a>
    <a href="{{ route('dashboard.owner.tables.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.tables.*') ? 'sidebar-link-active' : '' }}" title="Tables & QR">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Tables & QR</span>
    </a>
    <a href="{{ route('dashboard.owner.orders.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.orders.*') ? 'sidebar-link-active' : '' }}" title="Orders">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Orders</span>
    </a>
</div>

<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <div :class="expanded ? 'opacity-100 h-auto pb-1' : 'opacity-0 h-0 pb-0'" class="overflow-hidden transition-all duration-300">
        <p class="px-1.5 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Management</p>
    </div>
    <a href="{{ route('dashboard.owner.staff.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.staff.*') ? 'sidebar-link-active' : '' }}" title="Staff">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Staff</span>
    </a>
    <a href="{{ route('dashboard.owner.posts.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.posts.*') ? 'sidebar-link-active' : '' }}" title="Posts">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Posts</span>
    </a>
    <a href="{{ route('dashboard.owner.analytics.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.analytics.*') ? 'sidebar-link-active' : '' }}" title="Analytics">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Analytics</span>
    </a>
    <a href="{{ route('dashboard.owner.subscription.index') }}" class="sidebar-link sidebar-link-default {{ request()->routeIs('dashboard.owner.subscription.*') ? 'sidebar-link-active' : '' }}" title="Subscription">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Subscription</span>
    </a>
</div>

<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <a href="{{ url('/') }}" class="sidebar-link sidebar-link-default" title="Back to Site">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Back to Site</span>
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="sidebar-link sidebar-link-default w-full text-left" title="Logout">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Logout</span>
        </button>
    </form>
</div>
