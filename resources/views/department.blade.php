@extends('layouts.app')

@section('title', 'Departments - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <!-- Departments Start -->
    <div class="container-fluid py-5 svc-section" id="departments-section">
        <div class="container">
            <div class="text-center mx-auto mb-5 svc-reveal" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase svc-eyebrow">Departments</h5>
                <h1 class="display-4">Clinical Departments</h1>
            </div>

            <div class="row g-4 g-lg-5">
                @foreach ($departments as $department)
                    <div class="col-lg-4 col-md-6 svc-reveal" style="--delay: {{ ($loop->index % 3) * 150 }}ms;">
                        <div class="svc-card h-100 position-relative d-flex flex-column text-center">
                            <div class="svc-media">
                                <img src="{{ asset($department->image ?: 'img/about.jpg') }}" alt="{{ $department->name }}" loading="lazy">
                            </div>

                            <div class="svc-badge">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                                </svg>
                            </div>

                            <div class="px-4 pb-4 pt-2 d-flex flex-column align-items-center flex-grow-1">
                                <h4 class="mb-3">{{ $department->name }}</h4>
                                <p class="text-muted mb-4">{{ $department->description ?: $department->name . ' department at Max Cure Hospital.' }}</p>

                                <a class="svc-btn stretched-link mt-auto"
                                   href="{{ route('department.single', \Illuminate\Support\Facades\Crypt::encryptString($department->id)) }}"
                                   aria-label="Explore {{ $department->name }}">
                                    <span>Explore</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Departments End -->
@endsection
