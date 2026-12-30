@extends('layouts.app')

@section('title', 'Login - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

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
                                        Welcome to {{ $webSetting?->site_name ?: 'Max Cure Hospital' }}
                                    </h2>
                                    <p class="auth-side-text mb-0">
                                        Sign in to access your patient account, stay updated with our healthcare blog, and connect with our team.
                                    </p>
                                </div>

                                <div class="d-flex flex-column gap-2">
                                    <div class="auth-feature">
                                        <i class="fa fa-calendar-check"></i>
                                        <span>Easy Online Appointments</span>
                                    </div>
                                    <div class="auth-feature">
                                        <i class="fa fa-capsules"></i>
                                        <span>In-House Genuine Pharmacy</span>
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
                                    <h3 class="auth-heading mb-1">Welcome Back</h3>
                                    <p class="text-muted small mb-0">Enter your credentials to log in to your account.</p>
                                </div>

                                @if (session('success'))
                                    <div class="alert alert-success py-2 small rounded-3">
                                        <i class="fa fa-check-circle me-1"></i>{{ session('success') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger py-2 small rounded-3">
                                        <i class="fa fa-exclamation-circle me-1"></i>{{ $errors->first() }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login.submit') }}" id="frontendLoginForm">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="login_email" class="form-label fw-semibold small text-dark">Email Address</label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                            <input type="email"
                                                   id="login_email"
                                                   name="email"
                                                   value="{{ old('email') }}"
                                                   class="form-control"
                                                   placeholder="Enter your email"
                                                   required
                                                   autofocus>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="login_password" class="form-label fw-semibold small text-dark">Password</label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                            <input type="password"
                                                   id="login_password"
                                                   name="password"
                                                   class="form-control auth-pass-field"
                                                   placeholder="Enter your password"
                                                   required>
                                            <button type="button" id="toggleLoginPass" class="btn auth-toggle-pass" aria-label="Toggle password visibility">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="form-check mb-0">
                                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                            <label class="form-check-label small text-muted" for="remember">Remember me</label>
                                        </div>
                                    </div>

                                    <button type="submit" id="frontendLoginBtn" class="btn btn-primary w-100 auth-submit-btn">
                                        <span id="frontendLoginText">
                                            <i class="fa fa-sign-in-alt me-2"></i>Login
                                        </span>
                                        <span id="frontendLoginSpinner" class="d-none">
                                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Logging in...
                                        </span>
                                    </button>
                                </form>

                                <p class="text-center mt-4 mb-0 small text-muted">
                                    Don't have an account?
                                    <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Register here</a>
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
    document.getElementById('toggleLoginPass')?.addEventListener('click', function () {
        var input = document.getElementById('login_password');
        var icon = this.querySelector('i');
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.className = 'fa fa-eye-slash';
        } else {
            input.type = 'password';
            if (icon) icon.className = 'fa fa-eye';
        }
    });

    document.getElementById('frontendLoginForm')?.addEventListener('submit', function () {
        var btn = document.getElementById('frontendLoginBtn');
        btn.disabled = true;
        document.getElementById('frontendLoginText').classList.add('d-none');
        document.getElementById('frontendLoginSpinner').classList.remove('d-none');
    });
</script>
@endpush
