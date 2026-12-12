@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Product> $products */
@endphp

@once
    <style>
        .homepage-product-slider .product-item-inner-item img,
        .homepage-product-slider .product-item-inner-item .slider-image-placeholder {
            height: 110px;
            object-fit: contain;
            background: #f8f9fa;
        }

        .homepage-product-slider .slider-product-body {
            padding: 0.75rem !important;
        }

        .homepage-product-slider .slider-product-category {
            font-size: 0.75rem;
            margin-bottom: 0.25rem !important;
        }

        .homepage-product-slider .slider-product-title {
            font-size: 0.95rem !important;
            line-height: 1.3;
            margin-bottom: 0.35rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.5em;
        }

        .homepage-product-slider .slider-product-price {
            font-size: 0.95rem !important;
        }
    </style>
@endonce

<div class="mb-4 homepage-product-slider">
    <h2 class="h4 text-primary mb-3">{{ $title }}</h2>

    @if ($products->isEmpty())
        <p class="text-muted mb-0">No products found.</p>
    @else
        <div class="productList-carousel owl-carousel">
            @foreach ($products as $product)
                <div class="px-1">
                    <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark d-block">
                        <div class="product-item rounded">
                            <div class="product-item-inner border rounded">
                                <div class="product-item-inner-item">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             class="img-fluid w-100 rounded-top"
                                             alt="{{ $product->title }}">
                                    @else
                                        <div class="slider-image-placeholder d-flex align-items-center justify-content-center rounded-top">
                                            <span class="text-muted small">No image</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="text-center rounded-bottom slider-product-body">
                                    <span class="d-block slider-product-category">{{ $product->category?->title }}</span>
                                    <span class="d-block h4 slider-product-title">{{ $product->title }}</span>
                                    <span class="text-primary slider-product-price">{{ $product->price }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
