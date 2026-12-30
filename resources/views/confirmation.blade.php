@extends('layouts.app')

@section('title', 'Appointment Confirmed - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <div class="container-fluid py-5">
        <div class="container py-5 text-center">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <i class="bi bi-check-circle-fill display-1 text-primary mb-4"></i>
                    <h1 class="display-5 mb-3">Thank You For Your Appointment</h1>
                    <p class="mb-4">Your appointment request has been received. Our team at Max Cure Hospital will contact you soon.</p>
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="{{ route('home') }}">Back To Home</a>
                </div>
            </div>
        </div>
    </div>
@endsection
