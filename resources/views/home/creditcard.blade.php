@extends('layouts.home.layout')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <h2 class="text-primary mb-2">Credit Card</h2>
                <p class="text-muted mb-4">Enter your card details to complete the Bank Transfer order.</p>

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

                <div class="bg-white border rounded p-4 mb-4">
                    <p class="mb-1"><strong>Payment method:</strong> {{ $checkout['payment_method'] ?? 'Bank Transfer' }}</p>
                    <p class="mb-0"><strong>Customer:</strong> {{ $checkout['name'] ?? '—' }}</p>
                </div>

                <div class="bg-white border rounded p-4">
                    <form action="{{ route('checkout.card.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text"
                                   name="card_number"
                                   id="card_number"
                                   class="form-control"
                                   inputmode="numeric"
                                   autocomplete="cc-number"
                                   maxlength="19"
                                   placeholder="1234567890123456"
                                   value="{{ old('card_number') }}"
                                   required>
                        </div>
                        <div class="col-12">
                            <label for="card_holder_name" class="form-label">Card Holders Name and Surname</label>
                            <input type="text"
                                   name="card_holder_name"
                                   id="card_holder_name"
                                   class="form-control"
                                   autocomplete="cc-name"
                                   value="{{ old('card_holder_name') }}"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label for="expiration_date" class="form-label">Expiration date</label>
                            <input type="text"
                                   name="expiration_date"
                                   id="expiration_date"
                                   class="form-control"
                                   autocomplete="cc-exp"
                                   placeholder="MM/YY"
                                   maxlength="5"
                                   value="{{ old('expiration_date') }}"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label for="cvv" class="form-label">CVV</label>
                            <input type="password"
                                   name="cvv"
                                   id="cvv"
                                   class="form-control"
                                   inputmode="numeric"
                                   autocomplete="cc-csc"
                                   maxlength="4"
                                   placeholder="123"
                                   required>
                        </div>
                        <div class="col-12 d-flex justify-content-between gap-2 mt-2">
                            <a href="{{ route('checkout.show') }}" class="btn btn-outline-secondary rounded-pill px-4">Back to Checkout</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Place an order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
