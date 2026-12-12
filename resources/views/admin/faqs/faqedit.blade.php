@extends('layouts.adminlayout')

@section('page-title', 'Edit FAQ #'.$faq->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Question</h2>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">Back</a>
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

    <div class="bg-white border rounded p-4">
        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-12">
                <label for="question" class="form-label">Question</label>
                <input type="text" name="question" id="question" class="form-control" value="{{ old('question', $faq->question) }}" required>
            </div>
            <div class="col-12">
                <label for="answer" class="form-label">Answer</label>
                <textarea name="answer" id="answer" class="form-control" rows="5" required>{{ old('answer', $faq->answer) }}</textarea>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $faq->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
