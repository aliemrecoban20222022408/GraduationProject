@extends('layouts.adminlayout')

@section('page-title', 'Order #'.$order->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Order #{{ $order->id }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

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

    <div class="bg-white border rounded p-4 mb-4">
        <h3 class="h5 mb-3">Customer Information</h3>
        <p class="mb-1"><strong>Name:</strong> {{ $order->name }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
        <p class="mb-1"><strong>Phone:</strong> {{ $order->phone ?: '—' }}</p>
        <p class="mb-1"><strong>Address:</strong> {{ $order->address }}</p>
        <p class="mb-1"><strong>Status:</strong> {{ $order->status }}</p>
        <p class="mb-0"><strong>Date:</strong> {{ $order->created_at?->format('Y-m-d H:i') }}</p>
    </div>

    <div class="bg-white border rounded p-4 mb-4">
        <h3 class="h5 mb-3">Change Status</h3>
        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="row g-3 align-items-end">
            @csrf
            @method('PATCH')
            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
        </form>
    </div>

    <h3 class="h5 mb-3">Order Items</h3>
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Shipping</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_title }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->total }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No items.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Order</th>
                    <td>{{ $order->subtotal }}</td>
                    <td>{{ $order->shipping_price }}</td>
                    <td>{{ $order->total }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="bg-white border rounded p-4">
        <h3 class="h5 mb-3">Order Information</h3>
        <p class="mb-1"><strong>Order Id:</strong> {{ $order->id }}</p>
        <p class="mb-1"><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
        <p class="mb-1"><strong>Shipping Method:</strong> {{ $order->shipping_method }}</p>
        <p class="mb-1"><strong>Subtotal:</strong> {{ $order->subtotal }}</p>
        <p class="mb-1"><strong>Shipping Price:</strong> {{ $order->shipping_price }}</p>
        <p class="mb-0"><strong>Total:</strong> {{ $order->total }}</p>
    </div>
@endsection
