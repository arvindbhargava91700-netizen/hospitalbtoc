@extends('layouts.app')

@section('title', 'About Us - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="{{ asset($webSetting?->about_image ?: 'img/about.jpg') }}" style="object-fit: cover;" alt="About Max Cure Hospital">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">About Us</h5>
                        <h1 class="display-4">{{ $webSetting?->about_heading ?: 'Best Medical Care For Yourself and Your Family' }}</h1>
                    </div>
                    <p>{{ $webSetting?->about_text ?: 'Max Cure Hospital is an NABH-certified healthcare centre in Kanpur (HIG 7 Ravidaspuram Gujaini, Kanpur UP 208022). We combine experienced specialists, modern operation theatres, ICU with central oxygen & suction, inbuilt laboratory, 24×7 X-Ray, and in-house pharmacy to deliver safe and compassionate care.' }}</p>
                    <div class="row g-3 pt-3">
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-user-md text-primary mb-3"></i>
                                <h6 class="mb-0">Qualified<small class="d-block text-primary">Doctors</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-procedures text-primary mb-3"></i>
                                <h6 class="mb-0">50 Bedded<small class="d-block text-primary">Hospital</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-microscope text-primary mb-3"></i>
                                <h6 class="mb-0">Inbuilt<small class="d-block text-primary">Laboratory</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-ambulance text-primary mb-3"></i>
                                <h6 class="mb-0">24&times;7<small class="d-block text-primary">Ambulance</small></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Our Doctors</h5>
                <h1 class="display-4">Qualified Healthcare Professionals</h1>
            </div>
            <div class="owl-carousel team-carousel position-relative">
                @foreach ($doctors as $doc)
                    <div class="team-item">
                        <div class="row g-0 bg-light rounded overflow-hidden">
                            <div class="col-12 col-sm-5 h-100">
                                <img class="img-fluid h-100" src="{{ asset($doc->photo ?: 'img/team-1.jpg') }}" style="object-fit: cover;" alt="{{ $doc->name }}">
                            </div>
                            <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                                <div class="mt-auto p-4">
                                    <h3>
                                        <a href="{{ route('doctor.single', \Illuminate\Support\Facades\Crypt::encryptString($doc->id)) }}" class="text-dark">{{ $doc->name }}</a>
                                    </h3>
                                    <h6 class="fw-normal fst-italic text-primary mb-4">{{ $doc->department }}</h6>
                                    <p class="m-0">{{ $doc->qualification ?: 'Specialist at Max Cure Hospital' }}</p>
                                </div>
                                <div class="d-flex mt-auto border-top p-4">
                                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="{{ route('doctor.single', \Illuminate\Support\Facades\Crypt::encryptString($doc->id)) }}"><i class="fa fa-user-md"></i></a>
                                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="{{ route('appointment') }}"><i class="fa fa-calendar-check"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Team End -->
@endsection
