@extends('layouts.adminlayout')

@section('page-title', 'Categories')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus me-1"></i> Add Category
        </a>
        <h2 class="mb-0">Categories</h2>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>id</th>
                    <th>parent_id</th>
                    <th>title</th>
                    <th>keywords</th>
                    <th>description</th>
                    <th>image</th>
                    <th>status</th>
                    <th>created_at</th>
                    <th>updated_at</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->parent_id }}</td>
                        <td>{{ $category->title }}</td>
                        <td>{{ $category->keywords }}</td>
                        <td>{{ $category->description }}</td>
                        <td>
                            @if ($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}"
                                     alt="{{ $category->title }}"
                                     style="width: 64px; height: 64px; object-fit: cover;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $category->status ? '1' : '0' }}</td>
                        <td>{{ $category->created_at }}</td>
                        <td>{{ $category->updated_at }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-info text-white">Show</a>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
