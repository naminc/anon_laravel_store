@extends('layouts.app')
@section('title', 'Product Detail')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/custom/product-detail.css') }}">
@endpush

@section('content')
    <main>
        <div class="product-detail-container">
            <div class="container">

                <div class="breadcrumb">
                    <a href="/" class="breadcrumb-item">Home</a>
                    <span class="breadcrumb-separator">
                        <ion-icon name="chevron-forward-outline"></ion-icon>
                    </span>
                    <a href="#" class="breadcrumb-item">{{ $product->category->name }}</a>
                    <span class="breadcrumb-separator">
                        <ion-icon name="chevron-forward-outline"></ion-icon>
                    </span>
                    <span class="breadcrumb-item active">{{ $product->name }}</span>
                </div>
                <div class="product-detail-content">
                    <div class="product-images">
                        <div class="main-image-container">
                            <img src="{{ asset($product->images) }}" alt="{{ $product->name }}" class="main-product-image"
                                id="mainImage">
                            {{-- <span class="product-badge">15% OFF</span> --}}
                            <button class="wishlist-btn" id="wishlistBtn">
                                <ion-icon name="heart-outline"></ion-icon>
                            </button>
                        </div>

                        <div class="thumbnail-container">
                            <div class="thumbnail-wrapper">
                                <img src="{{ asset($product->images) }}" alt="{{ $product->name }}" class="thumbnail active"
                                    data-image="{{ asset($product->images) }}">
                                <img src="{{ asset($product->images) }}" alt="{{ $product->name }}" class="thumbnail"
                                    data-image="{{ asset($product->images) }}">
                                <img src="{{ asset($product->images) }}" alt="{{ $product->name }}" class="thumbnail"
                                    data-image="{{ asset($product->images) }}">
                                <img src="{{ asset($product->images) }}" alt="{{ $product->name }}" class="thumbnail"
                                    data-image="{{ asset($product->images) }}">
                            </div>
                        </div>
                    </div>


                    <div class="product-info">
                        <div class="product-category">
                            <a href="#">{{ $product->category->name }}</a>
                        </div>

                        <h1 class="product-title">{{ $product->name }}</h1>

                        {{-- <div class="product-rating">
                            <div class="stars">
                                <ion-icon name="star"></ion-icon>
                                <ion-icon name="star"></ion-icon>
                                <ion-icon name="star"></ion-icon>
                                <ion-icon name="star"></ion-icon>
                                <ion-icon name="star-outline"></ion-icon>
                            </div>
                            <span class="rating-count">(128 reviews)</span>
                        </div> --}}

                        <div class="product-price">
                            <span class="current-price">{{ $product->price }}$</span>
                            <span class="original-price">{{ $product->price }}$</span>
                            {{-- <span class="discount-badge">Save 36%</span> --}}
                        </div>

                        <div class="product-description">
                            <p>{{ $product->description }}</p>
                        </div>


                        <div class="product-options">

                            <div class="option-group">
                                <label class="option-label">Size:</label>
                                <div class="size-options">
                                    @foreach ($product->sizes as $size)
                                        <button class="size-btn" data-size-id="{{ $size->id }}"
                                            title="{{ $size->name }}">
                                            {{ $size->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="color-options">
                                @foreach ($product->colors as $color)
                                    <button class="color-btn" data-color-id="{{ $color->id }}"
                                        style="background-color: {{ $color->hex_code ?? '#ccc' }};"
                                        title="{{ $color->name }}">
                                    </button>
                                @endforeach
                            </div>
                            <div class="option-group">
                                <label class="option-label">Quantity:</label>
                                <div class="quantity-selector">
                                    <button class="quantity-btn" id="decreaseQty">
                                        <ion-icon name="remove-outline"></ion-icon>
                                    </button>
                                    <input type="number" class="quantity-input" id="quantityInput" value="1"
                                        min="1" max="10">
                                    <button class="quantity-btn" id="increaseQty">
                                        <ion-icon name="add-outline"></ion-icon>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="product-actions">
                            <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="size_id" id="selectedSizeInput">
                                <input type="hidden" name="color_id" id="selectedColorInput">
                                <input type="hidden" name="quantity" id="selectedQuantityInput" value="1">

                                <button type="submit" class="add-to-cart-btn">
                                    <ion-icon name="bag-add-outline"></ion-icon>
                                    Add to Cart
                                </button>
                            </form>
                            {{-- <button class="buy-now-btn" id="buyNowBtn">
                                Buy Now
                            </button> --}}
                        </div>

                        <div class="product-meta">
                            <div class="meta-item">
                                <span class="meta-label">Availability:</span>
                                <span class="meta-value {{ $product->status == 'active' ? 'in-stock' : 'out-of-stock' }}">
                                    <ion-icon
                                        name="{{ $product->status == 'active' ? 'checkmark-circle' : 'close-circle' }}"></ion-icon>
                                    {{ $product->status == 'active' ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>
                        </div>

                        <div class="product-share">
                            <span class="share-label">Share:</span>
                            <div class="share-buttons">
                                <a href="#" class="share-btn">
                                    <ion-icon name="logo-facebook"></ion-icon>
                                </a>
                                <a href="#" class="share-btn">
                                    <ion-icon name="logo-twitter"></ion-icon>
                                </a>
                                <a href="#" class="share-btn">
                                    <ion-icon name="logo-pinterest"></ion-icon>
                                </a>
                                <a href="#" class="share-btn">
                                    <ion-icon name="mail-outline"></ion-icon>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="product-tabs">
                    <div class="tab-buttons">
                        <button class="tab-btn active" data-tab="description">Description</button>
                    </div>

                    <div class="tab-content">
                        <div class="tab-panel active" id="description">
                            <h3>Product Description</h3>
                            {!! $product->long_description !!}
                        </div>
                    </div>
                </div>

                @if ($relatedProducts->isNotEmpty())
                <div class="related-products">
                    <h2 class="section-title">Related Products</h2>

                    <div class="product-grid">
                        @foreach ($relatedProducts as $product)
                            <div class="showcase">
                                <div class="showcase-banner">
                                    <a href="{{ route('products.detail', $product->id) }}">
                                        <img src="{{ asset($product->images) }}" alt="Mens Winter Leathers Jackets"
                                            width="300" class="product-img default">
                                        <img src="{{ asset($product->images) }}" alt="Mens Winter Leathers Jackets"
                                            width="300" class="product-img hover">
                                    </a>
                                    <div class="showcase-actions">
                                        <button class="btn-action">
                                            <ion-icon name="eye-outline"></ion-icon>
                                        </button>
                                    </div>
                                </div>
                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">{{ $product->category->name }}</a>
                                    <a href="{{ route('products.detail', $product->id) }}">
                                        <h3 class="showcase-title">{{ $product->name }}</h3>
                                    </a>
                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>
                                    <div class="price-box">
                                        <p class="price">{{ $product->price }}$</p>
                                        <del>{{ $product->price }}$</del>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </main>
@endsection
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const qs = s => document.querySelector(s);
            const qsa = s => document.querySelectorAll(s);

            const form = qs("#addToCartForm");
            const sizeInput = qs("#selectedSizeInput");
            const colorInput = qs("#selectedColorInput");
            const qtyInput = qs("#quantityInput");
            const qtyHidden = qs("#selectedQuantityInput");

            // Size options
            const sizeBtns = qsa(".size-btn");
            sizeBtns.forEach(btn => btn.addEventListener("click", e => {
                sizeBtns.forEach(b => b.classList.remove("active"));
                e.currentTarget.classList.add("active");
                sizeInput.value = e.currentTarget.dataset.sizeId;
                console.log(sizeInput.value);
            }));

            // Auto-select size first if have
            if (sizeBtns.length > 0) {
                sizeBtns[0].classList.add("active");
                sizeInput.value = sizeBtns[0].dataset.sizeId;
            }

            // Color options
            const colorBtns = qsa(".color-btn");
            colorBtns.forEach(btn => btn.addEventListener("click", e => {
                colorBtns.forEach(b => b.classList.remove("active"));
                e.currentTarget.classList.add("active");
                colorInput.value = e.currentTarget.dataset.colorId;
                console.log(colorInput.value);
            }));

            // Auto-select color first if have
            if (colorBtns.length > 0) {
                colorBtns[0].classList.add("active");
                colorInput.value = colorBtns[0].dataset.colorId;
            }

            // Quantity options
            qs("#increaseQty").onclick = () => {
                qtyInput.stepUp();
                qtyHidden.value = qtyInput.value;
                console.log(qtyHidden.value);
            };
            qs("#decreaseQty").onclick = () => {
                qtyInput.stepDown();
                qtyHidden.value = qtyInput.value;
                console.log(qtyHidden.value);
            };
            qtyInput.oninput = () => qtyHidden.value = qtyInput.value;
        });
    </script>
@endpush
