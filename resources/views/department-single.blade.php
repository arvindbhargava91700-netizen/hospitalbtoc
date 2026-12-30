@extends('layouts.app')

@section('title', ($department?->name ?? 'Department Details') . ' - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <img src="{{ asset($department?->image ?: 'img/about.jpg') }}" alt="{{ $department?->name ?? 'Department' }}" class="img-fluid rounded w-100 shadow-sm" style="max-height: 400px; object-fit: cover;">
                </div>
                <div class="col-lg-7">
                    <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5 mb-3">Department</h5>
                    <h1 class="display-5 mb-3">{{ $department?->name ?? 'Department Details' }}</h1>
                    <p class="lead mb-4">{{ $department?->description ?: ($department?->name . ' department at Max Cure Hospital provides specialized, NABH-certified care.') }}</p>
                    <p class="mb-4">At Max Cure Hospital, Kanpur, our {{ $department?->name ?? 'medical' }} team combines experienced doctors, modern diagnostic facilities, and 24&times;7 emergency support.</p>
                    <a href="{{ route('appointment') }}" class="btn btn-primary rounded-pill py-3 px-5">Make An Appointment</a>
                </div>
            </div>
        </div>
    </div>
@endsection
