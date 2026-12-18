<div class="am-top d-md-block d-none">
    <div class="container">
        <div class="am-top-inner">
            <div class="am-top-group">
                <span class="am-top-item"><i class="fa-solid fa-truck-fast"></i> Fast Delivery Inside Dhaka: 80৳ | Outside Dhaka: 120৳</span>
                <span class="am-top-item"><i class="fa-solid fa-shield-halved"></i> 7 Days Easy Return</span>
                <span class="am-top-item"><i class="fa-solid fa-headset"></i> 24/7 Customer Support</span>
            </div>
            <div class="am-top-group">
                <!-- @foreach ($menus['top_menus'] as $menu)
                    <a class="am-top-item" target="_blank" href="{{ $menu->menu_url }}">{{ $menu->name }}</a>
                @endforeach -->

                @if(Auth::check())
                    <a class="am-top-item" href="{{ Auth::user()->role_status == 0 ? route('frontend.user.dashboard') : route('admin.dashboard') }}">
                        <i class="fa-solid fa-user"></i> {{ Auth::user()->name }}
                    </a>
                @else
                    <a class="am-top-item" href="{{ route('auth.signinPage') }}">
                        <i class="fa-solid fa-user"></i> Login / Register
                    </a>
                @endif
                <a class="am-top-item" href="https://wa.me/8801577720969?text=Hello%20I%20want%20to%20contact%20you" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i> {{ $settings->phone ?? '01577720969' }}
                </a>
            </div>
        </div>
    </div>
</div>