@extends('layouts.app')

@section('content')
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endpush
    <!-- Hero Start -->
    @if ($sliders->count() > 0)
        <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($sliders as $idx => $slider)
                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                        <div class="container-fluid bg-primary py-5 hero-header" style="background: url('{{ asset($slider->image ?: 'img/hero.jpg') }}') top right no-repeat; background-size: cover;">
                            <div class="container py-5">
                                <div class="row justify-content-start">
                                    <div class="col-lg-8 text-center text-lg-start">
                                        @if ($slider->subtitle)
                                            <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5" style="border-color: rgba(256, 256, 256, .3) !important;">{{ $slider->subtitle }}</div>
                                        @endif
                                        @if ($idx === 0)
                                            <h1 class="display-1 text-white mb-md-4">{{ strlen(trim($slider->title)) >= 20 ? $slider->title : ($slider->title . ' - ' . ($webSetting?->site_name ?: 'Max Cure Hospital')) }}</h1>
                                        @else
                                            <div class="h1 display-1 text-white mb-md-4">{{ $slider->title }}</div>
                                        @endif
                                        <div class="pt-2">
                                            <a href="{{ route('doctor') }}" class="btn btn-light rounded-pill py-md-3 px-md-5 mx-2">Find Doctor</a>
                                            @if ($slider->button_text)
                                                <a href="{{ $slider->button_link ?: route('appointment') }}" class="btn btn-outline-light rounded-pill py-md-3 px-md-5 mx-2">{{ $slider->button_text }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($sliders->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            @endif
        </div>
    @else
        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-start">
                    <div class="col-lg-8 text-center text-lg-start">
                        <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5" style="border-color: rgba(256, 256, 256, .3) !important;">Welcome To {{ $webSetting?->site_name ?: 'Max Cure Hospital' }}</div>
                        <h1 class="display-1 text-white mb-md-4">Best Healthcare Solution In Your City</h1>
                        <div class="pt-2">
                            <a href="{{ route('doctor') }}" class="btn btn-light rounded-pill py-md-3 px-md-5 mx-2">Find Doctor</a>
                            <a href="{{ route('appointment') }}" class="btn btn-outline-light rounded-pill py-md-3 px-md-5 mx-2">Appointment</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- Hero End -->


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
                        <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5">About Us</div>
                        <h2 class="display-4">{{ $webSetting?->about_heading ?: 'Best Medical Care For Yourself and Your Family' }}</h2>
                    </div>
                    <p>{{ $webSetting?->about_text ?: 'Max Cure Hospital is an NABH-certified healthcare centre in Kanpur providing safe, ethical, and compassionate treatment with modern facilities, 24×7 emergency care, ICU, operation theatres, inbuilt laboratory, and pharmacy.' }}</p>
                    <div class="row g-3 pt-3">
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-user-md text-primary mb-3"></i>
                                <div class="h6 mb-0">Qualified<small class="d-block text-primary">Doctors</small></div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-procedures text-primary mb-3"></i>
                                <div class="h6 mb-0">Emergency<small class="d-block text-primary">Services</small></div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-microscope text-primary mb-3"></i>
                                <div class="h6 mb-0">Accurate<small class="d-block text-primary">Testing</small></div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-ambulance text-primary mb-3"></i>
                                <div class="h6 mb-0">Free<small class="d-block text-primary">Ambulance</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Vision & Scope Start -->
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 550px;">
                <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5">Our Purpose</div>
                <h2 class="display-4">Our Mission &amp; Our Vision</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="svc-card h-100 d-flex flex-column">
                        <div class="svc-media mv-media">
                            <img src="{{ asset($webSetting?->vision_image ?: 'img/about.jpg') }}" alt="{{ $webSetting?->vision_title ?: 'Our Vision' }}" loading="lazy">
                        </div>
                        <div class="p-4">
                            <h3 class="mb-3">{{ $webSetting?->vision_title ?: 'Our Vision' }}</h3>
                            <p class="text-muted mb-0">{{ $webSetting?->vision_description ?: 'To be the most trusted NABH-certified healthcare centre in Kanpur, delivering ethical, affordable, and compassionate medical care.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="svc-card h-100 d-flex flex-column">
                        <div class="svc-media mv-media">
                            <img src="{{ asset($webSetting?->scope_image ?: 'img/hero.jpg') }}" alt="{{ $webSetting?->scope_title ?: 'Our Mission' }}" loading="lazy">
                        </div>
                        <div class="p-4">
                            <h3 class="mb-3">{{ $webSetting?->scope_title ?: 'Our Mission' }}</h3>
                            <p class="text-muted mb-0">{{ $webSetting?->scope_description ?: '24×7 Emergency, ICU with Central Oxygen & Suction, 2 Operation Theatres, Inbuilt Lab, 24×7 X-Ray, Pharmacy, and Ambulance with Oxygen Support.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Vision & Scope End -->




   <!-- Dynamic Services Start -->
<div class="container-fluid py-5 lx-section" id="luxury-services">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5 lx-reveal" style="max-width: 640px;">
            <span class="lx-kicker">Our Services</span>
            <h2 class="display-4 lx-heading mt-2">Excellent Medical Services</h2>
        </div>

        <div class="row g-4">
            @foreach ($homeServices as $service)
                <div class="col-lg-4 col-md-6 lx-reveal" style="--delay: {{ ($loop->index % 3) * 150 }}ms;">
                    <div class="lx-card">
                        <div class="lx-inner">
                            <img src="{{ asset($service->image ?: 'img/about.jpg') }}" alt="{{ $service->title }}" loading="lazy">

                            <div class="lx-panel">
                                @if ($service->category)
                                    <div class="lx-tag mb-1">{{ $service->category }}</div>
                                @endif
                                <h4 class="mb-2">{{ $service->title }}</h4>
                                <p class="mb-2">{{ \Illuminate\Support\Str::limit($service->description, 95) }}</p>
                                <a class="lx-link stretched-link" href="{{ route('service') }}" aria-label="Read more about {{ $service->title }}">Read more <span class="visually-hidden">about {{ $service->title }}</span>&rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Dynamic Services End -->

<!-- Appointment Start -->
    <div class="container-fluid home-appt-section my-5 py-5">
        <div class="container py-4">
            <div class="row gx-5 align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="home-appt-badge mb-3">
                        <i class="fa fa-calendar-check me-2"></i>Appointment
                    </span>
                    <h2 class="display-5 text-white fw-bold mb-3">Make An Appointment For Your Family</h2>
                    <p class="home-appt-lead mb-4">
                        Book your consultation with our experienced doctors at {{ $webSetting?->site_name ?: 'Max Cure Hospital' }}, Kanpur. Fast scheduling, minimal waiting, and compassionate care.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="home-appt-info-card">
                                <div class="home-appt-info-icon">
                                    <i class="fa fa-phone-alt"></i>
                                </div>
                                <div>
                                    <div class="home-appt-info-label">24&times;7 Emergency Helpline</div>
                                    <a href="tel:{{ $webSetting?->phone ?: '9305196507' }}" class="home-appt-info-value">
                                        {{ $webSetting?->phone ?: '9305196507' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="home-appt-info-card">
                                <div class="home-appt-info-icon">
                                    <i class="fa fa-clock"></i>
                                </div>
                                <div>
                                    <div class="home-appt-info-label">OPD Timings</div>
                                    <div class="home-appt-info-value">09:00 AM &ndash; 07:30 PM</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn home-appt-btn-light rounded-pill py-3 px-5" href="{{ route('doctor') }}">
                            <i class="fa fa-user-md me-2"></i>Meet Our Doctors
                        </a>
                        <a class="btn home-appt-btn-outline rounded-pill py-3 px-5" href="{{ route('contact') }}">
                            <i class="fa fa-envelope me-2"></i>Contact Our Team
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-white text-center rounded-4 shadow-lg p-4 p-md-5">
                        <h2 class="h1 mb-4">Book An Appointment</h2>
                        <form method="POST" action="{{ route('appointment.store') }}" class="appoinment-form home-appointment-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 text-start">
                                    <select name="department" id="home_appointment_department" class="form-select bg-light border-0" style="height: 55px;" required>
                                        <option value="">Choose Department</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 text-start">
                                    <select name="doctor_name" id="home_appointment_doctor" class="form-select bg-light border-0" style="height: 55px;">
                                        <option value="">Select Doctor</option>
                                        @foreach ($doctors as $doc)
                                            <option value="{{ $doc }}">{{ $doc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="patient_name" class="form-control bg-light border-0" placeholder="Your Name" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="phone" class="form-control bg-light border-0" placeholder="Phone Number" style="height: 55px;" required>
                                </div>
                                <div class="col-12">
                                    <input type="email" name="email" class="form-control bg-light border-0" placeholder="Email Address (for confirmation)" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="date" name="appointment_date" class="form-control bg-light border-0" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <select name="time" class="form-select bg-light border-0" style="height: 55px;">
                                        <option value="">Select slot...</option>
                                        <option value="Morning (09:00–11:00)">Morning (09:00–11:00)</option>
                                        <option value="Midday (11:30–13:30)">Midday (11:30–13:30)</option>
                                        <option value="Afternoon (15:00–17:30)">Afternoon (15:00–17:30)</option>
                                        <option value="Evening (17:30–19:30)">Evening (17:30–19:30)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button id="homeAppointmentBtn" class="btn btn-primary w-100 py-3" type="submit">
                                        <span id="homeAppointmentBtnText">Make An Appointment</span>
                                        <span id="homeAppointmentBtnSpinner" class="d-none">
                                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Booking...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Appointment End -->


    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5">Our Doctors</div>
                <h2 class="display-4">Qualified Healthcare Professionals</h2>
            </div>
            <div class="owl-carousel team-carousel position-relative">
                @foreach ($homeDoctors as $doc)
                    <div class="team-item">
                        <div class="row g-0 bg-light rounded overflow-hidden">
                            <div class="col-12 col-sm-5 h-100">
                                <img class="img-fluid h-100" src="{{ asset($doc->photo ?: 'img/team-1.jpg') }}" style="object-fit: cover;" alt="{{ $doc->name }}">
                            </div>
                            <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                                <div class="mt-auto p-4">
                                    <div class="h3">
                                        <a href="{{ route('doctor.single', \Illuminate\Support\Facades\Crypt::encryptString($doc->id)) }}" class="text-dark">{{ $doc->name }}</a>
                                    </div>
                                    <div class="h6 fw-normal fst-italic text-primary mb-4">{{ $doc->department }}</div>
                                    <p class="m-0">{{ $doc->qualification ?: 'Specialist at Max Cure Hospital' }}</p>
                                </div>
                                <div class="d-flex mt-auto border-top p-4">
                                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="{{ route('doctor.single', \Illuminate\Support\Facades\Crypt::encryptString($doc->id)) }}" aria-label="View profile of {{ $doc->name }}"><i class="fa fa-user-md"></i><span class="visually-hidden">View profile of {{ $doc->name }}</span></a>
                                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="{{ route('appointment') }}" aria-label="Book appointment with {{ $doc->name }}"><i class="fa fa-calendar-check"></i><span class="visually-hidden">Book appointment with {{ $doc->name }}</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Team End -->

    <!-- Blog Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5">Blog Post</div>
                <h2 class="display-4">Our Latest Medical Blog Posts</h2>
            </div>
            <div class="row g-5">
                @foreach ($homeBlogs as $blog)
                    <div class="col-xl-4 col-lg-6">
                        <div class="bg-light rounded overflow-hidden h-100 d-flex flex-column">
                            <img class="img-fluid w-100" src="{{ asset($blog->image ?: 'img/blog-1.jpg') }}" alt="{{ $blog->title }}" style="height: 230px; object-fit: cover;">
                            <div class="p-4 flex-grow-1">
                                <a class="h3 d-block mb-3 text-decoration-none text-dark" href="{{ route('blog.detail', \Illuminate\Support\Facades\Crypt::encryptString($blog->id)) }}">
                                    {{ $blog->title }}
                                </a>
                                <p class="m-0">{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 110) }}</p>
                            </div>
                            <div class="d-flex justify-content-between border-top p-4">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-2" src="{{ asset('img/user.jpg') }}" width="25" height="25" alt="{{ $blog->author ?? 'Admin' }}">
                                    <small>{{ $blog->author ?: ($webSetting?->site_name ?? 'Max Cure Hospital') }}</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <small class="ms-3"><i class="far fa-eye text-primary me-1"></i>{{ $blog->views ?? 0 }}</small>
                                    <a href="{{ route('blog.detail', \Illuminate\Support\Facades\Crypt::encryptString($blog->id)) }}#comments" class="text-decoration-none text-muted" aria-label="Comments on {{ $blog->title }}">
                                        <small class="ms-3"><i class="far fa-comment text-primary me-1"></i>{{ $blog->comments_count ?? 0 }} <span class="visually-hidden">comments</span></small>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Blog End -->

    <!-- Testimonial Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <div class="h5 d-inline-block text-primary text-uppercase border-bottom border-5">Testimonial</div>
                <h2 class="display-4">Patients Say About Our Services</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="owl-carousel testimonial-carousel">
                        @foreach ($testimonials as $testimonial)
                            <div class="testimonial-item text-center">
                                <div class="position-relative mb-5">
                                    <img class="img-fluid rounded-circle mx-auto" src="{{ asset($testimonial->image ?: 'img/testimonial-1.jpg') }}" alt="{{ $testimonial->patient_name }}" style="width: 150px; height: 150px; object-fit: cover;">
                                    <div class="position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center bg-white rounded-circle" style="width: 60px; height: 60px;">
                                        <i class="fa fa-quote-left fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <p class="fs-4 fw-normal">{{ $testimonial->message }}</p>
                                <hr class="w-25 mx-auto">
                                <div class="h3">{{ $testimonial->patient_name }}</div>
                                <div class="h6 fw-normal text-primary mb-3">{{ $testimonial->profession ?: 'Patient' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        $('#home_appointment_department').select2({
            placeholder: 'Choose Department',
            allowClear: true,
            width: '100%'
        });

        $('#home_appointment_doctor').select2({
            placeholder: 'Select Doctor',
            allowClear: true,
            width: '100%'
        });
    });

    document.querySelector('.home-appointment-form')?.addEventListener('submit', function () {
        var btn = document.getElementById('homeAppointmentBtn');
        if (btn) {
            btn.disabled = true;
            document.getElementById('homeAppointmentBtnText')?.classList.add('d-none');
            document.getElementById('homeAppointmentBtnSpinner')?.classList.remove('d-none');
        }
    });
</script>
@endpush
