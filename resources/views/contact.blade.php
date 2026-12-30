@extends('layouts.app')

@section('title', 'Contact Us - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <div class="container-fluid pt-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Any Questions?</h5>
                <h1 class="display-4">Please Feel Free To Contact Us</h1>
            </div>
            <div class="row g-5 mb-5">
                <div class="col-lg-4">
                    <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-center p-4" style="height: 200px;">
                        <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 70px; height: 70px;">
                            <i class="fa fa-2x fa-map-marker-alt text-white"></i>
                        </div>
                        <h6 class="mb-0">
                            <a href="https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411!16s%2Fg%2F11h0mbc5p5?hl=en" target="_blank" rel="noopener" class="text-dark">
                                {{ $webSetting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022' }}
                            </a>
                        </h6>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-center p-4" style="height: 200px;">
                        <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 70px; height: 70px;">
                            <i class="fa fa-2x fa-phone text-white"></i>
                        </div>
                        <h6 class="mb-0">
                            <a href="tel:{{ $webSetting?->phone ?: '9305196507' }}" class="text-dark">{{ $webSetting?->phone ?: '9305196507' }}</a>
                        </h6>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-center p-4" style="height: 200px;">
                        <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 70px; height: 70px;">
                            <i class="fa fa-2x fa-envelope-open text-white"></i>
                        </div>
                        <h6 class="mb-0">
                            <a href="mailto:{{ $webSetting?->email ?: 'support@maxcurehospital.com' }}" class="text-dark">{{ $webSetting?->email ?: 'support@maxcurehospital.com' }}</a>
                        </h6>
                    </div>
                </div>
            </div>

            <div class="row g-5">
                <div class="col-lg-6" style="min-height: 450px;">
                    <div class="position-relative h-100 rounded overflow-hidden shadow-sm">
                        <iframe
                            src="https://www.google.com/maps?q=Max+Cure+Hospital,+HIG+7+Ravidaspuram+Gujaini,+Kanpur,+UP+208022&ll=26.4367526,80.271411&z=17&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0; min-height: 450px;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light rounded p-5 h-100">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form id="contactUsForm" method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-white border-0" placeholder="Your Name" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-white border-0" placeholder="Your Email" style="height: 55px;" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" value="{{ old('subject') }}" class="form-control bg-white border-0" placeholder="Subject" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control bg-white border-0" rows="5" placeholder="Message" required>{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button id="contactSubmitBtn" class="btn btn-primary w-100 py-3" type="submit">
                                        <span id="contactSubmitText">Send Message</span>
                                        <span id="contactSubmitSpinner" class="d-none">
                                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Sending...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @php
                $contactWebsiteUrl = $webSetting?->website_qr_url ?: url('/');
                $contactReviewQrUrl = route('google.review');
                $contactReviewLinkUrl = $webSetting?->google_review_url ?: 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411';
            @endphp
            <div class="row g-4 mt-5 mb-2">
                <div class="col-12 text-center">
                    <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Scan &amp; Connect</h5>
                    <h2 class="mt-2 mb-0">Quick Access via QR Code</h2>
                </div>
                <div class="col-md-6">
                    <div class="bg-light rounded p-4 h-100 d-flex flex-column flex-sm-row align-items-center gap-4 shadow-sm">
                        <div class="bg-white p-3 rounded shadow-sm flex-shrink-0">
                            <div data-qr-url="{{ $contactWebsiteUrl }}" data-qr-size="145"></div>
                        </div>
                        <div class="text-center text-sm-start">
                            <h5 class="fw-bold mb-2">Visit Our Website</h5>
                            <p class="text-muted small mb-3">Scan with your phone camera to book appointments, check doctors, departments, and pharmacy stock anytime.</p>
                            <a href="{{ $contactWebsiteUrl }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm rounded-pill px-4">
                                <i class="fa fa-globe me-1"></i> Open Website
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light rounded p-4 h-100 d-flex flex-column flex-sm-row align-items-center gap-4 shadow-sm">
                        <div class="bg-white p-3 rounded shadow-sm flex-shrink-0">
                            <div data-qr-url="{{ $contactReviewQrUrl }}" data-qr-size="145"></div>
                        </div>
                        <div class="text-center text-sm-start">
                            <div class="text-warning mb-1">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Rate Us on Google</h5>
                            <p class="text-muted small mb-3">Happy with our care? Scan the QR code to share your experience and help other patients find us.</p>
                            <a href="{{ $contactReviewLinkUrl }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm rounded-pill px-4">
                                <i class="fa fa-star me-1"></i> Write a Review
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('contactUsForm')?.addEventListener('submit', function () {
        var btn = document.getElementById('contactSubmitBtn');
        btn.disabled = true;
        document.getElementById('contactSubmitText').classList.add('d-none');
        document.getElementById('contactSubmitSpinner').classList.remove('d-none');
    });
</script>
@endpush
