@php
    $currentPath = request()->path();
@endphp

<div class="pt-4 mt-4 border-t border-olive-dark/50">
    <div :class="expanded ? 'opacity-100 h-auto pb-1' : 'opacity-0 h-0 pb-0'" class="overflow-hidden transition-all duration-300">
        <p class="px-1.5 py-2 text-xs font-semibold text-cream-sidebar/40 uppercase tracking-wider">Admin Panel</p>
    </div>
    <a href="{{ url('/dashboard/admin') }}" class="sidebar-link sidebar-link-default {{ $currentPath === 'dashboard/admin' ? 'sidebar-link-active' : '' }}" title="Dashboard">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Dashboard</span>
    </a>
    <a href="{{ url('/dashboard/admin/verifications') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/verifications') ? 'sidebar-link-active' : '' }}" title="Verifications">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Verifications</span>
    </a>
    <a href="{{ url('/dashboard/admin/restaurants') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/restaurants') ? 'sidebar-link-active' : '' }}" title="Restaurants">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Restaurants</span>
    </a>
    <a href="{{ url('/dashboard/admin/plans') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/plans') ? 'sidebar-link-active' : '' }}" title="Plans">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Plans</span>
    </a>
    <a href="{{ url('/dashboard/admin/features') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/features') ? 'sidebar-link-active' : '' }}" title="Features">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Features</span>
    </a>
    <a href="{{ url('/dashboard/admin/subscriptions') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/subscriptions') ? 'sidebar-link-active' : '' }}" title="Subscriptions">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Subscriptions</span>
    </a>
    <a href="{{ url('/dashboard/admin/payments') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/payments') ? 'sidebar-link-active' : '' }}" title="Payments">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Payments</span>
    </a>
    <a href="{{ url('/dashboard/admin/users') }}" class="sidebar-link sidebar-link-default {{ str_starts_with($currentPath, 'dashboard/admin/users') ? 'sidebar-link-active' : '' }}" title="Users">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <span :class="expanded ? 'opacity-100 w-auto' : 'opacity-0 w-0'" class="whitespace-nowrap overflow-hidden transition-all duration-300">Users</span>
    </a>
</div>
