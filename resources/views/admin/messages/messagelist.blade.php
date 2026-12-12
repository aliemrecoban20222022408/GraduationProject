@extends('layouts.adminlayout')

@section('page-title', 'Contact Messages')

@section('content')
    <h2 class="mb-4">Contact Messages</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>User</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Show</th>
                    <th>Answer</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $contactMessage)
                    <tr>
                        <td>{{ $contactMessage->user?->name ?? '—' }}</td>
                        <td>{{ $contactMessage->subject }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($contactMessage->message, 80) }}</td>
                        <td>{{ $contactMessage->status }}</td>
                        <td>
                            <a href="{{ route('admin.messages.show', $contactMessage) }}" class="btn btn-sm btn-info text-white">Show</a>
                        </td>
                        <td>
                            <a href="{{ route('admin.messages.answer', $contactMessage) }}" class="btn btn-sm btn-primary">Answer</a>
                        </td>
                        <td>
                            <form action="{{ route('admin.messages.destroy', $contactMessage) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
