@extends('layouts.app')

@section('title', 'Pharmacy - ' . ($webSetting?->site_name ?: 'Max Cure Hospital'))

@section('content')
  <div class="pharmacy-page-wrap">
    <!-- Hero Banner Start -->
    <div class="container-fluid pharmacy-hero py-5 mb-5">
      <div class="container py-3 text-center text-white">
        <h5 class="d-inline-block text-white text-uppercase border-bottom border-5 mb-3">In-House Pharmacy</h5>
        <h1 class="display-5 text-white fw-bold mb-2">Available Medicines</h1>
        <p class="mb-0 pharmacy-hero-subtitle">Browse our stocked, genuine medicines available at {{ $webSetting?->site_name ?: 'Max Cure Hospital' }}.</p>
      </div>
    </div>
    <!-- Hero Banner End -->

    <!-- Pharmacy Listing Start -->
    <div class="container pb-5">
      <!-- Search & Category Filter -->
      <div class="card pharmacy-filter-card mb-4">
        <div class="card-body p-3 p-md-4">
          <form method="GET" action="{{ route('pharmacy') }}" class="row g-2 align-items-center mb-3">
            <div class="col-md-6 col-lg-5">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-primary"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control border-start-0"
                       placeholder="Search medicine name, company, composition...">
              </div>
            </div>
            <div class="col-md-4 col-lg-4">
              <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2 col-lg-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
              @if ($search !== '' || $categoryId)
                <a href="{{ route('pharmacy') }}" class="btn btn-outline-secondary">Reset</a>
              @endif
            </div>
          </form>

          @if ($categories->isNotEmpty())
            <div class="d-flex flex-wrap gap-2">
              <a href="{{ route('pharmacy', $search !== '' ? ['search' => $search] : []) }}"
                 class="btn pharmacy-cat-pill {{ ! $categoryId ? 'pharmacy-cat-pill-active' : 'btn-light border' }}">
                All
              </a>
              @foreach ($categories as $cat)
                <a href="{{ route('pharmacy', array_filter(['category' => $cat->id, 'search' => $search !== '' ? $search : null])) }}"
                   class="btn pharmacy-cat-pill {{ (string) $categoryId === (string) $cat->id ? 'pharmacy-cat-pill-active' : 'btn-light border' }}">
                  {{ $cat->name }}
                </a>
              @endforeach
            </div>
          @endif
        </div>
      </div>

      <!-- Results Count -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0 text-muted small">
          Showing <strong>{{ $medicines->firstItem() ?? 0 }}</strong> to <strong>{{ $medicines->lastItem() ?? 0 }}</strong> of <strong>{{ $medicines->total() }}</strong> available medicines
        </p>
      </div>

      <!-- Medicines Grid -->
      <div class="row g-4">
        @forelse ($medicines as $medicine)
          @php
            $detailUrl = route('pharmacy.detail', \Illuminate\Support\Facades\Crypt::encryptString($medicine->id));
          @endphp
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 pharmacy-card">
              <a href="{{ $detailUrl }}" class="pharmacy-card-img-wrap text-decoration-none">
                @if ($medicine->photo)
                  <img src="{{ asset($medicine->photo) }}" alt="{{ $medicine->name }}">
                @else
                  <i class="fa fa-capsules pharmacy-card-placeholder"></i>
                @endif
                <span class="pharmacy-stock-badge">
                  <i class="fa fa-check-circle me-1"></i>In Stock ({{ $medicine->available_qty }})
                </span>
              </a>

              <div class="card-body d-flex flex-column p-3">
                @if ($medicine->category?->name)
                  <div class="mb-2">
                    <span class="pharmacy-cat-badge">{{ $medicine->category->name }}</span>
                  </div>
                @endif

                <h5 class="card-title fw-bold mb-1">
                  <a href="{{ $detailUrl }}" class="pharmacy-card-title-link">{{ $medicine->name }}</a>
                </h5>
                <p class="pharmacy-company mb-2">{{ $medicine->company }}</p>

                <div class="pharmacy-meta-label mb-1">
                  <strong>Composition:</strong> {{ $medicine->composition }}
                </div>
                <div class="pharmacy-meta-label mb-1">
                  <strong>Group:</strong> {{ $medicine->group }}
                </div>
                <div class="pharmacy-meta-label mb-3">
                  <strong>Packing:</strong> {{ $medicine->unit_packing }} ({{ $medicine->unit }})
                </div>

                @if ($medicine->note)
                  <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($medicine->note, 70) }}</p>
                @endif

                <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                  <div>
                    @if ($medicine->latestPurchaseItem)
                      <span class="pharmacy-price">₹{{ number_format((float) $medicine->latestPurchaseItem->sale_price, 2) }}</span>
                      @if ((float) $medicine->latestPurchaseItem->mrp > (float) $medicine->latestPurchaseItem->sale_price)
                        <small class="text-muted text-decoration-line-through ms-1">₹{{ number_format((float) $medicine->latestPurchaseItem->mrp, 2) }}</small>
                      @endif
                    @else
                      <span class="small text-muted">Price on request</span>
                    @endif
                  </div>
                  <a href="{{ $detailUrl }}" class="btn btn-sm btn-outline-primary pharmacy-view-btn">
                    View <i class="fa fa-arrow-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="text-center py-5 pharmacy-empty-card">
              <i class="fa fa-prescription-bottle-alt fa-3x pharmacy-empty-icon mb-3"></i>
              <h5 class="text-dark mb-1">No available medicines found</h5>
              <p class="text-muted small mb-3">Try clearing your search or selecting a different category.</p>
              <a href="{{ route('pharmacy') }}" class="btn btn-primary btn-sm px-4">View All Medicines</a>
            </div>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      @if ($medicines->hasPages())
        <div class="d-flex justify-content-center mt-5">
          {{ $medicines->links('pagination::bootstrap-5') }}
        </div>
      @endif

      <!-- Contact Strip -->
      <div class="card pharmacy-cta-card mt-5">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div>
            <h5 class="fw-bold text-white mb-1">Need a specific medicine or prescription?</h5>
            <p class="pharmacy-hero-subtitle small mb-0">Call our in-house pharmacy desk at {{ $webSetting?->phone ?: '9305196507' }} or visit us directly.</p>
          </div>
          <div class="d-flex gap-2">
            <a href="tel:{{ $webSetting?->phone ?: '9305196507' }}" class="btn pharmacy-cta-btn px-4">
              <i class="fa fa-phone-alt me-2"></i>Call Now
            </a>
            <a href="{{ route('contact') }}" class="btn pharmacy-cta-btn-outline px-4">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Pharmacy Listing End -->
  </div>
@endsection
