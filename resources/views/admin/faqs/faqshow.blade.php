@extends('layouts.adminlayout')

@section('page-title', 'FAQ #'.$faq->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">FAQ Detail</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>

    <div class="bg-white border rounded p-4">
        <p class="mb-1"><strong>ID:</strong> {{ $faq->id }}</p>
        <p class="mb-1"><strong>Question:</strong> {{ $faq->question }}</p>
        <p class="mb-1"><strong>Answer:</strong> {{ $faq->answer }}</p>
        <p class="mb-1"><strong>Status:</strong> {{ $faq->status }}</p>
        <p class="mb-1"><strong>Created:</strong> {{ $faq->created_at?->format('Y-m-d H:i') }}</p>
        <p class="mb-0"><strong>Updated:</strong> {{ $faq->updated_at?->format('Y-m-d H:i') }}</p>
    </div>
@endsection
