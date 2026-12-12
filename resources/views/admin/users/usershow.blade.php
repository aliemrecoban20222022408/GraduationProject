@extends('layouts.adminlayout')

@section('page-title', 'User #'.$user->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">User Details</h2>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="bg-white border rounded p-4 mb-4">
        <p class="mb-1"><strong>ID:</strong> {{ $user->id }}</p>
        <p class="mb-1"><strong>Name:</strong> {{ $user->name }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
        <p class="mb-1"><strong>Role:</strong> {{ $user->roles->pluck('name')->join(', ') ?: '—' }}</p>
        <p class="mb-1"><strong>Created:</strong> {{ $user->created_at?->format('Y-m-d H:i') }}</p>
        <p class="mb-0"><strong>Updated:</strong> {{ $user->updated_at?->format('Y-m-d H:i') }}</p>
    </div>

    @unless ($user->id === auth()->id())
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Ban and delete this user?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Ban User</button>
        </form>
    @endunless
@endsection
