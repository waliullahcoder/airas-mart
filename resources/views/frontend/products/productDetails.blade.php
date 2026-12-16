@extends('layouts.frontend.app')

@section('content')
<style>
.table {
    background: #fff;
}

.small-thumb {
    transition: 0.3s;
    border: 2px solid transparent;
}

.small-thumb:hover {
    transform: scale(1.05);
}

.product-card img {
    width: 20%
}

.active-thumb {
    border: 2px solid var(--airas-green);
}

/*Zoom lens*/
#image-container {
    position: relative;
    display: inline-block;
}

#lens {
    position: absolute;
    background: rgba(255, 255, 255, .35);
    width: 140px;
    height: 140px;
    z-index: 999;
    display: none;
    cursor: crosshair;
    pointer-events: none;
    box-shadow: 0 0 8px rgba(0, 0, 0, .3);
}

#zoomResult {
    width: 72%;
    height: 600px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    background-repeat: no-repeat;
    display: none;
}

#zoomResult {
    position: absolute;
    top: 0;
    left: 50%;
    z-index: 999999;
}

.singlembtn {
    margin: 0;
}

/* ---- Airas Mart product page design ---- */
.product-details-page .product-card {
    display: block;
    text-align: left;
    height: auto;
    padding: 14px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

.product-details-page .product-card:hover {
    box-shadow: var(--shadow-sm);
}

.product-details-page h2 {
    font-size: 24px;
    font-weight: 700;
    color: var(--airas-green-900);
}

.product-details-page .border.p-3 {
    border-radius: var(--radius);
    background: #fff;
}

.product-details-page .img-thumbnail {
    border-radius: 10px;
    border-color: var(--line);
}

.product-details-page .bg-white.border {
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.variant-options {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.variant-btn {
    background: #fff !important;
    color: var(--airas-green) !important;
    border: 1.5px solid var(--airas-green) !important;
    border-radius: 999px !important;
    padding: .4rem 1.1rem !important;
    font-weight: 600;
}

.variant-btn:hover {
    background: var(--airas-green-50) !important;
}

.variant-btn.active {
    background: var(--airas-green) !important;
    color: #fff !important;
}

.action-buttons .btn {
    padding: .65rem 1.4rem;
    border-radius: 999px;
}

.action-buttons form {
    display: inline-block;
}

.product-details-page .related-item {
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 8px;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;
}

.product-details-page .related-item:hover {
    border-color: var(--airas-green);
    box-shadow: var(--shadow-md);
}

#videoModal {
    z-index: 99999 !important;
}

.modal-backdrop {
    z-index: 99998 !important;
}
</style>

<div class="product-details-page py-4 animate__animated animate__fadeInDownBig">
    <div class="container">

        <!-- TOP SECTION -->
        <div class="row g-4">

            <!-- PRODUCT CARD (JS TARGET FOR FLYING IMAGE) -->
            <div class="col-lg-9 related-sticky">
                <div class="product-card">

                    <div class="row">
                        <!-- LEFT : PRODUCT IMAGE -->
                        <div class="col-lg-6">
                            <div class="border p-3">

                                <!-- MAIN IMAGE -->


                                <!-- SMALL THUMBNAILS -->
                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="position-relative d-inline-block" id="image-container">
                                            <img id="productThumbnail"
                                                class="img-fluid border img-thumbnail small-thumb active-thumb product-img"
                                                src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}"
                                                style="cursor:pointer; max-height:500px; width:100%; object-fit:contain;">

                                            {{-- Extra Images --}}
                                            @foreach($product->images->take(4) as $image)
                                            <img src="{{ asset($image->image) }}" class="img-thumbnail small-thumb"
                                                width="70" style="cursor:pointer;" onclick="changeImage(this)">
                                            @endforeach

                                            <div id="lens"></div>

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div id="zoomResult"></div>

                                    </div>
                                </div>

                            </div>
                        </div>


                        <script>
                        function changeImage(element) {

                            // Change main image
                            let mainImage = document.getElementById('productThumbnail');
                            mainImage.src = element.src;

                            // Change modal image also
                            document.getElementById('modalImage').src = element.src;

                            // Active border remove
                            document.querySelectorAll('.small-thumb').forEach(img => {
                                img.classList.remove('active-thumb');
                            });

                            // Active border add
                            element.classList.add('active-thumb');
                        }
                        </script>
                        <script>
                        //Zoom Lens
                        const image = document.getElementById("productThumbnail");
                        const lens = document.getElementById("lens");
                        const result = document.getElementById("zoomResult");

                        function initZoom() {

                            result.style.backgroundImage = `url('${image.src}')`;

                            const cx = result.offsetWidth / lens.offsetWidth;
                            const cy = result.offsetHeight / lens.offsetHeight;

                            result.style.backgroundSize =
                                (image.width * cx) + "px " +
                                (image.height * cy) + "px";

                            image.addEventListener("mousemove", moveLens);
                            lens.addEventListener("mousemove", moveLens);

                            image.addEventListener("mouseenter", () => {
                                lens.style.display = "block";
                                result.style.display = "block";
                            });

                            image.addEventListener("mouseleave", () => {
                                lens.style.display = "none";
                                result.style.display = "none";
                            });

                            function moveLens(e) {

                                const rect = image.getBoundingClientRect();

                                let x = e.clientX - rect.left;
                                let y = e.clientY - rect.top;

                                // Lens half size
                                x = x - lens.offsetWidth / 2;
                                y = y - lens.offsetHeight / 2;

                                if (x < 0) x = 0;
                                if (y < 0) y = 0;

                                if (x > image.clientWidth - lens.offsetWidth)
                                    x = image.clientWidth - lens.offsetWidth;

                                if (y > image.clientHeight - lens.offsetHeight)
                                    y = image.clientHeight - lens.offsetHeight;

                                lens.style.left = x + "px";
                                lens.style.top = y + "px";

                                // Original image scale
                                let scaleX = image.naturalWidth / image.clientWidth;
                                let scaleY = image.naturalHeight / image.clientHeight;

                                result.style.backgroundSize =
                                    (image.naturalWidth) + "px " +
                                    (image.naturalHeight) + "px";

                                result.style.backgroundPosition =
                                    "-" + (x * scaleX) + "px -" + (y * scaleY) + "px";
                            }
                        }

                        initZoom();

                        function changeImage(el) {

                            image.src = el.src;

                            setTimeout(function() {

                                result.style.backgroundImage = `url('${image.src}')`;

                                const cx = result.offsetWidth / lens.offsetWidth;
                                const cy = result.offsetHeight / lens.offsetHeight;

                                result.style.backgroundSize =
                                    (image.width * cx) + "px " +
                                    (image.height * cy) + "px";

                            }, 100);

                        }
                        </script>


                        <!-- RIGHT : PRODUCT DETAILS -->
                        <div class="col-lg-6">
                            <div class="p-3">

                                <h2 class="mb-2">{{ $product->name }}</h2>
                                <b>{{ $product->code }}</b>
                                <!-- BADGES -->
                                <div class="mb-2">
                                    @if($product->best_seller)
                                    <span class="badge bg-success">Best Seller</span>
                                    @endif
                                    @if($product->new_arrival)
                                    <span class="badge bg-primary">New Arrival</span>
                                    @endif
                                    @if($product->trending)
                                    <span class="badge bg-warning text-dark">Trending</span>
                                    @endif
                                </div>

                                <!-- RATING -->
                                @php
                                $avgRating = round($product->averageRating(), 1); // e.g. 4.5
                                $reviewCount = $product->reviews->count(); // total users
                                @endphp

                                <div class="mb-2 text-warning">
                                    @for($i = 1; $i <= 5; $i++) @if($i <=floor($avgRating)) ★ @elseif($i - $avgRating <
                                        1) ☆ @else ☆ @endif @endfor <span class="text-muted">
                                        ({{ $avgRating > 0 ? $avgRating : '0.0' }} / 5
                                        · {{ $reviewCount }} {{ $reviewCount == 1 ? 'review' : 'reviews' }})
                                        </span>
                                </div>


                                <!-- SHORT DESCRIPTION -->
                                <!-- <div class="mb-3 text-muted">
                                    {!! $product->short_description !!}
                                </div> -->

                                <!-- PRICE -->
                                <div class="mb-3">

                                    <!-- Selected Variant Price -->
                                    <div id="selectedPrice">
                                        @if($product->variants->count() > 0)
                                        <h3 class="text-danger fw-bold mb-0">
                                            {{ number_format($product->variants->first()->sale_price, 2) }} ৳
                                        </h3>

                                        @if($product->variants->first()->regular_price >
                                        $product->variants->first()->sale_price)
                                        <del class="fs-6 text-muted">
                                            {{ number_format($product->variants->first()->regular_price, 2) }} ৳
                                        </del>
                                        @endif
                                        @else
                                        <h3 class="text-danger fw-bold">
                                            {{ number_format($product->sale_price, 2) }} ৳

                                            @if($product->discount > 0)
                                            <del class="fs-6 text-muted ms-2">
                                                {{ number_format($product->regular_price, 2) }} ৳
                                            </del>
                                            @endif
                                        </h3>
                                        @endif
                                    </div>
                                    @if($product->discount>0)
                                    <span class="product-discount"
                                        style="background:#39c53c;padding:2px 8px;border-radius:5px;font-size:2em;"><i
                                            class="fa-solid fa-tag"></i>
                                        {{ ($product->discount_type ?? 'percent') == 'percent' ? number_format($product->discount).'% Save' : '৳'.number_format($product->discount).' Save' }}
                                    </span>

                                    @endif
                                </div>


                                <!-- VARIANTS -->
                                @if($product->variants->count() > 0)

                                <div class="mb-4">
                                    <label class="fw-semibold mb-2 d-block">
                                        Select Size / Variant:
                                    </label>

                                    <div class="variant-options">

                                        @foreach($product->variants as $key => $variant)

                                        <button type="button"
                                            class="btn btn-small btn-success variant-btn {{ $key == 0 ? 'active' : '' }}"
                                            data-variant-id="{{ $variant->id }}" data-price="{{ $variant->sale_price }}"
                                            data-regular-price="{{ $variant->regular_price }}"
                                            data-stock="{{ $variant->stock }}">
                                            {{ $variant->variant }} {{$product->uom->name}}
                                        </button>

                                        @endforeach

                                    </div>

                                    <small id="stockMessage" class="text-muted d-block mt-2"></small>

                                </div>
                                <script>
                                document.addEventListener('DOMContentLoaded', function() {

                                    const variantButtons = document.querySelectorAll('.variant-btn');

                                    const selectedPrice = document.getElementById('selectedPrice');

                                    const stockMessage = document.getElementById('stockMessage');

                                    const buyNowVariantId = document.getElementById('buyNowVariantId');

                                    const buyNowBtn = document.getElementById('buyNowBtn');

                                    const addToCartBtn = document.querySelector('.add-to-cart');


                                    variantButtons.forEach(button => {

                                        button.addEventListener('click', function() {

                                            const variantId = this.dataset.variantId;

                                            const price = parseFloat(this.dataset.price);

                                            const regularPrice = parseFloat(this.dataset
                                                .regularPrice);

                                            const stock = parseInt(this.dataset.stock);


                                            /*
                                            |--------------------------------------------------------------------------
                                            | Remove active
                                            |--------------------------------------------------------------------------
                                            */

                                            variantButtons.forEach(btn => {
                                                btn.classList.remove('active');
                                            });


                                            /*
                                            |--------------------------------------------------------------------------
                                            | Active selected variant
                                            |--------------------------------------------------------------------------
                                            */

                                            this.classList.add('active');


                                            /*
                                            |--------------------------------------------------------------------------
                                            | Update Price
                                            |--------------------------------------------------------------------------
                                            */

                                            let priceHtml = `
                <h3 class="text-danger fw-bold mb-0">
                    ${price.toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })} ৳
                </h3>
            `;


                                            /*
                                            |--------------------------------------------------------------------------
                                            | Regular Price
                                            |--------------------------------------------------------------------------
                                            */

                                            if (regularPrice > price) {

                                                priceHtml += `
                    <del class="fs-6 text-muted">
                        ${regularPrice.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })} ৳
                    </del>
                `;

                                            }


                                            selectedPrice.innerHTML = priceHtml;


                                            /*
                                            |--------------------------------------------------------------------------
                                            | Update Variant ID - Add To Cart
                                            |--------------------------------------------------------------------------
                                            */

                                            if (addToCartBtn) {

                                                addToCartBtn.dataset.variantId = variantId;

                                            }


                                            /*
                                            |--------------------------------------------------------------------------
                                            | Update Variant ID - Buy Now
                                            |--------------------------------------------------------------------------
                                            */

                                            if (buyNowVariantId) {

                                                buyNowVariantId.value = variantId;

                                            }



                                        });

                                    });


                                    /*
                                    |--------------------------------------------------------------------------
                                    | Automatically select first variant
                                    |--------------------------------------------------------------------------
                                    */

                                    if (variantButtons.length > 0) {

                                        variantButtons[0].click();

                                    }

                                });
                                </script>
                                @endif

                                <!-- ACTION BUTTONS -->
                                <div class="d-flex flex-wrap gap-2 mb-4 action-buttons">

                                    <!-- ADD TO CART -->
                                    <button type="button" class="btn btn-success add-to-cart singlembtn"
                                        data-id="{{ $product->id }}"
                                        data-variant-id="{{ $product->variants->first()->id ?? '' }}">
                                        <i class="fas fa-shopping-cart me-1"></i>
                                        Add to Cart
                                    </button>


                                    <!-- WISHLIST -->
                                    @php
                                    $alreadyWishlisted = auth()->check() &&
                                    auth()->user()->wishlists()
                                    ->where('product_id', $product->id)
                                    ->exists();
                                    @endphp

                                    @if($alreadyWishlisted)

                                    <!-- <button class="btn btn-outline-danger singlembtn" disabled>
                                        ❤️ Wishlisted
                                    </button> -->

                                    @else


                                    <!-- <form action="{{ route('wishlist.store', $product->id) }}" method="POST"
                                        class="d-inline singlembtn">
                                        @csrf

                                        <button type="submit" class="btn btn-outline-danger">
                                            🤍 Wishlist
                                        </button>

                                    </form> -->

                                    @endif
                                     @php 
                                     if($product->category_id){
                                        $categoryid = $product->category_id;
                                     }else if($product->parent_id){
                                        $categoryid = $product->parent_id;
                                     }else{
                                        $categoryid = \App\Models\ProductCategory::where('product_id',$product->id)->first()->category_id;
                                        
                                     }
                                     
                                    $category =\App\Models\Category::find($categoryid);
                                    @endphp

                                    <button class="btn btn-outline-danger singlembtn"
                                        data-video="<?= htmlspecialchars($category->url ?? '-') ?>">
                                        ▶️ Watch
                                    </button>
                                   
                                    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content bg-dark border-0 shadow-lg">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title text-white">Now Playing
                                                        ({{$category->name?? '-'}})
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-2">
                                                    <div class="ratio ratio-16x9">
                                                        <iframe id="ytFrame" src="" title="YouTube video"
                                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                            allowfullscreen style="border-radius:8px;"></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const modalEl = document.getElementById('videoModal');

                                        // Modal ke body te move kora (sob theke important fix)
                                        document.body.appendChild(modalEl);

                                        const frame = document.getElementById('ytFrame');
                                        const modal = new bootstrap.Modal(modalEl);

                                        function getYouTubeId(url) {
                                            const m = url.match(
                                                /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/
                                                );
                                            return m ? m[1] : null;
                                        }

                                        document.querySelectorAll('.singlembtn').forEach(btn => {
                                            btn.addEventListener('click', function() {
                                                const id = getYouTubeId(this.dataset.video ||
                                                    '');
                                                if (!id) {
                                                    alert('Invalid YouTube link');
                                                    return;
                                                }
                                                frame.src =
                                                    `https://www.youtube.com/embed/${id}?autoplay=1&rel=0`;
                                                modal.show();
                                            });
                                        });

                                        modalEl.addEventListener('hidden.bs.modal', () => frame.src = '');
                                    });
                                    </script>




                                    <!-- BUY NOW -->
                                    <form action="{{ route('cart.buyNow') }}" method="POST" class="d-inline singlembtn"
                                        id="buyNowForm">
                                        @csrf

                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        <input type="hidden" name="variant_id" id="buyNowVariantId"
                                            value="{{ $product->variants->first()->id ?? '' }}">

                                        <button type="submit" class="btn btn-danger" id="buyNowBtn">
                                            <i class="fas fa-bolt me-1"></i>
                                            Buy Now
                                        </button>

                                    </form>


                                    <!-- WHATSAPP -->
                                    <!-- <a
        href="https://wa.me/8801575020231?text=Hello%20I%20want%20to%20contact%20you"
        target="_blank"
        class="btn btn-success"
    >
        <i class="fab fa-whatsapp me-1"></i>
        WhatsApp
    </a> -->

                                </div>

                                <!-- META INFO -->
                                <div style="font-size: 14px; line-height: 1.8;">

                                    {!! $product->short_description !!}

                                </div>


                            </div>
                        </div>

                    </div>
                </div>


                <!-- BOTTOM SECTION -->
                <div class="row mt-5">
                    <div class="col-12">

                        <div class="bg-white border">

                            <!-- TABS -->
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#description">
                                        Description
                                    </a>
                                </li>
                                <!-- <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#information">
                                Information
                            </a>
                        </li> -->
                                <!-- <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#reviews">
                                        Reviews ({{ $product->reviews->count() }})
                                    </a>
                                </li> -->
                            </ul>

                            <div class="tab-content p-4">

                                <div class="tab-pane fade show active" id="description">
                                    {!! $product->description !!}

                                    <br><br><br>
                                    <h6 class="mb-3">
                                        Customer Reviews ({{ $product->reviews->count() }})
                                    </h6>
                                    @forelse($product->reviews as $review)
                                    <div class="border-bottom pb-2 mb-3">
                                        <strong>{{ $review->user->name }}</strong>

                                        <div class="text-warning">
                                            @for($i=1;$i<=5;$i++) {{ $i <= $review->rating ? '★' : '☆' }} @endfor </div>

                                                <p class="mb-0 text-muted">
                                                    {{ $review->review }}
                                                </p>
                                        </div>
                                        @empty
                                        <p class="text-muted">No reviews yet.</p>
                                        @endforelse

                                        {{-- REVIEW FORM --}}
                                        @auth
                                        @if($review_count == 0)
                                        <hr>
                                        <h6>Write a Review</h6>

                                        <form method="POST" action="{{ route('review.store', $product->id) }}">
                                            @csrf

                                            <div class="mb-2">
                                                <label class="form-label">Rating</label>
                                                <select name="rating" class="form-select" required>
                                                    <option value="">Select Rating</option>
                                                    @for($i=5;$i>=1;$i--)
                                                    <option value="{{ $i }}">{{ $i }} Star</option>
                                                    @endfor
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Review</label>
                                                <textarea name="review" rows="3" class="form-control"
                                                    placeholder="Write your experience..."></textarea>
                                            </div>

                                            <button class="btn btn-primary btn-sm">
                                                Submit Review
                                            </button>
                                        </form>
                                        @endif
                                        @else
                                        <p class="text-muted mt-3">
                                            Please <a href="{{ route('login') }}">login</a> to write a review.
                                        </p>
                                        @endauth
                                    </div>





                                    {{-- REVIEW LIST --}}
                                    <div class="tab-pane fade" id="reviews">

                                    </div>

                                    {{-- REVIEW LIST \\\\--}}



                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <!-- RELATED PRODUCTS -->
                <div class="col-lg-3">
                    <div class="">
                        <h6 class="mb-3">Related Products</h6>

                        @foreach($relatedProducts ?? [] as $item)
                        <a href="{{ route('product.details', $item->id) }}">
                            <div class="border d-flex mb-3 related-item" style="margin-top:10px;">
                                <img src="{{ asset($item->thumbnail) }}" class="me-2" width="60" alt="">
                                <div>
                                    <span class="small fw-semibold d-block" style="color: var(--airas-green-900)">
                                        {{ \Illuminate\Support\Str::limit($item->name, 30) }}
                                    </span>
                                    <p style="color: var(--ink-soft)">{{ $item->code }}</p>
                                    <span class="text-danger">
                                        {{ number_format($item->sale_price ?? $item->regular_price, 2) }} ৳
                                    </span>
                                </div>
                            </div>
                        </a>
                        @endforeach

                    </div>
                </div>

            </div>
            <!-- END TOP -->



        </div>
    </div>
    @endsection