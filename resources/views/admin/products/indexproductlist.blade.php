@extends('layouts.adminlayout')

@section('page-title', 'Products')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.product.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus me-1"></i> Add Product
        </a>
        <h2 class="mb-0">product list</h2>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Keywords</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->category?->title }}</td>
                        <td>{{ $product->title }}</td>
                        <td>{{ $product->keywords }}</td>
                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 80) }}</td>
                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     alt="{{ $product->title }}"
                                     style="width: 64px; height: 64px; object-fit: cover;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $product->status ? '1' : '0' }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.product.show', $product) }}" class="btn btn-sm btn-info text-white">Show</a>
                                <a href="{{ route('admin.product.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.product.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
