<header class="header_section">
    <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand" href="{{ url('/') }}">
            <span>Giftos</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/') }}">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item {{ request()->is('products*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('products.index') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Why Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Testimonial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact Us</a>
                </li>
            </ul>

            <div class="user_option">
                {{-- ============ User Auth Section ============ --}}
                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" title="Admin Dashboard">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('user.home') }}" title="My Account">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                    @endif

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit"
                            style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; margin-left: 15px;">
                            <i class="fa fa-sign-out" aria-hidden="true"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span>Login</span>
                    </a>
                    <a href="{{ route('register') }}">
                        <i class="fa fa-vcard" aria-hidden="true"></i>
                        <span>Register</span>
                    </a>
                @endauth

                {{-- ============ Cart Icon with Badge ============ --}}
                <a href="{{ route('cart.index') }}" style=" position: relative;">
                    <i class="p-3 fa fa-shopping-cart" aria-hidden="true"></i>
                    @php
                           $cartCount = array_sum(array_column(session('cart', []), 'quantity'));

                    @endphp
                    @if ($cartCount > 0)
                        <span
                            style="
            position: absolute;
            top: -8px;
            right: -10px;
            background: #f85a40;
            color: white;
            border-radius: 50%;
            padding: 2px 7px;
            font-size: 11px;
            font-weight: bold;
            min-width: 20px;
            text-align: center;
            line-height: 1.3;
        ">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- Search --}}
                <form class="form-inline" action="{{ route('products.index') }}" method="GET">
                    <input type="text" name="search" placeholder="Search..."
                        style="
                        border: 1px solid #ddd;
                        padding: 5px 10px;
                        border-radius: 20px;
                        font-size: 13px;
                        margin-right: 5px;
                        display: none;
                    "
                        id="searchInput">
                    <button class="btn nav_search-btn" type="submit" onclick="toggleSearch(event)">
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>
</header>

<script>
    function toggleSearch(e) {
        var input = document.getElementById('searchInput');
        if (input.style.display === 'none') {
            input.style.display = 'inline-block';
            input.focus();
            e.preventDefault();
        }
    }
</script>
