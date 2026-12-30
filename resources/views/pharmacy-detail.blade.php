@extends('layouts.app')

@section('title', $medicine->name . ' - Pharmacy - ' . ($webSetting?->site_name ?: 'Max Cure Hospital'))

@section('content')
  @php
    $latest = $medicine->latestPurchaseItem;
    $salePrice = $latest ? (float) $latest->sale_price : null;
    $mrp = $latest ? (float) $latest->mrp : null;
    $savings = ($salePrice !== null && $mrp !== null && $mrp > $salePrice) ? ($mrp - $salePrice) : 0;
    $discountPct = ($savings > 0 && $mrp > 0) ? round(($savings / $mrp) * 100) : 0;
  @endphp

  <!-- Top Gradient Breadcrumb Strip -->
  <div class="pdp-hero-strip">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb pdp-breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('pharmacy') }}">Pharmacy</a></li>
          @if ($medicine->category?->name)
            <li class="breadcrumb-item">
              <a href="{{ route('pharmacy', ['category' => $medicine->medicine_category_id]) }}">{{ $medicine->category->name }}</a>
            </li>
          @endif
          <li class="breadcrumb-item active" aria-current="page">{{ $medicine->name }}</li>
        </ol>
      </nav>
      <a href="{{ route('pharmacy') }}" class="pdp-hero-back">
        <i class="fa fa-arrow-left me-1"></i> Back to Pharmacy
      </a>
    </div>
  </div>

  <div class="pharmacy-page-wrap pb-5">
    <div class="container">
      <!-- Main Product Showcase Card -->
      <div class="pdp-card p-3 p-md-4 p-lg-5 mb-5">
        <div class="row g-4 g-lg-5 align-items-start">
          <!-- Left: Sticky Amazon / Myntra Style Zoom Gallery -->
          <div class="col-lg-5">
            <div class="pdp-gallery-sticky">
              <div class="pdp-gallery-wrap">
                @if ($medicine->photo)
                  <div class="pdp-zoom-stage" id="pdpZoomStage" data-bs-toggle="modal" data-bs-target="#pdpImageModal" role="button" title="Hover to zoom or click to enlarge">
                    @if ($discountPct > 0)
                      <span class="pdp-zoom-badge-top">{{ $discountPct }}% OFF</span>
                    @else
                      <span class="pdp-zoom-badge-top"><i class="fa fa-certificate me-1"></i>GENUINE</span>
                    @endif
                    <div class="pdp-zoom-lens" id="pdpZoomLens"></div>
                    <img src="{{ asset($medicine->photo) }}" alt="{{ $medicine->name }}" id="pdpZoomImage">
                    <span class="pharmacy-stock-badge">
                      <i class="fa fa-check-circle me-1"></i>{{ $medicine->available_qty > 0 ? 'In Stock' : 'Out of Stock' }}
                    </span>
                  </div>
                  <div class="pdp-zoom-result" id="pdpZoomResult"></div>
                  <div class="text-center pdp-zoom-hint mt-2">
                    <i class="fa fa-search-plus me-1"></i>Hover over image to zoom &middot; Click to enlarge
                  </div>
                @else
                  <div class="pdp-zoom-stage">
                    <span class="pdp-zoom-badge-top"><i class="fa fa-certificate me-1"></i>GENUINE</span>
                    <i class="fa fa-capsules pdp-placeholder-icon"></i>
                    <span class="pharmacy-stock-badge">
                      <i class="fa fa-check-circle me-1"></i>{{ $medicine->available_qty > 0 ? 'In Stock' : 'Out of Stock' }}
                    </span>
                  </div>
                @endif
              </div>

              <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                <span class="pdp-mini-pill"><i class="fa fa-shield-alt"></i>100% Authentic</span>
                <span class="pdp-mini-pill"><i class="fa fa-hospital-user"></i>Hospital Verified</span>
                <span class="pdp-mini-pill"><i class="fa fa-box-open"></i>{{ $medicine->unit_packing }}</span>
              </div>
            </div>
          </div>

          <!-- Right: Product Details -->
          <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
              @if ($medicine->category?->name)
                <span class="pharmacy-cat-badge">{{ $medicine->category->name }}</span>
              @endif
              <span class="badge {{ $medicine->available_qty > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-1">
                <i class="fa fa-check-circle me-1"></i>
                {{ $medicine->available_qty > 0 ? 'In Stock: ' . $medicine->available_qty . ' ' . $medicine->unit : 'Out of Stock' }}
              </span>
            </div>

            <h1 class="pdp-title mb-1">{{ $medicine->name }}</h1>
            <p class="pdp-brand mb-3">
              <i class="fa fa-industry me-1"></i>Manufactured by {{ $medicine->company }}
            </p>

            <!-- Elevated Price Card -->
            <div class="pdp-price-box mb-4">
              @if ($salePrice !== null)
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                  <span class="pdp-sale-price">₹{{ number_format($salePrice, 2) }}</span>
                  @if ($mrp !== null && $mrp > $salePrice)
                    <span class="pdp-mrp">MRP ₹{{ number_format($mrp, 2) }}</span>
                  @endif
                  @if ($discountPct > 0)
                    <span class="pdp-discount-badge">{{ $discountPct }}% OFF</span>
                    <span class="pdp-savings-chip">
                      <i class="fa fa-tag"></i>You save ₹{{ number_format($savings, 2) }}
                    </span>
                  @endif
                </div>
                <div class="pdp-verified-note">
                  <i class="fa fa-check-circle me-1"></i>Inclusive of all taxes
                  @if ($medicine->tax !== null)
                    &middot; GST/Tax: <strong>{{ number_format((float) $medicine->tax, 2) }}%</strong>
                  @endif
                  &middot; Ready for pickup at our pharmacy desk.
                </div>
              @else
                <div class="fw-bold text-dark fs-5">Price on Request</div>
                <div class="pdp-verified-note mt-1">
                  <i class="fa fa-phone-alt me-1"></i>Call our pharmacy desk for current pricing and availability.
                </div>
              @endif
            </div>

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
              <a href="tel:{{ $webSetting?->phone ?: '9305196507' }}" class="btn btn-primary pdp-action-btn">
                <i class="fa fa-phone-alt me-2"></i>Order / Call Pharmacy
              </a>
              <a href="{{ route('appointment') }}" class="btn btn-outline-primary pdp-action-btn">
                <i class="fa fa-calendar-check me-2"></i>Consult Doctor
              </a>
              <button type="button" id="pdpShareBtn" class="pdp-share-btn" title="Copy Medicine Link" aria-label="Share medicine link">
                <i class="fa fa-share-alt"></i>
              </button>
            </div>

            <!-- Interactive Details Tabs -->
            <ul class="nav nav-tabs pdp-tabs border-bottom mb-3" id="pdpTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview-pane" type="button" role="tab">
                  Overview
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs-pane" type="button" role="tab">
                  Specifications
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="safety-tab" data-bs-toggle="tab" data-bs-target="#safety-pane" type="button" role="tab">
                  Storage &amp; Safety
                </button>
              </li>
            </ul>

            <div class="tab-content mb-4" id="pdpTabsContent">
              <div class="tab-pane fade show active" id="overview-pane" role="tabpanel">
                <div class="pdp-tab-panel">
                  <div class="row g-2 g-md-3 mb-3">
                    <div class="col-sm-6">
                      <div class="pdp-spec-item">
                        <div class="pdp-spec-label">Composition</div>
                        <div class="pdp-spec-value">{{ $medicine->composition }}</div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="pdp-spec-item">
                        <div class="pdp-spec-label">Medicine Group</div>
                        <div class="pdp-spec-value">{{ $medicine->group }}</div>
                      </div>
                    </div>
                  </div>
                  @if ($medicine->note)
                    <h6 class="fw-bold text-dark mb-1">Description &amp; Usage Note</h6>
                    <p class="text-muted small mb-0">{{ $medicine->note }}</p>
                  @else
                    <p class="text-muted small mb-0">Always follow your doctor's prescribed dosage and instructions when using {{ $medicine->name }}.</p>
                  @endif
                </div>
              </div>

              <div class="tab-pane fade" id="specs-pane" role="tabpanel">
                <div class="pdp-tab-panel p-0 overflow-hidden">
                  <table class="table table-bordered pdp-spec-table mb-0">
                    <tbody>
                      <tr><th>Medicine Name</th><td>{{ $medicine->name }}</td></tr>
                      <tr><th>Category</th><td>{{ $medicine->category?->name ?? '—' }}</td></tr>
                      <tr><th>Company / Brand</th><td>{{ $medicine->company }}</td></tr>
                      <tr><th>Composition</th><td>{{ $medicine->composition }}</td></tr>
                      <tr><th>Group</th><td>{{ $medicine->group }}</td></tr>
                      <tr><th>Unit / Packing</th><td>{{ $medicine->unit_packing }} ({{ $medicine->unit }})</td></tr>
                      <tr><th>Available Stock</th><td class="text-success">{{ $medicine->available_qty }} {{ $medicine->unit }}</td></tr>
                      @if ($latest?->batch_no)
                        <tr><th>Latest Batch No</th><td>{{ $latest->batch_no }}</td></tr>
                      @endif
                      @if ($latest?->expiry_date)
                        <tr><th>Expiry Date</th><td>{{ $latest->expiry_date->format('M Y') }}</td></tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </div>

              <div class="tab-pane fade" id="safety-pane" role="tabpanel">
                <div class="pdp-tab-panel">
                  <ul class="pdp-info-list">
                    <li>Store in a cool, dry place away from direct sunlight and moisture.</li>
                    <li>Keep out of reach of children and pets.</li>
                    <li>Check the batch number and expiry date on the pack before use.</li>
                    <li>Use strictly as directed by a qualified physician at {{ $webSetting?->site_name ?: 'Max Cure Hospital' }}.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Trust Strip -->
            <div class="row g-2">
              <div class="col-6 col-md-3">
                <div class="pdp-trust-item">
                  <i class="fa fa-shield-alt"></i>
                  <span>100% Genuine</span>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="pdp-trust-item">
                  <i class="fa fa-hospital"></i>
                  <span>In-House Stock</span>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="pdp-trust-item">
                  <i class="fa fa-award"></i>
                  <span>NABH Quality</span>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="pdp-trust-item">
                  <i class="fa fa-headset"></i>
                  <span>24/7 Support</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Related Medicines -->
      @if ($relatedMedicines->isNotEmpty())
        <div class="mb-3">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <h3 class="pdp-section-heading h4 mb-0">Related Medicines</h3>
            <a href="{{ route('pharmacy') }}" class="btn btn-sm btn-outline-primary pharmacy-view-btn px-3">
              View All <i class="fa fa-arrow-right ms-1"></i>
            </a>
          </div>
          <div class="row g-4">
            @foreach ($relatedMedicines as $rel)
              @php
                $relUrl = route('pharmacy.detail', \Illuminate\Support\Facades\Crypt::encryptString($rel->id));
              @endphp
              <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 pharmacy-card">
                  <a href="{{ $relUrl }}" class="pharmacy-card-img-wrap text-decoration-none">
                    @if ($rel->photo)
                      <img src="{{ asset($rel->photo) }}" alt="{{ $rel->name }}">
                    @else
                      <i class="fa fa-capsules pharmacy-card-placeholder"></i>
                    @endif
                    <span class="pharmacy-stock-badge">
                      <i class="fa fa-check-circle me-1"></i>In Stock
                    </span>
                  </a>
                  <div class="card-body d-flex flex-column p-3">
                    @if ($rel->category?->name)
                      <div class="mb-2">
                        <span class="pharmacy-cat-badge">{{ $rel->category->name }}</span>
                      </div>
                    @endif
                    <h6 class="fw-bold mb-1">
                      <a href="{{ $relUrl }}" class="pharmacy-card-title-link">{{ $rel->name }}</a>
                    </h6>
                    <p class="pharmacy-company mb-2">{{ $rel->company }}</p>
                    <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
                      @if ($rel->latestPurchaseItem)
                        <span class="pharmacy-price">₹{{ number_format((float) $rel->latestPurchaseItem->sale_price, 2) }}</span>
                      @else
                        <span class="small text-muted">Price on request</span>
                      @endif
                      <a href="{{ $relUrl }}" class="btn btn-sm btn-outline-primary pharmacy-view-btn">View</a>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </div>

  <!-- Lightbox Modal for Click-to-Enlarge -->
  @if ($medicine->photo)
    <div class="modal fade" id="pdpImageModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
          <div class="modal-header border-0 pb-0">
            <h6 class="modal-title fw-bold">{{ $medicine->name }}</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center p-4">
            <img src="{{ asset($medicine->photo) }}" alt="{{ $medicine->name }}" class="pdp-modal-img">
          </div>
        </div>
      </div>
    </div>
  @endif
@endsection
