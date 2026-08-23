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
</div>
