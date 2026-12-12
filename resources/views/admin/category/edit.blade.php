@extends('layouts.adminlayout')

@section('page-title', 'Edit Category')

@section('content')
    <h2 class="mb-4">Edit Category</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="bg-white border rounded p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="id" class="form-label">id</label>
            <input type="text" id="id" class="form-control" value="{{ $category->id }}" disabled>
        </div>

        <div class="mb-3">
            <label for="parent_id" class="form-label">parent_id</label>
            <select name="parent_id" id="parent_id" class="form-select" required>
                <option value="0" @selected(old('parent_id', $category->parent_id) == '0')>0 (Main category)</option>
                @foreach ($categories as $item)
                    @if ($item->id !== $category->id)
                        <option value="{{ $item->id }}" @selected(old('parent_id', $category->parent_id) == $item->id)>
                            {{ $item->id }} — {{ $item->title }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $category->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="keywords" class="form-label">keywords</label>
            <input type="text" name="keywords" id="keywords" class="form-control" value="{{ old('keywords', $category->keywords) }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">description</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">image</label>
            @if ($category->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$category->image) }}"
                         alt="{{ $category->title }}"
                         style="width: 96px; height: 96px; object-fit: cover;">
                </div>
            @endif
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3 form-check">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" name="status" id="status" class="form-check-input" value="1" @checked(old('status', $category->status))>
            <label for="status" class="form-check-label">status (active)</label>
        </div>

        <div class="mb-3">
            <label for="created_at" class="form-label">created_at</label>
            <input type="text" id="created_at" class="form-control" value="{{ $category->created_at }}" disabled>
        </div>

        <div class="mb-3">
            <label for="updated_at" class="form-label">updated_at</label>
            <input type="text" id="updated_at" class="form-control" value="{{ $category->updated_at }}" disabled>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
