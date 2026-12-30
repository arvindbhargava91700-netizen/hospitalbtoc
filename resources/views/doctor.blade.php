@extends('layouts.app')

@section('title', 'Our Doctors - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Our Doctors</h5>
                <h1 class="display-4">Qualified Healthcare Professionals</h1>
            </div>
            <div class="row g-4">
                @foreach ($doctors as $doctor)
                    <div class="col-lg-6">
                        <div class="team-item">
                            <div class="row g-0 bg-light rounded overflow-hidden">
                                <div class="col-12 col-sm-5 h-100">
                                    <img class="img-fluid h-100 w-100" src="{{ asset($doctor->photo ?: 'img/team-1.jpg') }}" style="object-fit: cover; min-height: 240px;" alt="{{ $doctor->name }}">
                                </div>
                                <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                                    <div class="mt-auto p-4">
                                        <h3>
                                            <a href="{{ route('doctor.single', \Illuminate\Support\Facades\Crypt::encryptString($doctor->id)) }}" class="text-dark">{{ $doctor->name }}</a>
                                        </h3>
                                        <h6 class="fw-normal fst-italic text-primary mb-3">{{ $doctor->department }}</h6>
                                        <p class="m-0">{{ $doctor->qualification ?: 'Specialist at Max Cure Hospital' }}</p>
                                    </div>
                                    <div class="d-flex mt-auto border-top p-4">
                                        <a class="btn btn-primary rounded-pill me-2" href="{{ route('doctor.single', \Illuminate\Support\Facades\Crypt::encryptString($doctor->id)) }}">View Profile</a>
                                        <a class="btn btn-outline-primary rounded-pill" href="{{ route('appointment') }}">Book</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
