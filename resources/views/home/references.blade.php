@extends('layouts.home.layout')

@section('content')
    <style>
        .references-logos {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .references-logos > *:not(img) {
            display: contents;
        }

        .references-logos img {
            flex: 0 0 calc(33.333% - 1rem);
            width: calc(33.333% - 1rem);
            height: 140px;
            object-fit: contain;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 0.5rem;
            padding: 1rem;
            box-sizing: border-box;
        }

        @media (max-width: 767.98px) {
            .references-logos img {
                flex: 0 0 calc(50% - 0.75rem);
                width: calc(50% - 0.75rem);
                height: 120px;
            }
        }
    </style>

    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white rounded shadow-sm p-4 p-md-5">
                        <h1 class="display-6 text-primary mb-2">References</h1>
                        <p class="text-muted mb-4">Brands we work with</p>
                        <div class="references-logos">
                            @if (filled($setting?->references))
                                {!! $setting->references !!}
                            @else
                                <p class="text-muted mb-0">References have not been added yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
