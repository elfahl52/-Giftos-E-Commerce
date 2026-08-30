<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <div class="avatar">
            <img src="{{ Auth::user()->avatar ?? asset('adminDash/img/avatar-6.jpg') }}" alt="..."
                class="img-fluid rounded-circle">
        </div>
        <div class="title">
            <h1 class="h5">{{ Auth::user()->name ?? 'Guest' }}</h1>
            <p>{{ Auth::user()->email ?? 'Guest' }}</p>
        </div>
    </div>

    <span class="heading">Main</span>
    <ul class="list-unstyled">
        <li class="{{ request()->routeIs('admin.dashboard', 'user.home') ? 'active' : '' }}">
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"> <i class="icon-home"></i> Home </a>
            @else
                <a href="{{ route('user.home') }}"> <i class="icon-home"></i> Home </a>
            @endif
        </li>

        <li class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <a href="{{ route('profile.edit') }}"> <i class="icon-user-1"></i> Profile </a>
        </li>

        <li class="{{ request()->routeIs('orders.index', 'orders.show') ? 'active' : '' }}">
            <a href="{{ route('orders.index') }}"> <i class="fa fa-list"></i> My Orders </a>
        </li>
    </ul>

    {{-- ====== Admin Only Items ====== --}}
    @if (Auth::user()->role === 'admin')
        <span class="heading">Admin Panel</span>
        <ul class="list-unstyled">
            <li
                class="{{ request()->routeIs('admin.view_category', 'admin.add_category', 'admin.edit_category') ? 'active' : '' }}">
                <a href="{{ route('admin.view_category') }}"> <i class="icon-grid"></i> Categories </a>
            </li>

            <li
                class="{{ request()->routeIs('admin.view_product', 'admin.add_product', 'admin.edit_product') ? 'active' : '' }}">
                <a href="{{ route('admin.view_product') }}"> <i class="fa fa-shopping-cart"></i> Products </a>
            </li>

            <li class="{{ request()->routeIs('admin.view_orders') ? 'active' : '' }}">
                <a href="{{ route('admin.view_orders') }}"> <i class="fa fa-shopping-bag"></i> All Orders </a>
            </li>

            <li class="{{ request()->routeIs('admin.view_users') ? 'active' : '' }}">
                <a href="{{ route('admin.view_users') }}"> <i class="fa fa-users"></i> Users </a>
            </li>

            <li class="{{ request()->routeIs('admin.view_reviews') ? 'active' : '' }}">
                <a href="{{ route('admin.view_reviews') }}"> <i class="fa fa-star"></i> Reviews </a>
            </li>

            <li>
                <a href="#adminDropdown" data-toggle="collapse" aria-expanded="false">
                    <i class="icon-windows"></i> More Options
                </a>
                <ul id="adminDropdown" class="collapse list-unstyled">
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Reports</a></li>
                </ul>
            </li>
        </ul>
    @endif
</nav>
