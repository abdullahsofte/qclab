<!-- Sidebar Menu -->
<div class="dashboard_left_menu p-3 bg-white shadow rounded">
    <ul class="list-unstyled mb-0">
        <li class="{{ isActiveUrl('customer.dashboard') ? 'active' : '' }}">
            <a href="{{ route('customer.dashboard') }}" class="menu-link">Dashboard</a>
        </li>
        <li class="{{ isActiveUrl('customer.orders') ? 'active' : '' }}">
            <a href="{{ route('customer.orders') }}" class="menu-link">Order History</a>
        </li>
        <li class="{{ isActiveUrl('customer.wishlist') ? 'active' : '' }}">
            <a href="#" class="menu-link">Wishlist History</a>
            {{-- <a href="{{ route('customer.wishlist') }}" class="menu-link">Wishlist History</a> --}}
        </li>
    </ul>
</div>
