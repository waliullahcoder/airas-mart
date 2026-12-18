@php
    $navMenus  = collect($menus['middle_menus']);
    $inlineNav = $navMenus->take(7);
    $moreNav   = $navMenus->slice(7);
@endphp
<div class="am-nav d-lg-block d-none">
    <div class="container">
        <nav class="am-nav-inner">

            {{-- All Categories (mega panel opens on hover) --}}
            <div class="am-allcat">
                <button type="button" class="am-allcat-btn">
                    <i class="fa-solid fa-bars"></i> All Categories <i class="fa-solid fa-chevron-down"></i>
                </button>
                @include('layouts.frontend.partial.mega_menu')
            </div>

            <ul class="am-menu">
                <li>
                    <a class="am-menu-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fa-solid fa-house-chimney"></i><span>Home</span>
                    </a>
                </li>

                @foreach ($inlineNav as $menu)
                <li>
                    <a class="am-menu-link {{ request()->routeIs('category.index') && request()->route('menu') == $menu->name ? 'active' : '' }}"
                       href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">
                        @include('layouts.frontend.partial.cat_icon', ['name' => $menu->name])
                        <span>{{ $menu->name }}</span>
                    </a>
                </li>
                @endforeach

                @if($moreNav->count())
                <li class="am-more">
                    <a class="am-menu-link" href="#" onclick="return false;">
                        <span>More</span> <i class="fa-solid fa-chevron-down" style="font-size:11px"></i>
                    </a>
                    <div class="am-more-panel">
                        @foreach ($moreNav as $menu)
                            <a href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">{{ $menu->name }}</a>
                        @endforeach
                    </div>
                </li>
                @endif
            </ul>
        </nav>
    </div>
</div>