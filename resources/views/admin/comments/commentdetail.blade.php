@extends('layouts.adminlayout')

@section('page-title', 'Comment #'.$comment->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Comment Detail</h2>
        <a href="{{ route('admin.comments.index') }}" class="btn btn-outline-secondary">Back</a>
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
        <p class="mb-1"><strong>ID:</strong> {{ $comment->id }}</p>
        <p class="mb-1"><strong>User ID:</strong> {{ $comment->user_id }}</p>
        <p class="mb-1"><strong>Name:</strong> {{ $comment->user?->name ?? '—' }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $comment->user?->email ?? '—' }}</p>
        <p class="mb-1"><strong>Product ID:</strong> {{ $comment->product_id }}</p>
        <p class="mb-1"><strong>Product:</strong> {{ $comment->product?->title ?? '—' }}</p>
        <p class="mb-1"><strong>Subject:</strong> {{ $comment->subject }}</p>
        <p class="mb-1"><strong>Review:</strong> {{ $comment->review }}</p>
        <p class="mb-1">
            <strong>Rate:</strong>
            <span style="color: #f28b00;">
                @for ($i = 1; $i <= 5; $i++)
                    {{ $i <= $comment->rate ? '★' : '☆' }}
                @endfor
            </span>
            ({{ $comment->rate }}/5)
        </p>
        <p class="mb-1"><strong>IP:</strong> {{ $comment->IP ?: '—' }}</p>
        <p class="mb-1"><strong>Status:</strong> {{ $comment->status }}</p>
        <p class="mb-1"><strong>Created:</strong> {{ $comment->created_at?->format('Y-m-d H:i') }}</p>
        <p class="mb-0"><strong>Updated:</strong> {{ $comment->updated_at?->format('Y-m-d H:i') }}</p>
    </div>

    <div class="bg-white border rounded p-4">
        <h3 class="h5 mb-3">Admin Note</h3>
        <form action="{{ route('admin.comments.update', $comment) }}" method="POST" class="row g-3 align-items-end">
            @csrf
            @method('PATCH')
            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $comment->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
