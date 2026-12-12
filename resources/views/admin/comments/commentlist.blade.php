@extends('layouts.adminlayout')

@section('page-title', 'Comment List')

@section('content')
    <h2 class="mb-4">Comment List</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Review</th>
                    <th>Rate</th>
                    <th>Status</th>
                    <th>Show</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($comments as $comment)
                    <tr>
                        <td>{{ $comment->id }}</td>
                        <td>{{ $comment->user?->name ?? '—' }}</td>
                        <td>{{ $comment->subject }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($comment->review, 80) }}</td>
                        <td>{{ $comment->rate }}</td>
                        <td>{{ $comment->status }}</td>
                        <td>
                            <a href="{{ route('admin.comments.show', $comment) }}" class="btn btn-sm btn-info text-white">Show</a>
                        </td>
                        <td>
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete this comment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No comments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
