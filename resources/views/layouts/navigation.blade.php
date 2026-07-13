@php
    $currentRoute = request()->route()->getName();
    $isActive = function($patterns) use ($currentRoute) {
        foreach ((array) $patterns as $p) {
            if (str_starts_with($currentRoute, $p)) return true;
        }
        return false;
    };
    $hasBadge = null;
    if (\Illuminate\Support\Facades\Cache::has('active_orders_count')) {
        $count = \Illuminate\Support\Facades\Cache::get('active_orders_count');
        if ($count > 0) $hasBadge = $count;
    }
@endphp

<aside
    x-bind:class="{
        'collapsed': collapsed && !isMobile,
        'open': mobileOpen && isMobile,
    }"
    class="sidebar"
    x-cloak
>
    <div class="sidebar-header">
        <i class="ti ti-wash text-2xl text-[var(--text-accent)]"></i>
        <span class="logo-text">{{ config('app.name', 'LaundryOS') }}</span>
    </div>

    <nav class="sidebar-nav">
        <a
            href="{{ route('dashboard') }}"
            class="sidebar-item {{ $isActive('dashboard') ? 'active' : '' }}"
        >
            <i class="ti ti-layout-dashboard"></i>
            <span class="nav-label">{{ __('Dashboard') }}</span>
        </a>

        @can('order.create')
        <a
            href="{{ route('orders.index') }}"
            class="sidebar-item {{ $isActive(['orders.']) ? 'active' : '' }}"
        >
            <i class="ti ti-shirt"></i>
            <span class="nav-label">{{ __('Pesanan') }}</span>
            @if($hasBadge)
                <span class="badge">{{ $hasBadge }}</span>
            @endif
        </a>
        @endcan

        @can('inventory.view')
        <a
            href="{{ route('inventory.index') }}"
            class="sidebar-item {{ $isActive(['inventory.']) ? 'active' : '' }}"
        >
            <i class="ti ti-box"></i>
            <span class="nav-label">{{ __('Inventaris') }}</span>
        </a>
        @endcan

        @can('customer.view')
        <a
            href="{{ route('customers.index') }}"
            class="sidebar-item {{ $isActive(['customers.']) ? 'active' : '' }}"
        >
            <i class="ti ti-users"></i>
            <span class="nav-label">{{ __('Pelanggan') }}</span>
        </a>
        @endcan

        <div class="sidebar-divider"></div>

        @can('settings.manage-users')
        <a
            href="{{ route('settings.users.index') }}"
            class="sidebar-item {{ $isActive(['settings.']) ? 'active' : '' }}"
        >
            <i class="ti ti-settings"></i>
            <span class="nav-label">{{ __('Pengaturan') }}</span>
        </a>
        @endcan
    </nav>

    <div class="sidebar-footer">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-[var(--bg-accent)] flex items-center justify-center text-[var(--text-accent)] text-xs font-medium shrink-0">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="user-info min-w-0 flex-1">
                <p class="text-sm font-medium text-[var(--text-primary)] truncate">{{ Auth::user()->name }}</p>
                <p class="text-[12px] text-[var(--text-muted)] truncate">
                    @foreach(Auth::user()->roles as $role)
                        {{ ucfirst($role->name) }}@if(!$loop->last), @endif
                    @endforeach
                </p>
            </div>
            <button
                @click="toggleCollapse"
                class="btn-ghost !p-1.5 !h-7 !w-7 shrink-0"
                aria-label="Toggle sidebar"
            >
                <i class="ti ti-chevron-left text-base" x-show="!collapsed || isMobile"></i>
                <i class="ti ti-chevron-right text-base" x-show="collapsed && !isMobile" x-cloak></i>
            </button>
        </div>
    </div>
</aside>
