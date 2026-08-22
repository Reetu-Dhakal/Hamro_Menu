<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <div :class="expanded ? 'opacity-100 h-auto pb-1' : 'opacity-0 h-0 pb-0'" class="overflow-hidden transition-all duration-300">
        <p class="px-1.5 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Management</p>
    </div>
    <a href="{{ url('/dashboard/manager') }}" class="sidebar-link sidebar-link-default {{ request()->is('dashboard/manager') ? 'sidebar-link-active' : '' }}" title="Dashboard">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Dashboard</span>
    </a>
    <a href="{{ url('/dashboard/manager/orders') }}" class="sidebar-link sidebar-link-default {{ request()->is('dashboard/manager/orders*') ? 'sidebar-link-active' : '' }}" title="Orders">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Orders</span>
    </a>
    <a href="{{ url('/dashboard/manager/orders') }}" class="sidebar-link sidebar-link-default {{ request()->is('dashboard/manager/tables*') ? 'sidebar-link-active' : '' }}" title="Tables">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Tables</span>
    </a>
    <a href="{{ url('/dashboard/manager/orders') }}" class="sidebar-link sidebar-link-default {{ request()->is('dashboard/manager/staff*') ? 'sidebar-link-active' : '' }}" title="Staff">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Staff</span>
    </a>
    <a href="{{ url('/dashboard/manager/orders') }}" class="sidebar-link sidebar-link-default {{ request()->is('dashboard/manager/reports*') ? 'sidebar-link-active' : '' }}" title="Reports">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Reports</span>
    </a>
</div>
