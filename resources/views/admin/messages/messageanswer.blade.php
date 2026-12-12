@extends('layouts.adminlayout')

@section('page-title', 'Answer Message #'.$contactMessage->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Answer Message</h2>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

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
        <p class="mb-1"><strong>User:</strong> {{ $contactMessage->user?->name ?? '—' }}</p>
        <p class="mb-1"><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
        <p class="mb-0"><strong>Message:</strong> {{ $contactMessage->message }}</p>
    </div>

    <div class="bg-white border rounded p-4">
        <form action="{{ route('admin.messages.update', $contactMessage) }}" method="POST" class="row g-3">
            @csrf
            @method('PATCH')
            <div class="col-12">
                <label for="answer" class="form-label">Answer</label>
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
                <button type="submit" class="btn btn-primary">Save Answer</button>
            </div>
        </form>
    </div>
@endsection
