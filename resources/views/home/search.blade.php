@extends('layouts.home.layout')

@section('content')
    <div class="container-fluid py-5">
        <div class="container">
            <h2 class="text-primary mb-2">Search Results</h2>
            <p class="text-muted mb-4">Results for "{{ $query }}"</p>
            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark d-block">
                            <div class="product-item rounded">
                                <div class="product-item-inner border rounded">
                                    <div class="product-item-inner-item">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}"
                                                 class="img-fluid w-100 rounded-top"
                                                 alt="{{ $product->title }}">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded-top" style="height: 220px;">
                                                <span class="text-muted">No image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-center rounded-bottom p-4">
                                        <span class="d-block mb-2">{{ $product->category?->title }}</span>
                                        <span class="d-block h4">{{ $product->title }}</span>
                                        <span class="text-primary fs-5">{{ $product->price }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted mb-0">No products found for "{{ $query }}".</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
