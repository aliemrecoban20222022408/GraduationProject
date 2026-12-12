@extends('layouts.home.layout')

@section('content')
    <div class="container py-5">
        <h2 class="text-primary mb-4">Shopping Cart</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($cartItems->isEmpty())
            <div class="bg-white border rounded p-4">
                <p class="text-muted mb-0">Your cart is empty.</p>
            </div>
        @else
            <div class="table-responsive bg-white border rounded">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartItems as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($item->product?->image)
                                            <img src="{{ asset('storage/'.$item->product->image) }}"
                                                 alt="{{ $item->product->title }}"
                                                 class="rounded border"
                                                 style="width: 72px; height: 72px; object-fit: contain;">
                                        @else
                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted"
                                                 style="width: 72px; height: 72px;">
                                                No image
                                            </div>
                                        @endif
                                        @if ($item->product)
                                            <a href="{{ route('product.show', $item->product) }}" class="text-decoration-none text-dark">
                                                {{ $item->product->title }}
                                            </a>
                                        @else
                                            <span class="text-muted">Product unavailable</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $item->price }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('cart.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-secondary"
                                                    aria-label="Decrease quantity"
                                                    @disabled($item->quantity <= 1)>
                                                −
                                            </button>
                                        </form>
                                        <span>{{ $item->quantity }}</span>
                                        <form action="{{ route('cart.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-secondary"
                                                    aria-label="Increase quantity"
                                                    @disabled(! $item->product || $item->quantity >= $item->product->stock)>
                                                +
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>{{ number_format((float) $item->price * $item->quantity, 2, '.', '') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <div class="bg-white border rounded p-4">
                    <h4 class="mb-3">Cart Total</h4>
                    <p class="mb-3">
                        <strong>Subtotal:</strong>
                        {{ number_format($cartItems->sum(fn ($item) => (float) $item->price * $item->quantity), 2, '.', '') }}
                    </p>
                    <a href="{{ route('checkout.show') }}" class="btn btn-primary rounded-pill px-4 py-2">Proceed Checkout</a>
                </div>
            </div>
        @endif
    </div>
@endsection
