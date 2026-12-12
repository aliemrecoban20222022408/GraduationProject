@extends('layouts.adminlayout')

@section('page-title', 'Add Product')

@section('content')
    <h2 class="mb-4">Add Product</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="keywords" class="form-label">Keywords</label>
            <input type="text" name="keywords" id="keywords" class="form-control" value="{{ old('keywords') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            @include('admin.products.partials.description-editor', ['name' => 'description', 'value' => old('description')])
        </div>

        <div class="mb-3">
            <label for="detail" class="form-label">Detail</label>
            @include('admin.products.partials.description-editor', ['name' => 'detail', 'value' => old('detail')])
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}" min="0" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" step="1" required>
        </div>

        <div class="mb-3">
            <label for="minstock" class="form-label">MinStock</label>
            <input type="number" name="minstock" id="minstock" class="form-control" value="{{ old('minstock', 0) }}" min="0" step="1" required>
        </div>

        <div class="mb-3">
            <label for="discount" class="form-label">Discount</label>
            <input type="number" name="discount" id="discount" class="form-control" value="{{ old('discount', 0) }}" min="0" step="1" required>
        </div>

        <div class="mb-3 form-check">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" name="status" id="status" class="form-check-input" value="1" @checked(old('status'))>
            <label for="status" class="form-check-label">Status (active)</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
