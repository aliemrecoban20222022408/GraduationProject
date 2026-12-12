@extends('layouts.adminlayout')

@section('page-title', 'Show Product')

@section('content')
    <h2 class="mb-4">Show Product</h2>

    <div class="bg-white border rounded p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $product->id }}</dd>

            <dt class="col-sm-3">Category</dt>
            <dd class="col-sm-9">{{ $product->category?->title }}</dd>

            <dt class="col-sm-3">User</dt>
            <dd class="col-sm-9">{{ $product->user?->name }}</dd>

            <dt class="col-sm-3">Title</dt>
            <dd class="col-sm-9">{{ $product->title }}</dd>

            <dt class="col-sm-3">Keywords</dt>
            <dd class="col-sm-9">{{ $product->keywords }}</dd>

            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9">{!! $product->description !!}</dd>

            <dt class="col-sm-3">Detail</dt>
            <dd class="col-sm-9">{!! $product->detail !!}</dd>

            <dt class="col-sm-3">Image</dt>
            <dd class="col-sm-9">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         alt="{{ $product->title }}"
                         style="max-width: 200px; height: auto;">
                @else
                    <span class="text-muted">—</span>
                @endif
            </dd>

            <dt class="col-sm-3">Price</dt>
            <dd class="col-sm-9">{{ $product->price }}</dd>

            <dt class="col-sm-3">Stock</dt>
            <dd class="col-sm-9">{{ $product->stock }}</dd>

            <dt class="col-sm-3">MinStock</dt>
            <dd class="col-sm-9">{{ $product->minstock }}</dd>

            <dt class="col-sm-3">Discount</dt>
            <dd class="col-sm-9">{{ $product->discount }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">{{ $product->status ? '1' : '0' }}</dd>

            <dt class="col-sm-3">created_at</dt>
            <dd class="col-sm-9">{{ $product->created_at }}</dd>

            <dt class="col-sm-3">updated_at</dt>
            <dd class="col-sm-9">{{ $product->updated_at }}</dd>
        </dl>

        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
@endsection
