    <!-- Topbar Start -->
    <div class="container-fluid py-2 border-bottom d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-decoration-none text-body pe-3" href="tel:{{ $webSetting?->phone ?: '9305196507' }}"><i class="bi bi-telephone me-2"></i>{{ $webSetting?->phone ?: '9305196507' }}</a>
                        <span class="text-body">|</span>
                        <a class="text-decoration-none text-body px-3" href="mailto:{{ $webSetting?->email ?: 'support@maxcurehospital.com' }}"><i class="bi bi-envelope me-2"></i>{{ $webSetting?->email ?: 'support@maxcurehospital.com' }}</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center">
                        <span class="text-body small"><i class="bi bi-geo-alt me-1"></i>{{ $webSetting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid sticky-top bg-white shadow-sm">
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0">
                <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center">
                    <img src="{{ asset($webSetting?->logo ?: 'images/logo.webp') }}" alt="{{ $webSetting?->site_name ?: 'Max Cure Hospital' }}" style="height: 52px; width: auto; border-radius: 6px; object-fit: contain;" class="me-2">
                    <span class="h1 m-0 text-uppercase text-primary" style="font-size: 1.4rem;">{{ $webSetting?->site_name ?: 'Max Cure Hospital' }}</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('about') }}" class="nav-item nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                        <a href="{{ route('department') }}" class="nav-item nav-link {{ request()->routeIs('department*') ? 'active' : '' }}">Departments</a>
                        <a href="{{ route('pharmacy') }}" class="nav-item nav-link {{ request()->routeIs('pharmacy') ? 'active' : '' }}">Pharmacy</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('doctor*', 'appointment') ? 'active' : '' }}" data-bs-toggle="dropdown">Doctors</a>
                            <div class="dropdown-menu m-0">
                                <a href="{{ route('doctor') }}" class="dropdown-item">Our Doctors</a>
                                <a href="{{ route('appointment') }}" class="dropdown-item">Appointment</a>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('service', 'blog*') ? 'active' : '' }}" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="{{ route('service') }}" class="dropdown-item">Services</a>
                                <a href="{{ route('blog') }}" class="dropdown-item">Blog</a>
                            </div>
                        </div>
                        <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                        @auth
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle text-primary" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="nav-item nav-link {{ request()->routeIs('login', 'register') ? 'active' : '' }}">Login</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->
