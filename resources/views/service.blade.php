@extends('layouts.app')

@section('title', 'Services - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    @php
        $categories = collect($services instanceof \Illuminate\Contracts\Pagination\Paginator ? $services->items() : $services)
            ->pluck('category')->filter()->unique()->values();
    @endphp

    <!-- Services Start -->
    <div class="container-fluid py-5 sv-section" id="services-page">
        <div class="container">
            <div class="text-center mx-auto mb-4 sv-reveal" style="max-width: 640px;">
                <span class="sv-kicker">Our Services</span>
                <h1 class="display-4 sv-heading mt-2">Excellent Medical Services</h1>
                <p class="text-muted mb-0">Choose a service and book your appointment online.</p>
            </div>

            @if ($categories->count() > 1)
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                    <button type="button" class="sv-filter active" data-filter="all" aria-pressed="true">All</button>
                    @foreach ($categories as $category)
                        <button type="button" class="sv-filter" data-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6 sv-item sv-reveal" data-category="{{ $service->category }}" style="--delay: {{ ($loop->index % 3) * 130 }}ms;">
                        <div class="sv-card h-100 position-relative d-flex flex-column">
                            <div class="sv-media">
                                <img src="{{ asset($service->image ?: 'img/about.jpg') }}" alt="{{ $service->title }}" loading="lazy">
                                @if ($service->category)
                                    <span class="sv-tag">{{ $service->category }}</span>
                                @endif
                            </div>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h4 class="sv-title mb-2">{{ $service->title }}</h4>
                                <p class="text-muted mb-4">{{ $service->description }}</p>

                                <a class="sv-btn stretched-link mt-auto" href="{{ route('appointment') }}" aria-label="Book appointment for {{ $service->title }}">
                                    <span>Book Appointment</span>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="sv-cta text-center mt-5 sv-reveal">
                <h2 class="text-white mb-2">Need help choosing a service?</h2>
                <p class="mb-4">Book an appointment and our team will guide you.</p>
                <a href="{{ route('appointment') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-bold">Book Now</a>
            </div>
        </div>
    </div>
    <!-- Services End -->

    @endsection