@php
    $type = $type ?? 'store'; // store | customer | driver
@endphp
<nav class="dashboard-nav" style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1.5rem;padding:0.75rem;background:var(--background-color);border-radius:var(--border-radius);">
    @if($type === 'store')
        <a href="{{ route('store.dashboard') }}" class="dashboard-nav-item {{ request()->routeIs('store.dashboard') ? 'active' : '' }}">لوحة المتجر</a>
        <a href="{{ route('store.products.index') }}" class="dashboard-nav-item {{ request()->routeIs('store.products.*') ? 'active' : '' }}">منتجاتي</a>
        <a href="{{ route('store.orders.index') }}" class="dashboard-nav-item {{ request()->routeIs('store.orders.*') ? 'active' : '' }}">طلبات المتجر</a>
        <a href="{{ route('store.products.create') }}" class="dashboard-nav-item">إضافة منتج</a>
    @elseif($type === 'customer')
        <a href="{{ route('customer.dashboard') }}" class="dashboard-nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">لوحتي</a>
        <a href="{{ route('customer.profile.index') }}" class="dashboard-nav-item {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}">بياناتي</a>
        <a href="{{ route('customer.orders.index') }}" class="dashboard-nav-item {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">طلباتي</a>
    @elseif($type === 'driver')
        <a href="{{ route('driver.dashboard') }}" class="dashboard-nav-item active">لوحتي</a>
    @endif
</nav>
