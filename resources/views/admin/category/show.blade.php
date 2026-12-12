@extends('layouts.adminlayout')

@section('page-title', 'Show Category')

@section('content')
    <h2 class="mb-4">Show Category</h2>

    <div class="bg-white border rounded p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">id</dt>
            <dd class="col-sm-9">{{ $category->id }}</dd>

            <dt class="col-sm-3">parent_id</dt>
            <dd class="col-sm-9">{{ $category->parent_id }}</dd>

            <dt class="col-sm-3">title</dt>
            <dd class="col-sm-9">{{ $category->title }}</dd>

            <dt class="col-sm-3">keywords</dt>
            <dd class="col-sm-9">{{ $category->keywords }}</dd>

            <dt class="col-sm-3">description</dt>
            <dd class="col-sm-9">{{ $category->description }}</dd>

            <dt class="col-sm-3">image</dt>
            <dd class="col-sm-9">
                @if ($category->image)
                    <img src="{{ asset('storage/'.$category->image) }}"
                         alt="{{ $category->title }}"
                         style="max-width: 200px; height: auto;">
                @else
                    <span class="text-muted">—</span>
                @endif
            </dd>

            <dt class="col-sm-3">status</dt>
            <dd class="col-sm-9">{{ $category->status ? '1' : '0' }}</dd>

            <dt class="col-sm-3">created_at</dt>
            <dd class="col-sm-9">{{ $category->created_at }}</dd>

            <dt class="col-sm-3">updated_at</dt>
            <dd class="col-sm-9">{{ $category->updated_at }}</dd>
        </dl>

        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
@endsection
