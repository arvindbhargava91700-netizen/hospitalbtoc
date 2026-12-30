<!-- App header starts -->
<div class="app-header d-flex align-items-center">
  <button type="button" class="toggle-sidebar d-lg-none me-2">
    <i class="ri-menu-line"></i>
  </button>
  <!-- Search container starts -->
  <div class="search-container d-sm-block d-none">
    <form method="GET" action="{{ route('backoffice.doctors.index') }}">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search doctor list...">
      <i class="ri-search-line"></i>
    </form>
  </div>
  <!-- Search container ends -->

  <!-- App header actions starts -->
  <div class="header-actions ms-auto">
    <div class="dropdown ms-2">
      <a id="userSettings" class="dropdown-toggle d-flex align-items-center text-decoration-none" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        @if (auth('admin')->user()?->photo)
          <img src="{{ asset(auth('admin')->user()->photo) }}" alt="{{ auth('admin')->user()->name }}" class="rounded-circle" style="width: 36px; height: 36px; object-fit: cover;">
        @else
          <div class="avatar-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-weight: 700;">
            {{ strtoupper(substr(auth('admin')->user()->name ?? 'A', 0, 1)) }}
          </div>
        @endif
        <span class="ms-2 d-none d-md-inline fw-semibold text-dark">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
      </a>
      <div class="dropdown-menu dropdown-menu-end shadow-lg">
        <div class="px-3 py-2">
          <h6 class="mb-0">{{ auth('admin')->user()->name ?? 'Admin' }}</h6>
          <p class="m-0 small text-muted">{{ auth('admin')->user()->email ?? '' }}</p>
        </div>
        <div class="dropdown-divider"></div>
        <a href="{{ route('backoffice.profile') }}" class="dropdown-item">
          <i class="ri-user-settings-line me-2"></i>Profile
        </a>
        <div class="dropdown-divider"></div>
        <div class="mx-3 my-2 d-grid">
          <form method="POST" action="{{ route('backoffice.logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- App header actions ends -->
</div>
<!-- App header ends -->
