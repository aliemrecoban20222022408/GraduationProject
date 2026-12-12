@extends('layouts.home.layout')

@section('content')
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white rounded shadow-sm p-4 p-md-5">
                        <h1 class="display-6 text-primary mb-2">About Us</h1>
                        <p class="text-muted mb-4">Learn more about Inter GSM</p>
                        <div class="page-content">
                            @if (filled($setting?->aboutus))
                                {!! $setting->aboutus !!}
                            @else
                                <p class="text-muted mb-0">About us content has not been added yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
