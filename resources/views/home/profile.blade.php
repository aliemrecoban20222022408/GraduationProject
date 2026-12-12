@extends('layouts.home.layout')

@section('content')
    <div class="container py-5">
        <h2 class="text-primary mb-4">My Account</h2>

        <ul class="nav nav-tabs" id="profileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active"
                        id="profile-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#profile-pane"
                        type="button"
                        role="tab"
                        aria-controls="profile-pane"
                        aria-selected="true">
                    User Profile
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="orders-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#orders-pane"
                        type="button"
                        role="tab"
                        aria-controls="orders-pane"
                        aria-selected="false">
                    Orders
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="messages-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#messages-pane"
                        type="button"
                        role="tab"
                        aria-controls="messages-pane"
                        aria-selected="false">
                    Contact Messages
                </button>
            </li>
        </ul>

        <div class="tab-content border border-top-0 rounded-bottom bg-white p-4">
            <div class="tab-pane fade show active" id="profile-pane" role="tabpanel" aria-labelledby="profile-tab">
                <h3 class="h5 text-primary mb-3">User Profile</h3>
                <p class="mb-2"><strong>id:</strong> {{ $user->id }}</p>
                <p class="mb-2"><strong>name:</strong> {{ $user->name }}</p>
                <p class="mb-2"><strong>email:</strong> {{ $user->email }}</p>
                <p class="mb-0">
                    <strong>roles:</strong>
                    {{ $user->roles->pluck('name')->join(', ') ?: '—' }}
                </p>
            </div>

            <div class="tab-pane fade" id="orders-pane" role="tabpanel" aria-labelledby="orders-tab">
                <h3 class="h5 text-primary mb-3">Orders</h3>

                @forelse ($user->orders as $order)
                    <div class="border rounded p-4 mb-3">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                            <p class="mb-0"><strong>Order #{{ $order->id }}</strong></p>
                            <p class="mb-0">{{ $order->created_at?->format('Y-m-d H:i') }}</p>
                        </div>
                        <p class="mb-1"><strong>Status:</strong> {{ $order->status }}</p>
                        <p class="mb-1"><strong>Shipping:</strong> {{ $order->shipping_method }}</p>
                        <p class="mb-1"><strong>Payment:</strong> {{ $order->payment_method }}</p>
                        <p class="mb-3"><strong>Total:</strong> {{ $order->total }}</p>

                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product_title }}</td>
                                            <td>{{ $item->price }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No orders yet.</p>
                @endforelse
            </div>

            <div class="tab-pane fade" id="messages-pane" role="tabpanel" aria-labelledby="messages-tab">
                <h3 class="h5 text-primary mb-3">Contact Messages</h3>

                @forelse ($user->messages as $contactMessage)
                    <div class="border rounded p-4 mb-3">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                            <p class="mb-0"><strong>{{ $contactMessage->subject }}</strong></p>
                            <p class="mb-0">{{ $contactMessage->created_at?->format('Y-m-d H:i') }}</p>
                        </div>
                        <p class="mb-1"><strong>Status:</strong> {{ $contactMessage->status }}</p>
                        <p class="mb-3"><strong>Message:</strong> {{ $contactMessage->message }}</p>
                        <p class="mb-0">
                            <strong>Answer:</strong>
                            {{ $contactMessage->answer ?: 'Waiting for admin reply.' }}
                        </p>
                    </div>
                @empty
                    <p class="text-muted mb-0">No contact messages yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
