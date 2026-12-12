@extends('layouts.adminlayout')

@section('page-title', 'Message #'.$contactMessage->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Message Detail</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.messages.answer', $contactMessage) }}" class="btn btn-primary">Answer</a>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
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
        <p class="mb-1"><strong>ID:</strong> {{ $contactMessage->id }}</p>
        <p class="mb-1"><strong>User:</strong> {{ $contactMessage->user?->name ?? '—' }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $contactMessage->user?->email ?? '—' }}</p>
        <p class="mb-1"><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
        <p class="mb-1"><strong>Message:</strong> {{ $contactMessage->message }}</p>
        <p class="mb-1"><strong>Status:</strong> {{ $contactMessage->status }}</p>
        <p class="mb-1"><strong>Answer:</strong> {{ $contactMessage->answer ?: '—' }}</p>
        <p class="mb-1"><strong>Created:</strong> {{ $contactMessage->created_at?->format('Y-m-d H:i') }}</p>
        <p class="mb-0"><strong>Updated:</strong> {{ $contactMessage->updated_at?->format('Y-m-d H:i') }}</p>
    </div>

    <div class="bg-white border rounded p-4">
        <h3 class="h5 mb-3">Answer</h3>
        <form action="{{ route('admin.messages.update', $contactMessage) }}" method="POST" class="row g-3">
            @csrf
            @method('PATCH')
            <div class="col-12">
                <label for="answer" class="form-label">Your answer</label>
                <textarea name="answer"
                          id="answer"
                          class="form-control"
                          rows="5"
                          required>{{ old('answer', $contactMessage->answer) }}</textarea>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', 'Answered') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Answer</button>
            </div>
        </form>
    </div>
@endsection
