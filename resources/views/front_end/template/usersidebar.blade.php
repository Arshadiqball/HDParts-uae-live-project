<div class="sidebar-account-wrap sidebar-content-wrap sticky-top d-lg-block d-none">
    <ul class="my-account-nav">
        <li>
            <a href="{{ route('userdashboard') }}"
               class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('userdashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('myOrders') }}"
               class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('myOrders') ? 'active' : '' }}">
                My Orders
            </a>
        </li>
        <li>
            <a href="{{ route('myWishlist') }}"
               class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('myWishlist') ? 'active' : '' }}">
                My Wishlist
            </a>
        </li>
        <li>
            <a href="{{ route('myAddresses') }}"
               class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('myAddresses') ? 'active' : '' }}">
                Addresses
            </a>
        </li>
        <li>
            <a href="{{ route('accountDetails') }}"
               class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('accountDetails') ? 'active' : '' }}">
                Account Details
            </a>
        </li>
        <li>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="text-sm link fw-medium my-account-nav-item">
                Log Out
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>
