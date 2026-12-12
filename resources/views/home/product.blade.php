@extends('layouts.home.layout')

@section('content')
    <style>
        .product-wrap {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
            word-break: break-word;
            white-space: normal;
        }

        .product-wrap img {
            max-width: 100%;
            height: auto;
        }

        .product-price {
            display: inline-block;
            margin-top: 0.15rem;
            font-size: 2.15rem;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: 0.03em;
            color: #F28B00;
            border-bottom: 3px solid #F28B00;
        }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 0.25rem;
        }

        .star-rating input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .star-rating label {
            cursor: pointer;
            font-size: 1.75rem;
            line-height: 1;
            color: #d0d0d0;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #F28B00;
        }
    </style>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="bg-white border rounded p-4">
                    <h4 class="text-primary mb-3">Categories</h4>
                    <ul class="list-unstyled mb-0">
                        @forelse ($categories as $category)
                            <li class="border-bottom py-2">
                                <a href="{{ route('category.show', $category) }}" class="text-decoration-none text-dark d-block">{{ $category->title }}</a>
                            </li>
                        @empty
                            <li class="text-muted">No categories found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="col-lg-6 product-wrap">
                <div class="bg-white border rounded p-3">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="img-fluid w-100 rounded"
                             alt="{{ $product->title }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 320px;">
                            <span class="text-muted">No image</span>
                        </div>
                    @endif
                </div>

                <div class="bg-white border rounded p-4 mt-4 product-wrap">
                    <h4 class="mb-3">Detail</h4>
                    @if ($product->detail)
                        {!! $product->detail !!}
                    @else
                        <p class="text-muted mb-0">—</p>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-4 mb-0">
                        @csrf
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">Add to Cart</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-3 product-wrap">
                <div class="bg-white border rounded p-4 product-wrap">
                    <p class="mb-2"><strong>Title:</strong> {{ $product->title }}</p>
                    <p class="mb-2"><strong>Category:</strong> {{ $product->category?->title }}</p>
                    <div class="mb-3">
                        <span class="d-block text-uppercase small text-muted" style="letter-spacing: 0.14em;">Price</span>
                        <span class="product-price">{{ $product->price }}</span>
                    </div>
                    <p class="mb-2"><strong>Keywords:</strong> {{ $product->keywords }}</p>
                    <div class="mb-0 product-wrap">
                        <strong>Description:</strong>
                        @if ($product->description)
                            {!! $product->description !!}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="bg-white border rounded p-4">
                    <h4 class="text-primary mb-3">Comments</h4>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @auth
                        @if (Auth::user()->hasRole('user'))
                            <form action="{{ route('product.comments.store', $product) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="review" class="form-label">Review</label>
                                    <textarea name="review" id="review" class="form-control" rows="3" required>{{ old('review') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <span class="form-label d-block">Rate</span>
                                    <div class="star-rating">
                                        @for ($star = 5; $star >= 1; $star--)
                                            <input type="radio" name="rate" id="rate-{{ $star }}" value="{{ $star }}" @checked((int) old('rate') === $star) required>
                                            <label for="rate-{{ $star }}" aria-label="{{ $star }} stars">★</label>
                                        @endfor
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">Submit</button>
                            </form>
                        @else
                            <p class="text-muted mb-4">Only users with the user role can write comments.</p>
                        @endif
                    @else
                        <p class="text-muted mb-4">
                            Please <a href="{{ route('login') }}">log in</a> with a user account to write a comment.
                        </p>
                    @endauth

                    <h5 class="mb-3">All Comments</h5>
                    @forelse ($comments as $comment)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <div>
                                    <strong>{{ $comment->subject }}</strong>
                                    <div class="text-muted small">
                                        {{ $comment->user?->name ?? 'User' }} · {{ $comment->created_at?->format('Y-m-d H:i') }}
                                    </div>
                                </div>
                                <div class="text-nowrap" style="color: #F28B00;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        {{ $i <= $comment->rate ? '★' : '☆' }}
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0">{{ $comment->review }}</p>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No comments yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
