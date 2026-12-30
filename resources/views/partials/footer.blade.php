    <!-- Footer Start -->
    <div class="container-fluid site-footer text-light mt-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="h4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Get In Touch</div>
                    <p class="mb-4">Max Cure Hospital is an NABH-certified healthcare centre in Kanpur providing 24&times;7 emergency, clinical, diagnostic, and pharmacy services.</p>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>{{ $webSetting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022' }}</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>{{ $webSetting?->email ?: 'support@maxcurehospital.com' }}</p>
                    <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>{{ $webSetting?->phone ?: '9305196507' }}</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="h4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Quick Links</div>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="{{ route('home') }}"><i class="fa fa-angle-right me-2"></i>Home</a>
                        <a class="text-light mb-2" href="{{ route('about') }}"><i class="fa fa-angle-right me-2"></i>About Us</a>
                        <a class="text-light mb-2" href="{{ route('service') }}"><i class="fa fa-angle-right me-2"></i>Our Services</a>
                        <a class="text-light mb-2" href="{{ route('doctor') }}"><i class="fa fa-angle-right me-2"></i>Meet The Team</a>
                        <a class="text-light mb-2" href="{{ route('department') }}"><i class="fa fa-angle-right me-2"></i>Departments</a>
                        <a class="text-light" href="{{ route('contact') }}"><i class="fa fa-angle-right me-2"></i>Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="h4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Support</div>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="{{ route('terms') }}"><i class="fa fa-angle-right me-2"></i>Terms &amp; Conditions</a>
                        <a class="text-light mb-2" href="{{ route('privacy') }}"><i class="fa fa-angle-right me-2"></i>Privacy Policy</a>
                        <a class="text-light mb-2" href="{{ route('company.support') }}"><i class="fa fa-angle-right me-2"></i>Company Support</a>
                        <a class="text-light mb-2" href="{{ route('faq') }}"><i class="fa fa-angle-right me-2"></i>FAQuestions</a>
                        <a class="text-light" href="{{ route('company.licence') }}"><i class="fa fa-angle-right me-2"></i>Company Licence</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="h4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Newsletter</div>
                    <form action="#">
                        <div class="input-group">
                            <input type="text" class="form-control p-3 border-0" placeholder="Your Email Address" aria-label="Your Email Address">
                            <button type="button" class="btn btn-primary">Sign Up</button>
                        </div>
                    </form>
                    <div class="h6 text-primary text-uppercase mt-4 mb-3">Follow Us</div>
                    <div class="d-flex">
                        @if ($webSetting?->twitter_url)
                            <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="{{ $webSetting->twitter_url }}" target="_blank" rel="noopener" aria-label="Follow us on Twitter"><i class="fab fa-twitter"></i><span class="visually-hidden">Twitter</span></a>
                        @endif
                        @if ($webSetting?->facebook_url)
                            <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="{{ $webSetting->facebook_url }}" target="_blank" rel="noopener" aria-label="Follow us on Facebook"><i class="fab fa-facebook-f"></i><span class="visually-hidden">Facebook</span></a>
                        @endif
                        @if ($webSetting?->linkedin_url)
                            <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="{{ $webSetting->linkedin_url }}" target="_blank" rel="noopener" aria-label="Follow us on LinkedIn"><i class="fab fa-linkedin-in"></i><span class="visually-hidden">LinkedIn</span></a>
                        @endif
                        @if ($webSetting?->instagram_url)
                            <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="{{ $webSetting->instagram_url }}" target="_blank" rel="noopener" aria-label="Follow us on Instagram"><i class="fab fa-instagram"></i><span class="visually-hidden">Instagram</span></a>
                        @endif
                        @if ($webSetting?->youtube_url)
                            <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="{{ $webSetting->youtube_url }}" target="_blank" rel="noopener" aria-label="Follow us on YouTube"><i class="fab fa-youtube"></i><span class="visually-hidden">YouTube</span></a>
                        @endif
                        @if ($webSetting?->whatsapp_url)
                            <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="{{ $webSetting->whatsapp_url }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><i class="fab fa-whatsapp"></i><span class="visually-hidden">WhatsApp</span></a>
                        @endif
                    </div>

                    @php
                        $footerWebsiteUrl = $webSetting?->website_qr_url ?: url('/');
                        $footerReviewQrUrl = route('google.review');
                        $footerReviewLinkUrl = $webSetting?->google_review_url ?: 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411';
                    @endphp
                    <div class="h6 text-primary text-uppercase mt-4 mb-2">Scan QR Codes</div>
                    <div class="d-flex gap-3 align-items-start flex-wrap">
                        <a href="{{ $footerWebsiteUrl }}" target="_blank" rel="noopener" class="text-decoration-none text-center">
                            <div class="bg-white rounded shadow-sm d-inline-block" style="padding: 10px;">
                                <div data-qr-url="{{ $footerWebsiteUrl }}" data-qr-size="112"></div>
                            </div>
                            <div class="small text-light mt-1">Visit Website</div>
                        </a>
                        <a href="{{ $footerReviewLinkUrl }}" target="_blank" rel="noopener" class="text-decoration-none text-center">
                            <div class="bg-white rounded shadow-sm d-inline-block" style="padding: 10px;">
                                <div data-qr-url="{{ $footerReviewQrUrl }}" data-qr-size="112"></div>
                            </div>
                            <div class="small text-light mt-1"><i class="fa fa-star text-warning me-1"></i>Google Review</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid site-footer-bottom text-light py-4">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-md-0">&copy; <a class="text-primary" href="{{ route('home') }}">{{ $webSetting?->site_name ?: 'Max Cure Hospital' }}</a>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">NABH Certified (PESHCO-2026-12760)</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->
