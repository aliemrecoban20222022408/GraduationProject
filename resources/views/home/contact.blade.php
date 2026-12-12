@extends('layouts.home.layout')

@section('content')
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white rounded shadow-sm p-4 p-md-5 mb-4">
                        <h1 class="display-6 text-primary mb-2">Contact</h1>
                        <p class="text-muted mb-4">Get in touch with Inter GSM</p>
                        <div class="page-content">
                            @if (filled($setting?->contact))
                                {!! $setting->contact !!}
                            @else
                                <p class="text-muted mb-0">Contact content has not been added yet.</p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white rounded shadow-sm p-4 p-md-5">
                        <h2 class="h3 text-primary mb-3">Send message to admin</h2>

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

                        @auth
                            @if (Auth::user()->hasRole('user'))
                                <form action="{{ route('contact.messages.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <input type="text"
                                               name="subject"
                                               id="subject"
                                               class="form-control"
                                               value="{{ old('subject') }}"
                                               required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea name="message"
                                                  id="message"
                                                  class="form-control"
                                                  rows="5"
                                                  required>{{ old('message') }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">Send Message</button>
                                </form>
                            @else
                                <p class="text-muted mb-0">Only users with the user role can send a message.</p>
                            @endif
                        @else
                            <p class="text-muted mb-0">
                                Please <a href="{{ route('login') }}">log in</a> with a user account to send a message.
                            </p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
