<div class="header-middle am-mid">
    <div class="container">

        <!-- Row 1 -->
        <div class="d-flex align-items-center justify-content-between gap-3 mb-2 mb-lg-0">

            <button id="sidebarToggle" class="hamburger d-block d-lg-none" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>

            <a href="{{ route('home') }}" class="header-logo logo-area">
                <img src="{{ asset(file_exists($settings->logo) ? $settings->logo : 'frontend/images/logo/logo.jpg') }}"
                     alt="{{ $settings->app_name }}">
            </a>

            <!-- Desktop search -->
            <div class="d-none d-lg-block flex-grow-1 search-area px-xl-4" style="max-width:720px">
                <form action="#" method="GET" class="search-box">
                    <input type="search" class="form-control w-100" name="query"
                           placeholder="Search for products..." required id="product-search-input" autocomplete="off">
                    <button type="submit" class="search-submit" aria-label="Search"><i class="fas fa-search"></i></button>
                    <div id="search-results" class="search-results-box"></div>
                </form>
            </div>
        

            <div class="header-actions">
                <a href="{{ url('/wishlist') }}" class="header-action d-none d-md-flex" aria-label="Wishlist">
                    <i class="fa-regular fa-heart"></i>
                    <span class="badge-count">0</span>
                    <span style="color:green">Wishlist</span>
                </a>

                <a href="{{ route('cart.index') }}" class="header-action cart-icon" aria-label="Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-count">{{ count(session('cart', [])) }}</span>
                    <span class="d-none d-md-inline">Cart</span>
                </a>

                <div class="am-account d-none d-md-block">
                    @if(Auth::check())
                        <a class="am-account-btn" href="{{ Auth::user()->role_status == 0 ? route('frontend.user.dashboard') : route('admin.dashboard') }}">
                            <i class="fa-solid fa-user"></i> My Account <i class="fa-solid fa-chevron-down" style="font-size:11px"></i>
                        </a>
                        <div class="am-account-menu">
                            <a href="{{ Auth::user()->role_status == 0 ? route('frontend.user.dashboard') : route('admin.dashboard') }}">{{ Auth::user()->name }}</a>
                            <a href="{{ route('cart.index') }}">My Cart</a>
                        </div>
                    @else
                        <a class="am-account-btn" href="{{ route('auth.signinPage') }}">
                            <i class="fa-solid fa-user"></i> My Account <i class="fa-solid fa-chevron-down" style="font-size:11px"></i>
                        </a>
                        <div class="am-account-menu">
                            <a href="{{ route('auth.signinPage') }}">Sign in</a>
                            <a href="{{ route('auth.signinPage') }}">Register</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Row 2: Mobile search -->
        <div class="d-lg-none position-relative w-100 mb-1">
            <form action="#" method="GET" class="search-box mobile-search-area">
                <input type="search" class="form-control w-100" name="query"
                       placeholder="Search for products..." required id="mobile-product-search-input" autocomplete="off">
                <button type="submit" class="search-submit" aria-label="Search"><i class="fas fa-search"></i></button>
                <div id="mobile-search-results" class="search-results-box"></div>
            </form>
        </div>
    </div>

    <!-- Mobile sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header d-flex justify-content-between align-items-center">
            <span>Menu</span>
            <button id="closeSidebar">✕</button>
        </div>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            @foreach($menus['middle_menus'] as $menu)
                <li>
                    <a href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">{{ $menu->name }}</a>
                </li>
            @endforeach

            <div class="sidebar-header">All Categories</div>

            @foreach ($menus['mega_menus'] as $menu)
                <li class="{{ isset($menus['sub_menus'][$menu->id]) ? 'has-sub' : '' }}">
                    <a href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">{{ $menu->name }}</a>
                    @if(isset($menus['sub_menus'][$menu->id]) && count($menus['sub_menus'][$menu->id]) > 0)
                        @php $items = $menus['sub_menus'][$menu->id]->take(20); @endphp
                        <ul class="sub-menu">
                            @foreach($items as $item)
                                <li><a href="{{ route('category.singleCategoryPage', $item->id) }}">→ {{ $item->name }}</a></li>
                            @endforeach
                            @if($menus['sub_menus'][$menu->id]->count() > 20)
                                <li><a href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}" style="padding-left:30px;color:#0f7a2c;">Read More →</a></li>
                            @endif
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('closeSidebar');

    function closeSidebar(){ sidebar.classList.remove('active'); overlay.style.display = 'none'; }
    toggleBtn.addEventListener('click', function(){ sidebar.classList.add('active'); overlay.style.display = 'block'; });
    closeBtn.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);

    document.querySelectorAll('.sidebar .has-sub > a').forEach(function(item){
        item.addEventListener('click', function(e){
            e.preventDefault();
            const parent = this.parentElement, subMenu = this.nextElementSibling;
            const open = subMenu.style.display === 'block';
            subMenu.style.display = open ? 'none' : 'block';
            parent.classList.toggle('open', !open);
        });
    });
});
</script>