@extends('layouts.home.layout')

@section('content')
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white rounded shadow-sm p-4 p-md-5">
                        <h1 class="display-6 text-primary mb-2">FAQ</h1>
                        <p class="text-muted mb-4">Frequently Asked Questions</p>

                        @if ($faqs->isEmpty())
                            <p class="text-muted mb-0">No questions have been published yet.</p>
                        @else
                            <div class="accordion" id="faqAccordion">
                                @foreach ($faqs as $faq)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="faq-heading-{{ $faq->id }}">
                                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#faq-collapse-{{ $faq->id }}"
                                                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                    aria-controls="faq-collapse-{{ $faq->id }}">
                                                {{ $faq->question }}
                                            </button>
                                        </h2>
                                        <div id="faq-collapse-{{ $faq->id }}"
                                             class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                             aria-labelledby="faq-heading-{{ $faq->id }}"
                                             data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                {{ $faq->answer }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
