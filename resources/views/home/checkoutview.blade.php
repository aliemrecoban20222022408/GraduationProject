@extends('layouts.home.layout')

@section('content')
    <div class="container py-5">
        <h2 class="text-primary mb-4">Checkout</h2>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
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

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="bg-white border rounded p-4">
                        <h4 class="mb-3">Customer</h4>
                        <p class="mb-3"><strong>User ID:</strong> {{ $user->id }}</p>
                        <div class="mb-3">
                            <label class="form-label" for="name">Username</label>
                            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="phone">Phone</label>
                            <input id="phone" name="phone" type="text" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="address">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="city">City</label>
                                <input id="city" name="city" type="text" class="form-control" value="{{ old('city') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="country">Country</label>
                                <input id="country" name="country" type="text" class="form-control" value="{{ old('country') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="zip_code">Zip code</label>
                                <input id="zip_code" name="zip_code" type="text" class="form-control" value="{{ old('zip_code') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="shipping_method">Shipping method</label>
                            <select id="shipping_method" name="shipping_method" class="form-select">
                                <option value="Free Shipping" @selected(old('shipping_method', 'Free Shipping') === 'Free Shipping')>Free Shipping</option>
                                <option value="Standard Shipping" @selected(old('shipping_method') === 'Standard Shipping')>Standard Shipping (4.00)</option>
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label" for="payment_method">Payment method</label>
                            <select id="payment_method" name="payment_method" class="form-select">
                                @foreach (\App\Models\Order::PAYMENT_METHODS as $method)
                                    <option value="{{ $method }}" @selected(old('payment_method', 'Cash') === $method)>{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bg-white border rounded p-4">
                        <h4 class="mb-3">Order</h4>
                        @foreach ($cartItems as $item)
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>{{ $item->product?->title }} × {{ $item->quantity }}</span>
                                <span>{{ number_format((float) $item->price * $item->quantity, 2, '.', '') }}</span>
                            </div>
                        @endforeach
                        <p class="d-flex justify-content-between mt-3 mb-2">
                            <strong>Subtotal</strong>
                            <span id="checkout-subtotal">{{ number_format($subtotal, 2, '.', '') }}</span>
                        </p>
                        <p class="d-flex justify-content-between mb-2">
                            <strong>Shipping</strong>
                            <span id="checkout-shipping">{{ number_format($shippingPrice, 2, '.', '') }}</span>
                        </p>
                        <p class="d-flex justify-content-between mb-0">
                            <strong>Total</strong>
                            <span id="checkout-total">{{ number_format($total, 2, '.', '') }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">Place an order</button>
            </div>
        </form>
    </div>

    <script>
        const shippingSelect = document.getElementById('shipping_method');
        const subtotal = Number(document.getElementById('checkout-subtotal').textContent);

        function updateCheckoutTotal() {
            const shipping = shippingSelect.value === 'Standard Shipping' ? 4 : 0;
            document.getElementById('checkout-shipping').textContent = shipping.toFixed(2);
            document.getElementById('checkout-total').textContent = (subtotal + shipping).toFixed(2);
        }

        shippingSelect.addEventListener('change', updateCheckoutTotal);
        updateCheckoutTotal();
    </script>
@endsection
