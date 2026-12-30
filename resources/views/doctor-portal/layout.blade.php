<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Doctor Portal - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))</title>
  <link rel="shortcut icon" href="{{ asset($webSetting?->favicon ?: 'images/favicon.ico') }}">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css">
  <link rel="stylesheet" href="{{ asset('clinix/css/main.min.css') }}">
  <style>
    .page-wrapper.pinned:not(.sidebar-hovered) .app-brand span,
    .page-wrapper.pinned:not(.sidebar-hovered) .pin-sidebar {
      display: none !important;
    }
    .breadcrumb .breadcrumb-item + .breadcrumb-item::before {
      content: "/" !important;
    }
    nav[aria-label="Pagination Navigation"] p.small.text-muted {
      display: none !important;
    }
    #sidebar.sidebar-wrapper {
      display: flex;
      flex-direction: column;
      height: 100vh;
      max-height: 100vh;
      overflow: hidden;
    }
    #sidebar .app-brand,
    #sidebar .sidebar-profile {
      flex-shrink: 0;
    }
    #sidebar .sidebarMenuScroll {
      flex: 1 1 auto;
      min-height: 0;
      height: auto !important;
      overflow-y: auto !important;
      overflow-x: hidden;
      padding-bottom: 24px;
      scrollbar-width: thin;
      scrollbar-color: rgba(15, 118, 110, 0.35) transparent;
    }
  </style>
  @stack('styles')
</head>

<body>
  @php $authDoctor = auth('doctor')->user(); @endphp
  <div class="page-wrapper">
    <div class="main-container">
      <!-- Sidebar -->
      <nav id="sidebar" class="sidebar-wrapper">
        <div class="app-brand px-3 py-2 d-flex align-items-center justify-content-between">
          <a href="{{ route('doctor_portal.dashboard') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset($webSetting?->logo ?: 'images/logo.webp') }}" class="logo" alt="{{ $webSetting?->site_name ?? 'Max Cure Hospital' }}" style="height: 36px; width: auto; border-radius: 6px; object-fit: contain;">
            <span class="ms-2 fw-bold text-dark" style="font-size: 1rem;">{{ $webSetting?->site_name ?? 'Max Cure' }}</span>
          </a>
          <button type="button" class="pin-sidebar btn btn-sm btn-light border">
            <i class="ri-menu-line"></i>
          </button>
        </div>

        <div class="sidebar-profile text-center py-3 px-2 border-bottom">
          @if ($authDoctor?->photo)
            <img src="{{ asset($authDoctor->photo) }}" alt="{{ $authDoctor->name }}" class="mx-auto mb-2 rounded-circle" style="width: 56px; height: 56px; object-fit: cover; object-position: top center;">
          @else
            <div class="mx-auto mb-2 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.4rem; font-weight: 700;">
              {{ strtoupper(substr($authDoctor->name ?? 'D', 0, 1)) }}
            </div>
          @endif
          <h6 class="mb-0 fw-semibold text-dark">{{ $authDoctor->name ?? 'Doctor' }}</h6>
          <p class="m-0 small text-muted">{{ $authDoctor->department ?? 'Specialist' }}</p>
        </div>

        <div class="sidebarMenuScroll">
          <ul class="sidebar-menu">
            <li class="{{ request()->routeIs('doctor_portal.dashboard') ? 'active current-page' : '' }}">
              <a href="{{ route('doctor_portal.dashboard') }}">
                <i class="ri-home-6-line"></i>
                <span class="menu-text">Dashboard</span>
              </a>
            </li>
            <li class="{{ request()->routeIs('doctor_portal.appointments*') ? 'active current-page' : '' }}">
              <a href="{{ route('doctor_portal.appointments') }}">
                <i class="ri-calendar-check-line"></i>
                <span class="menu-text">My Appointments</span>
              </a>
            </li>
            <li class="{{ request()->routeIs('doctor_portal.profile*') ? 'active current-page' : '' }}">
              <a href="{{ route('doctor_portal.profile') }}">
                <i class="ri-user-settings-line"></i>
                <span class="menu-text">My Profile</span>
              </a>
            </li>
            <li>
              <a href="#" onclick="event.preventDefault(); document.getElementById('doctorLogoutForm').submit();">
                <i class="ri-logout-box-r-line"></i>
                <span class="menu-text">Logout</span>
              </a>
              <form id="doctorLogoutForm" method="POST" action="{{ route('doctor_portal.logout') }}" class="d-none">
                @csrf
              </form>
            </li>
          </ul>
        </div>
      </nav>

      <!-- App container -->
      <div class="app-container">
        <!-- Header -->
        <div class="app-header d-flex align-items-center">
          <div class="d-flex">
            <button type="button" class="toggle-sidebar btn btn-sm btn-light border me-2 d-lg-none">
              <i class="ri-menu-line"></i>
            </button>
          </div>
          <div class="header-actions ms-auto d-flex align-items-center">
            <div class="dropdown">
              <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                @if ($authDoctor?->photo)
                  <img src="{{ asset($authDoctor->photo) }}" alt="{{ $authDoctor->name }}" class="rounded-circle me-2" style="width: 34px; height: 34px; object-fit: cover; object-position: top center;">
                @else
                  <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px; font-weight: 700;">
                    {{ strtoupper(substr($authDoctor->name ?? 'D', 0, 1)) }}
                  </div>
                @endif
                <span class="fw-semibold text-dark d-none d-sm-inline">{{ $authDoctor->name ?? 'Doctor' }}</span>
              </a>
              <div class="dropdown-menu dropdown-menu-end shadow-sm p-2">
                <div class="px-2 py-1 border-bottom mb-2">
                  <div class="fw-semibold small text-dark">{{ $authDoctor->name }}</div>
                  <div class="text-muted" style="font-size: 0.75rem;">{{ $authDoctor->email }}</div>
                </div>
                <a href="{{ route('doctor_portal.profile') }}" class="dropdown-item rounded mb-1 small">
                  <i class="ri-user-settings-line me-1"></i> Edit Profile
                </a>
                <form method="POST" action="{{ route('doctor_portal.logout') }}" class="m-0">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-sm w-100">Logout</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Hero breadcrumb header -->
        <div class="app-hero-header d-flex align-items-center justify-content-between">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
              <a href="{{ route('doctor_portal.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
              @yield('breadcrumb', 'Dashboard')
            </li>
          </ol>
          <div class="ms-auto d-lg-flex d-none flex-row">
            <div class="d-flex flex-row gap-2 align-items-center">
              <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-primary">
                <i class="ri-external-link-line me-1"></i> View Website
              </a>
              <span class="btn btn-sm btn-light border">
                <i class="ri-calendar-2-line me-1"></i> {{ now()->format('d M Y') }}
              </span>
            </div>
          </div>
        </div>

        <!-- App body -->
        <div class="app-body">
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="ri-checkbox-circle-line me-1"></i> {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
          @yield('content')
        </div>

        <!-- Footer -->
        <div class="app-footer">
          <span class="small">&copy; {{ date('Y') }} {{ $webSetting?->site_name ?? 'Max Cure Hospital' }} &mdash; Doctor Portal</span>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      var pageWrapper = document.querySelector('.page-wrapper');
      var sidebar = document.getElementById('sidebar');
      document.querySelectorAll('.pin-sidebar').forEach(function (btn) {
        btn.addEventListener('click', function () {
          pageWrapper?.classList.toggle('pinned');
          pageWrapper?.classList.remove('sidebar-hovered');
          sidebar?.classList.remove('sidebar-hovered');
        });
      });
      document.querySelectorAll('.toggle-sidebar').forEach(function (btn) {
        btn.addEventListener('click', function () {
          pageWrapper?.classList.toggle('toggled');
        });
      });
      sidebar?.addEventListener('mouseenter', function () {
        if (pageWrapper?.classList.contains('pinned')) {
          pageWrapper.classList.add('sidebar-hovered');
          sidebar.classList.add('sidebar-hovered');
        }
      });
      sidebar?.addEventListener('mouseleave', function () {
        pageWrapper?.classList.remove('sidebar-hovered');
        sidebar.classList.remove('sidebar-hovered');
      });
    })();
  </script>
  @stack('scripts')
</body>

</html>
