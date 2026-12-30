@php
  $authAdmin = auth('admin')->user();
  $can = fn (string $slug) => $authAdmin?->hasPermission($slug) ?? false;
  $canAny = fn (array $slugs) => $authAdmin?->hasAnyPermission($slugs) ?? false;

  $showCms = $canAny(['cms.sliders', 'cms.about', 'cms.blogs', 'cms.vision', 'cms.testimonials', 'cms.social']);
  $showSettings = $canAny(['settings.web', 'settings.color', 'settings.seo', 'settings.notifications', 'settings.pharmacy', 'settings.qr']);
  $showPharmacy = $canAny(['pharmacy.bills', 'pharmacy.medicines', 'pharmacy.purchases']);
  $pharmacyRoute = $can('pharmacy.bills')
      ? route('backoffice.pharmacy.index')
      : ($can('pharmacy.medicines') ? route('backoffice.pharmacy.medicines') : route('backoffice.pharmacy.purchases'));
@endphp

<!-- Sidebar wrapper starts -->
<nav id="sidebar" class="sidebar-wrapper">
  <!-- App brand starts -->
  <div class="app-brand px-3 py-2 d-flex align-items-center justify-content-between">
    <a href="{{ $can('dashboard.view') ? route('backoffice.dashboard') : route('backoffice.profile') }}" class="d-flex align-items-center text-decoration-none">
      <img src="{{ asset($webSetting?->logo ?: 'images/logo.webp') }}" class="logo" alt="{{ $webSetting?->site_name ?? 'Max Cure Hospital' }}" style="height: 36px; width: auto; border-radius: 6px; object-fit: contain;">
      <span class="ms-2 fw-bold text-dark" style="font-size: 1rem;">{{ $webSetting?->site_name ?? 'Max Cure' }}</span>
    </a>
    <button type="button" class="pin-sidebar btn btn-sm btn-light border">
      <i class="ri-menu-line"></i>
    </button>
  </div>
  <!-- App brand ends -->

  <!-- Sidebar profile starts -->
  <div class="sidebar-profile text-center py-3 px-2 border-bottom">
    @if ($authAdmin?->photo)
      <img src="{{ asset($authAdmin->photo) }}" alt="{{ $authAdmin->name }}" class="mx-auto mb-2 rounded-circle" style="width: 56px; height: 56px; object-fit: cover;">
    @else
      <div class="mx-auto mb-2 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.4rem; font-weight: 700;">
        {{ strtoupper(substr($authAdmin->name ?? 'A', 0, 1)) }}
      </div>
    @endif
    <h6 class="mb-0 fw-semibold text-dark">{{ $authAdmin->name ?? 'Max Cure Admin' }}</h6>
    <p class="m-0 small text-muted">{{ $authAdmin->designation ?? 'Admin' }}</p>
  </div>
  <!-- Sidebar profile ends -->

  <!-- Sidebar menu starts -->
  <div class="sidebarMenuScroll">
    <ul class="sidebar-menu">
      @if ($can('dashboard.view'))
        <li class="{{ request()->routeIs('backoffice.dashboard') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.dashboard') }}">
            <i class="ri-home-6-line"></i>
            <span class="menu-text">Dashboard</span>
          </a>
        </li>
      @endif

      @if ($canAny(['doctors.view', 'doctors.create', 'doctors.edit', 'doctors.delete']))
        <li class="{{ request()->routeIs('backoffice.doctors.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.doctors.index') }}">
            <i class="ri-stethoscope-line"></i>
            <span class="menu-text">Doctors</span>
          </a>
        </li>
      @endif

      @if ($canAny(['departments.view', 'departments.manage']))
        <li class="{{ request()->routeIs('backoffice.departments.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.departments.index') }}">
            <i class="ri-building-2-line"></i>
            <span class="menu-text">Departments</span>
          </a>
        </li>
      @endif

      @if ($canAny(['services.view', 'services.manage']))
        <li class="{{ request()->routeIs('backoffice.services.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.services.index') }}">
            <i class="ri-heart-pulse-line"></i>
            <span class="menu-text">Services</span>
          </a>
        </li>
      @endif

      @if ($canAny(['appointments.view', 'appointments.create', 'appointments.status', 'appointments.delete']))
        <li class="{{ request()->routeIs('backoffice.appointments.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.appointments.index') }}">
            <i class="ri-calendar-check-line"></i>
            <span class="menu-text">Appointments</span>
          </a>
        </li>
      @endif

      @if ($canAny(['patients.view', 'patients.manage']))
        <li class="{{ request()->routeIs('backoffice.patients.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.patients.index') }}">
            <i class="ri-user-heart-line"></i>
            <span class="menu-text">Patients</span>
          </a>
        </li>
      @endif

      @if ($canAny(['contacts.view', 'contacts.delete']))
        <li class="{{ request()->routeIs('backoffice.contacts.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.contacts.index') }}">
            <i class="ri-mail-unread-line"></i>
            <span class="menu-text">Contacts</span>
          </a>
        </li>
      @endif

      @if ($showPharmacy)
        <li class="{{ request()->routeIs('backoffice.pharmacy.*') ? 'active current-page' : '' }}">
          <a href="{{ $pharmacyRoute }}">
            <i class="ri-capsule-line"></i>
            <span class="menu-text">Pharmacy</span>
          </a>
        </li>
      @endif

      @if ($showCms)
        <li class="treeview {{ request()->routeIs('backoffice.cms.*') ? 'active current-page' : '' }}">
          <a href="#!">
            <i class="ri-layout-masonry-line"></i>
            <span class="menu-text">CMS Management</span>
          </a>
          <ul class="treeview-menu">
            @if ($can('cms.sliders'))
              <li>
                <a href="{{ route('backoffice.cms.sliders.index') }}" class="{{ request()->routeIs('backoffice.cms.sliders.*') ? 'active-sub' : '' }}">Slider</a>
              </li>
            @endif
            @if ($can('cms.about'))
              <li>
                <a href="{{ route('backoffice.cms.about') }}" class="{{ request()->routeIs('backoffice.cms.about') ? 'active-sub' : '' }}">About</a>
              </li>
            @endif
            @if ($can('cms.blogs'))
              <li>
                <a href="{{ route('backoffice.cms.blogs.index') }}" class="{{ request()->routeIs('backoffice.cms.blogs.*') ? 'active-sub' : '' }}">Blogs</a>
              </li>
            @endif
            @if ($can('cms.vision'))
              <li>
                <a href="{{ route('backoffice.cms.vision_scope') }}" class="{{ request()->routeIs('backoffice.cms.vision_scope') ? 'active-sub' : '' }}">Mission &amp; Vision</a>
              </li>
            @endif
            @if ($can('cms.testimonials'))
              <li>
                <a href="{{ route('backoffice.cms.testimonials.index') }}" class="{{ request()->routeIs('backoffice.cms.testimonials.*') ? 'active-sub' : '' }}">Testimonial</a>
              </li>
            @endif
            @if ($can('cms.social'))
              <li>
                <a href="{{ route('backoffice.cms.social_media') }}" class="{{ request()->routeIs('backoffice.cms.social_media') ? 'active-sub' : '' }}">Social Media</a>
              </li>
            @endif
          </ul>
        </li>
      @endif

      @if ($showSettings)
        <li class="treeview {{ request()->routeIs('backoffice.settings.*') ? 'active current-page' : '' }}">
          <a href="#!">
            <i class="ri-settings-3-line"></i>
            <span class="menu-text">Settings</span>
          </a>
          <ul class="treeview-menu">
            @if ($can('settings.web'))
              <li>
                <a href="{{ route('backoffice.settings.web') }}" class="{{ request()->routeIs('backoffice.settings.web') ? 'active-sub' : '' }}">Web Setting</a>
              </li>
            @endif
            @if ($can('settings.color'))
              <li>
                <a href="{{ route('backoffice.settings.color') }}" class="{{ request()->routeIs('backoffice.settings.color') ? 'active-sub' : '' }}">Color Setting</a>
              </li>
            @endif
            @if ($can('settings.seo'))
              <li>
                <a href="{{ route('backoffice.settings.seo') }}" class="{{ request()->routeIs('backoffice.settings.seo') ? 'active-sub' : '' }}">SEO Setting</a>
              </li>
            @endif
            @if ($can('settings.notifications'))
              <li>
                <a href="{{ route('backoffice.settings.email') }}" class="{{ request()->routeIs('backoffice.settings.email*', 'backoffice.settings.whatsapp*') ? 'active-sub' : '' }}">Notification Setting</a>
              </li>
            @endif
            @if ($can('settings.pharmacy'))
              <li>
                <a href="{{ route('backoffice.settings.pharmacy') }}" class="{{ request()->routeIs('backoffice.settings.pharmacy*') ? 'active-sub' : '' }}">Pharmacy Setting</a>
              </li>
            @endif
            @if ($can('settings.qr'))
              <li>
                <a href="{{ route('backoffice.settings.qr') }}" class="{{ request()->routeIs('backoffice.settings.qr*') ? 'active-sub' : '' }}">QR Code Setting</a>
              </li>
            @endif
          </ul>
        </li>
      @endif

      @if ($can('staff.manage'))
        <li class="{{ request()->routeIs('backoffice.staff.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.staff.index') }}">
            <i class="ri-shield-user-line"></i>
            <span class="menu-text">Role &amp; Permission</span>
          </a>
        </li>
      @endif

      @if ($can('activity_logs.view'))
        <li class="{{ request()->routeIs('backoffice.activity_logs.*') ? 'active current-page' : '' }}">
          <a href="{{ route('backoffice.activity_logs.index') }}">
            <i class="ri-history-line"></i>
            <span class="menu-text">Activity Logs</span>
          </a>
        </li>
      @endif

      <li>
        <a href="#" onclick="event.preventDefault(); document.getElementById('backofficeLogoutForm').submit();">
          <i class="ri-logout-box-r-line"></i>
          <span class="menu-text">Logout</span>
        </a>
        <form id="backofficeLogoutForm" method="POST" action="{{ route('backoffice.logout') }}" class="d-none">
          @csrf
        </form>
      </li>
    </ul>
  </div>
  <!-- Sidebar menu ends -->
</nav>
<!-- Sidebar wrapper ends -->
