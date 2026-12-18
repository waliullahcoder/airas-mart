@extends('layouts.frontend.app')

@section('content')
@php
    $middlecategories = App\Models\Category::whereNull('parent_id')->where('position','header')->get();
    $megacategories   = App\Models\Category::whereNull('parent_id')->where('position','mega_menu_parent')->get();
    $sideCats         = collect($menus['mega_menus'])->take(9);
@endphp

{{-- ================= HERO: category sidebar + slider ================= --}}
<section class="am-hero">
    <div class="container">
        <div class="am-hero-grid">

            <aside class="am-side">
                <!-- <h3>Shop by Category</h3> -->
                <ul>
                    @foreach ($sideCats as $menu)
                    <li>
                        <a href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">
                            @include('layouts.frontend.partial.cat_icon', ['name' => $menu->name])
                            <span>{{ $menu->name }}</span>
                            <i class="fa-solid fa-chevron-right am-caret"></i>
                        </a>
                    </li>
                    @endforeach
                    <li>
                        <a href="{{ url('/') }}#all-categories">
                            <i class="fa-solid fa-table-cells-large am-ico" style="color:#1e7be0"></i>
                            <span>More Categories</span>
                        </a>
                    </li>
                </ul>
            </aside>

            <div class="am-hero-main">
                @if(count($slides))
                <div class="swiper carousel" data-items="1" data-sm-items="1" data-xs-items="1" data-autoplay="true"
                     data-dots="true" data-arrows="true" data-loop="true">
                    <div class="swiper-wrapper">
                        @foreach ($slides as $item)
                        <div class="swiper-slide">
                            @if ($item->link)
                            <a href="{{ $item->link }}">
                                <img class="w-100" src="{{ asset($item->image) }}"
                                     srcset="{{ asset($item->mobile_image) }} 768w, {{ asset($item->image) }} 1200w"
                                     sizes="(max-width: 768px) 100vw, 1200px" alt="Slide Image">
                            </a>
                            @else
                            <img class="w-100" src="{{ asset($item->image) }}"
                                 srcset="{{ asset($item->mobile_image) }} 768w, {{ asset($item->image) }} 1200w"
                                 sizes="(max-width: 768px) 100vw, 1200px" alt="Slide Image">
                            @endif
                        </div>
                        @endforeach
                    </div>

                    @if (count($slides) > 1)
                    <div class="swiper-arrow-btn swiper-button-prev">
                        <svg width="11" height="16" viewBox="0 0 11 16" fill="none"><path d="M9.7637 0.333588C10.1815 0.741772 10.1815 1.42208 9.77223 1.83026L3.5905 7.99554L9.7637 14.1608C10.1815 14.5775 10.1815 15.2493 9.7637 15.666C9.3459 16.0827 8.67231 16.0827 8.25451 15.666L1.16897 8.59931C0.836434 8.26767 0.836434 7.73192 1.16897 7.40027L8.25451 0.333588C8.67231 -0.0831001 9.3459 -0.0831001 9.7637 0.333588Z" fill="#333"/></svg>
                    </div>
                    <div class="swiper-arrow-btn swiper-button-next">
                        <svg width="11" height="16" viewBox="0 0 11 16" fill="none"><path d="M9.7637 0.333588C10.1815 0.741772 10.1815 1.42208 9.77223 1.83026L3.5905 7.99554L9.7637 14.1608C10.1815 14.5775 10.1815 15.2493 9.7637 15.666C9.3459 16.0827 8.67231 16.0827 8.25451 15.666L1.16897 8.59931C0.836434 8.26767 0.836434 7.73192 1.16897 7.40027L8.25451 0.333588C8.67231 -0.0831001 9.3459 -0.0831001 9.7637 0.333588Z" fill="#333"/></svg>
                    </div>
                    @endif
                    <div class="swiper-pagination"></div>
                </div>
                @else
                {{-- Fallback hero (slide না থাকলে) --}}
                <div class="am-hero-fallback">
                    <span class="am-pill">Welcome to Airas Mart</span>
                    <h2>Everything You Need,<em>Happiness You Deserve!</em></h2>
                    <p>Your Trusted Online Shopping Destination<br>for the <b>Whole Family.</b></p>
                    <a href="{{ url('/') }}#products" class="am-btn-green">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ================= Feature strip ================= --}}
<div class="container">
    <div class="am-features">
        <div class="am-feature"><i class="fa-solid fa-truck-fast"></i><div><b>Fast &amp; Free Delivery</b><small>(Inside Dhaka 80৳ +)</small></div></div>
        <div class="am-feature"><i class="fa-solid fa-shield-halved"></i><div><b>Secure Payments</b><small>100% Secure</small></div></div>
        <div class="am-feature"><i class="fa-solid fa-box-open"></i><div><b>Easy Return</b><small>Within 7 Days</small></div></div>
        <div class="am-feature"><i class="fa-solid fa-headset"></i><div><b>24/7 Support</b><small>Always Here</small></div></div>
        <div class="am-feature"><i class="fa-solid fa-gift"></i><div><b>Great Deals &amp; Offers</b><small>Save More</small></div></div>
    </div>
</div>

{{-- ================= Category tiles ================= --}}
<div class="am-tiles">
    <div class="container">
        <div class="position-relative">
            <div class="swiper carousel" id="category-swiper" data-items="2" data-xl-items="7" data-lg-items="6"
                 data-md-items="4" data-sm-items="3" data-xs-items="2" data-margin="12" data-dots="false" data-arrows="true">
                <div class="swiper-wrapper">
                    @foreach ($middlecategories as $mcat)
                    <div class="swiper-slide">
                        <a href="{{ route('category.index', [$mcat->id, $mcat->slug, $mcat->name]) }}" class="am-tile am-c{{ $loop->index % 7 }}">
                            <img src="{{ $mcat->image != null ? asset($mcat->image) : asset('frontend/images/blank_header.jpg') }}" alt="{{ $mcat->name }}" loading="lazy">
                            <span class="am-tile-name">{{ $mcat->name }}</span>
                            {{-- offer_text column thakle ekhane "Up to 50% OFF" dekhabe --}}
                            <span class="am-tile-offer">{{ $mcat->offer_text ?? 'Best Deals' }}</span>
                            <span class="am-tile-go"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @include('layouts.frontend.partial.svgbutton')
        </div>
    </div>
</div>

{{-- ================= Promo banners ================= --}}
<div class="container" id="products">
    <div class="am-promos">
        <a href="{{ url('/') }}" class="am-promo am-promo-1">
            <h4>Big Discount<br>Up to 70% OFF</h4>
            <span class="am-promo-btn">Shop Now →</span>
            <i class="fa-solid fa-gift"></i>
        </a>
        <a href="{{ url('/') }}" class="am-promo am-promo-2">
            <h4>Flash Sale</h4>
            <p>Limited Time Offer</p>
            <span class="am-promo-btn">Shop Now →</span>
            <i class="fa-solid fa-clock"></i>
        </a>
        <a href="{{ url('/') }}" class="am-promo am-promo-3">
            <h4>Free Delivery</h4>
            <p>Across Bangladesh</p>
            <span class="am-promo-btn">Shop Now →</span>
            <i class="fa-solid fa-truck-fast"></i>
        </a>
    </div>
</div>

{{-- ================= Mega categories ================= --}}
<div class="author-section pb-4" id="all-categories">
    <div class="container">
        <div class="section-card">
            <div class="section-header mb-3"><h5 class="section-title">Mega Categories</h5></div>
            <div class="position-relative">
                <div class="swiper carousel" data-items="2" data-xl-items="7" data-lg-items="6" data-md-items="5"
                     data-sm-items="4" data-xs-items="3" data-margin="5" data-dots="false" data-arrows="true">
                    <div class="swiper-wrapper">
                        @foreach ($megacategories as $megacat)
                        <div class="swiper-slide">
                            <a href="{{ route('category.index', [$megacat->id, $megacat->slug, $megacat->name]) }}" class="author-card">
                                <div class="author-card-img">
                                    <img src="{{ $megacat->image != null ? asset($megacat->image) : asset('frontend/images/blank_header.jpg') }}" alt="{{ $megacat->name }}" loading="lazy">
                                </div>
                                <p class="author-card-text">{{ $megacat->name }}</p>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @include('layouts.frontend.partial.svgbutton')
            </div>
        </div>
    </div>
</div>

{{-- ================= Category-wise products ================= --}}
@foreach($get_sub_category_all_header_product_only as $category)
@php
    $products = $category->subcategories->flatMap(fn ($sub) => $sub->products)->unique('id')->take(6);
@endphp

<div class="category-product-section pb-4">
    <div class="container">
        <div class="section-card">
            <div class="section-header mb-3">
                <h5 class="section-title">{{ $category->name }}</h5>
                <a href="{{ route('category.index', [$category->id, $category->slug, $category->name]) }}" class="section-link">See All</a>
            </div>

            <div class="header-image-wrapper" style="width:100%;height:300px;">
                <img src="{{ $category->image != null ? asset($category->image) : asset('frontend/images/blank_header.jpg') }}" class="header-live-animation" alt="{{ $category->name }}">
            </div>

            <div class="position-relative">
                <div class="swiper carousel" data-items="2" data-xl-items="6" data-lg-items="5" data-md-items="4"
                     data-sm-items="3" data-xs-items="2" data-margin="5" data-dots="false" data-arrows="true">
                    <div class="swiper-wrapper">
                        @forelse($products as $product)
                        <div class="swiper-slide">
                            <div class="p-sm-2 p-1">
                                <div class="product-card-wrapper">
                                    <div class="product-card">
                                        @if($product->discount > 0)
                                        <div class="{{ $product->discount_type == 'percent' ? 'discount-badge' : 'discount-badge-flat' }}">
                                            <span class="product-discount">{{ ($product->discount_type ?? 'percent') == 'percent' ? number_format($product->discount).'% OFF' : '৳'.number_format($product->discount).' OFF' }}</span>
                                        </div>
                                        @endif

                                        <a href="{{ route('product.details', $product->id) }}">
                                            <figure class="product-card-image ratio" style="--bs-aspect-ratio: 100%">
                                                <img class="object-fit-contain product-img" src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
                                            </figure>
                                            <div class="product-card-content">
                                                <h6 class="product-card-title">{{ \Illuminate\Support\Str::limit($product->name, 25) }}</h6>
                                                <p>{{ $product->code }}</p>
                                                <span class="product-card-price">
                                                    @if($product->discount > 0)
                                                    <del><span class="Price-amount">{{ number_format($product->regular_price) }} <span class="Price-currencySymbol">৳</span></span></del>
                                                    <span class="price-discount"><i class="fa-solid fa-tag"></i> Save
                                                        @if($product->discount_type == 'percent')
                                                            {{ number_format($product->regular_price - $product->sale_price) }}৳
                                                        @else
                                                            {{ number_format($product->discount) }}৳
                                                        @endif
                                                    </span>
                                                    @endif
                                                    <ins><span class="Price-amount">{{ number_format($product->sale_price) }} <span class="Price-currencySymbol">৳</span></span></ins>
                                                </span>
                                            </div>
                                        </a>

                                        <div class="product-card-action">
                                            <button class="btn btn-sm btn-success add-to-cart"
                                                    data-variant-id="{{ $product->variants->first()?->id }}"
                                                    data-id="{{ $product->id }}">
                                                <i class="fas fa-cart-plus me-1"></i> Add to cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                            @include('frontend.categories.partials.notfound')
                        @endforelse
                    </div>
                    @include('layouts.frontend.partial.svgbutton')
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection