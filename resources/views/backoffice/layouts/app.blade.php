<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Backoffice - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))</title>
  <link rel="shortcut icon" href="{{ asset($webSetting?->favicon ?: 'images/favicon.ico') }}">

  <!-- CSS Files -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css">
  <link rel="stylesheet" href="{{ asset('clinix/css/main.min.css') }}">
  <link rel="stylesheet" href="{{ asset('clinix/vendor/overlay-scroll/OverlayScrollbars.min.css') }}">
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
    #sidebar .sidebarMenuScroll::-webkit-scrollbar {
      width: 5px;
    }
    #sidebar .sidebarMenuScroll::-webkit-scrollbar-track {
      background: transparent;
    }
    #sidebar .sidebarMenuScroll::-webkit-scrollbar-thumb {
      background-color: rgba(15, 118, 110, 0.35);
      border-radius: 10px;
    }
    #sidebar .sidebarMenuScroll::-webkit-scrollbar-thumb:hover {
      background-color: rgba(15, 118, 110, 0.6);
    }
  </style>
  @stack('styles')
</head>

<body>
  <!-- Loading starts -->
  <div id="loading-wrapper">
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
    <div class="spin-wrapper"><div class="circle"></div><div class="circle"></div></div>
  </div>
  <!-- Loading ends -->

  <!-- Page wrapper starts -->
  <div class="page-wrapper">
    <!-- Main container starts -->
    <div class="main-container">
      @include('backoffice.partials.sidebar')

      <!-- App container starts -->
      <div class="app-container">
        @include('backoffice.partials.topbar')

        <!-- App hero header starts -->
        <div class="app-hero-header d-flex align-items-center justify-content-between">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
              <a href="{{ route('backoffice.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
              @yield('breadcrumb', ucwords(str_replace(['backoffice.', '.', '-', '_'], ['', ' / ', ' ', ' '], request()->route()?->getName() ?? 'Dashboard')))
            </li>
          </ol>
          <div class="ms-auto d-lg-flex d-none flex-row">
            <div class="d-flex flex-row gap-2 day-selection align-items-center">
              <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-primary">
                <i class="ri-external-link-line me-1"></i> View Website
              </a>
              <span class="btn btn-sm btn-light border">
                <i class="ri-calendar-2-line me-1"></i> {{ now()->format('d M Y') }}
              </span>
            </div>
          </div>
        </div>
        <!-- App hero header ends -->

        <!-- App body starts -->
        <div class="app-body">
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="ri-checkbox-circle-line me-1"></i> {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
          @yield('content')
        </div>
        <!-- App body ends -->

        @include('backoffice.partials.footer')
      </div>
      <!-- App container ends -->
    </div>
    <!-- Main container ends -->
  </div>
  <!-- Page wrapper ends -->

  <!-- JavaScript Files -->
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

      document.querySelectorAll('.sidebar-menu .treeview > a').forEach(function (link) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          var parent = this.parentElement;
          parent?.classList.toggle('active');
        });
      });

      document.querySelectorAll('.pharmacy-copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var url = btn.getAttribute('data-copy-url');
          if (!url) return;
          fetch(url, { credentials: 'same-origin' })
            .then(function (r) { return r.text(); })
            .then(function (text) {
              if (navigator.clipboard && navigator.clipboard.writeText) {
                return navigator.clipboard.writeText(text);
              }
              var ta = document.createElement('textarea');
              ta.value = text;
              document.body.appendChild(ta);
              ta.select();
              document.execCommand('copy');
              document.body.removeChild(ta);
            })
            .then(function () {
              var icon = btn.querySelector('i');
              if (icon) {
                icon.className = 'ri-check-line text-success';
                setTimeout(function () { icon.className = 'ri-file-copy-line'; }, 1500);
              }
            })
            .catch(function () {
              alert('Unable to copy data to clipboard.');
            });
        });
      });
    })();

    window.addEventListener('load', function () {
      var loader = document.getElementById('loading-wrapper');
      if (loader) {
        loader.style.transition = 'opacity 0.3s ease';
        loader.style.opacity = '0';
        setTimeout(function () { loader.style.display = 'none'; }, 300);
      }
    });
  </script>
  @stack('scripts')
</body>

</html>
