@extends('layouts.app')

@section('title', 'Register - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <div class="auth-page-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10">
                    <div class="card auth-card">
                        <div class="row g-0">
                            <!-- Left Branded Panel -->
                            <div class="col-lg-5 auth-side-panel d-none d-lg-flex">
                                <div class="mb-4">
                                    <img src="{{ asset($webSetting?->logo ?: 'images/logo.webp') }}"
                                         alt="{{ $webSetting?->site_name ?: 'Max Cure Hospital' }}"
                                         class="auth-logo mb-3">
                                    <h2 class="auth-side-title mb-2">
                                        Join {{ $webSetting?->site_name ?: 'Max Cure Hospital' }}
                                    </h2>
                                    <p class="auth-side-text mb-0">
                                        Create your free account in seconds to stay connected with our doctors, pharmacy, and healthcare community.
                                    </p>
                                </div>

                                <div class="d-flex flex-column gap-2">
                                    <div class="auth-feature">
                                        <i class="fa fa-user-shield"></i>
                                        <span>Secure Patient Account</span>
                                    </div>
                                    <div class="auth-feature">
                                        <i class="fa fa-capsules"></i>
                                        <span>Browse Available Medicines</span>
                                    </div>
                                    <div class="auth-feature">
                                        <i class="fa fa-comments"></i>
                                        <span>Comment &amp; Reply on Blogs</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Form Panel -->
                            <div class="col-lg-7 auth-form-panel">
                                <div class="mb-4">
                                    <h3 class="auth-heading mb-1">Create Account</h3>
                                    <p class="text-muted small mb-0">Fill in your details below to register.</p>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger py-2 small rounded-3">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('register.submit') }}" id="frontendRegisterForm">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="reg_name" class="form-label fw-semibold small text-dark">Full Name</label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                                            <input type="text"
                                                   id="reg_name"
                                                   name="name"
                                                   value="{{ old('name') }}"
                                                   class="form-control"
                                                   placeholder="Enter your full name"
                                                   required
                                                   autofocus>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="reg_email" class="form-label fw-semibold small text-dark">Email Address</label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                            <input type="email"
                                                   id="reg_email"
                                                   name="email"
                                                   value="{{ old('email') }}"
                                                   class="form-control"
                                                   placeholder="Enter your email"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="reg_password" class="form-label fw-semibold small text-dark">Password</label>
                                            <div class="input-group auth-input-group">
                                                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                                <input type="password"
                                                       id="reg_password"
                                                       name="password"
                                                       class="form-control auth-pass-field"
                                                       placeholder="Password"
                                                       required>
                                                <button type="button" class="btn auth-toggle-pass toggle-reg-pass" data-target="reg_password" aria-label="Toggle password">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="reg_password_confirm" class="form-label fw-semibold small text-dark">Confirm Password</label>
                                            <div class="input-group auth-input-group">
                                                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                                <input type="password"
                                                       id="reg_password_confirm"
                                                       name="password_confirmation"
                                                       class="form-control auth-pass-field"
                                                       placeholder="Confirm"
                                                       required>
                                                <button type="button" class="btn auth-toggle-pass toggle-reg-pass" data-target="reg_password_confirm" aria-label="Toggle confirm password">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" id="frontendRegisterBtn" class="btn btn-primary w-100 auth-submit-btn">
                                        <span id="frontendRegisterText">
                                            <i class="fa fa-user-plus me-2"></i>Register
                                        </span>
                                        <span id="frontendRegisterSpinner" class="d-none">
                                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Registering...
                                        </span>
                                    </button>
                                </form>

                                <p class="text-center mt-4 mb-0 small text-muted">
                                    Already have an account?
                                    <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Login here</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-reg-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-target'));
            var icon = btn.querySelector('i');
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.className = 'fa fa-eye-slash';
            } else {
                input.type = 'password';
                if (icon) icon.className = 'fa fa-eye';
            }
        });
    });

    document.getElementById('frontendRegisterForm')?.addEventListener('submit', function () {
        var btn = document.getElementById('frontendRegisterBtn');
        btn.disabled = true;
        document.getElementById('frontendRegisterText').classList.add('d-none');
        document.getElementById('frontendRegisterSpinner').classList.remove('d-none');
    });
</script>
@endpush
