@extends('backoffice.layouts.app')

@section('title', 'Pharmacy Setting')

@section('content')
@php
  $tabs = [
      'categories' => [
          'label' => 'Medicine Category',
          'subtitle' => 'Types & Classifications',
          'icon' => 'ri-price-tag-3-line',
          'title' => 'Medicine Category List',
          'add_label' => 'Add Medicine Category',
      ],
      'suppliers' => [
          'label' => 'Supplier',
          'subtitle' => 'Vendors & Licenses',
          'icon' => 'ri-truck-line',
          'title' => 'Supplier List',
          'add_label' => 'Add Supplier',
      ],
      'dosages' => [
          'label' => 'Medicine Dosage',
          'subtitle' => 'Category Dosage Units',
          'icon' => 'ri-capsule-line',
          'title' => 'Medicine Dosage List',
          'add_label' => 'Add Medicine Dosage',
      ],
      'intervals' => [
          'label' => 'Dose Interval',
          'subtitle' => 'Timing & Schedules',
          'icon' => 'ri-time-line',
          'title' => 'Dosage Interval List',
          'add_label' => 'Add Dosage Interval',
      ],
      'durations' => [
          'label' => 'Dose Duration',
          'subtitle' => 'Frequency Presets',
          'icon' => 'ri-calendar-event-line',
          'title' => 'Dosage Duration List',
          'add_label' => 'Add Dosage Duration',
      ],
  ];
  $currentTab = $tabs[$tab];
@endphp

<div class="row g-3">
  {{-- Left Vertical Menu --}}
  <div class="col-lg-4 col-xl-3">
    <div class="card shadow-sm border-0 overflow-hidden">
      <div class="card-header bg-white border-bottom py-3 px-3">
        <h6 class="mb-0 fw-bold text-dark">
          <i class="ri-medicine-bottle-line text-primary me-1"></i> Pharmacy Modules
        </h6>
        <small class="text-muted">Manage pharmacy master data</small>
      </div>
      <div class="card-body p-2">
        <div class="d-flex flex-column gap-2">
          @foreach ($tabs as $key => $meta)
            <a href="{{ route('backoffice.settings.pharmacy', ['tab' => $key]) }}"
               class="text-decoration-none rounded-3 p-3 d-flex align-items-center justify-content-between gap-2 {{ $tab === $key ? 'bg-primary text-white shadow-sm' : 'bg-light text-dark' }}">
              <div class="d-flex align-items-center gap-2 min-w-0">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $tab === $key ? 'bg-white text-primary' : 'bg-white text-secondary border' }}" style="width: 36px; height: 36px; font-size: 1.05rem;">
                  <i class="{{ $meta['icon'] }}"></i>
                </span>
                <div class="min-w-0">
                  <div class="fw-semibold small text-truncate">{{ $meta['label'] }}</div>
                  <div class="text-truncate {{ $tab === $key ? 'text-white-50' : 'text-muted' }}" style="font-size: 0.72rem;">{{ $meta['subtitle'] }}</div>
                </div>
              </div>
              <i class="ri-arrow-right-s-line {{ $tab === $key ? 'text-white' : 'text-muted' }}"></i>
            </a>
          @endforeach
        </div>
      </div>
      <div class="card-footer bg-light border-top py-2 px-3">
        <div class="d-flex align-items-center gap-2 small text-muted">
          <i class="ri-information-line text-primary"></i>
          <span>Used across Stock, Purchase &amp; Billing.</span>
        </div>
      </div>
    </div>
  </div>

  {{-- Right Content Area --}}
  <div class="col-lg-8 col-xl-9">
    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0 ps-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card shadow-sm border-0">
      <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h5 class="card-title mb-0">{{ $currentTab['title'] }}</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal-{{ $tab }}">
          <i class="ri-add-line me-1"></i>{{ $currentTab['add_label'] }}
        </button>
      </div>

      <div class="card-body">
        {{-- Search & Per Page Bar --}}
        <form method="GET" action="{{ route('backoffice.settings.pharmacy') }}" class="row g-2 align-items-center justify-content-between mb-3">
          <input type="hidden" name="tab" value="{{ $tab }}">
          <div class="col-sm-6 col-md-4">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white"><i class="ri-search-line"></i></span>
              <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search...">
              @if ($search !== '')
                <a href="{{ route('backoffice.settings.pharmacy', ['tab' => $tab]) }}" class="btn btn-outline-secondary" title="Clear search">
                  <i class="ri-close-line"></i>
                </a>
              @endif
              <button type="submit" class="btn btn-outline-primary">Search</button>
            </div>
          </div>
          <div class="col-auto d-flex align-items-center gap-2">
            <label for="per_page" class="small text-muted mb-0">Show</label>
            <select id="per_page" name="per_page" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
              @foreach ([10, 15, 25, 50, 100] as $size)
                <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
              @endforeach
            </select>
          </div>
        </form>

        {{-- Table Content by Tab --}}
        @if ($tab === 'categories')
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Category Name</th>
                  <th class="text-end" style="width: 120px;">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($categories as $item)
                  <tr>
                    <td>{{ $item->name }}</td>
                    <td class="text-end">
                      <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal-{{ $item->id }}" title="Edit">
                        <i class="ri-pencil-line"></i>
                      </button>
                      <form method="POST" action="{{ route('backoffice.settings.pharmacy.categories.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this medicine category?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-4">No medicine categories found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
            <small class="text-muted">
              @if ($categories->total() > 0)
                Records: {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }}
              @else
                Records: 0
              @endif
            </small>
            {{ $categories->links('pagination::bootstrap-4') }}
          </div>

        @elseif ($tab === 'suppliers')
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Supplier Name</th>
                  <th>Supplier Contact</th>
                  <th>Contact Person Name</th>
                  <th>Contact Person Phone</th>
                  <th>Drug License Number</th>
                  <th>Address</th>
                  <th class="text-end" style="width: 110px;">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($suppliers as $item)
                  <tr>
                    <td>{{ $item->supplier_name }}</td>
                    <td>{{ $item->supplier_contact }}</td>
                    <td>{{ $item->contact_person_name }}</td>
                    <td>{{ $item->contact_person_phone }}</td>
                    <td>{{ $item->drug_license_number }}</td>
                    <td>{{ $item->address }}</td>
                    <td class="text-end text-nowrap">
                      <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editSupplierModal-{{ $item->id }}" title="Edit">
                        <i class="ri-pencil-line"></i>
                      </button>
                      <form method="POST" action="{{ route('backoffice.settings.pharmacy.suppliers.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this supplier?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center text-muted py-4">No suppliers found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
            <small class="text-muted">
              @if ($suppliers->total() > 0)
                Records: {{ $suppliers->firstItem() }} to {{ $suppliers->lastItem() }} of {{ $suppliers->total() }}
              @else
                Records: 0
              @endif
            </small>
            {{ $suppliers->links('pagination::bootstrap-4') }}
          </div>

        @elseif ($tab === 'dosages')
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Category Name</th>
                  <th>Dosage</th>
                  <th class="text-end" style="width: 120px;">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($dosages as $item)
                  <tr>
                    <td>{{ $item->category?->name ?? '—' }}</td>
                    <td>{{ $item->dosage }}</td>
                    <td class="text-end">
                      <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editDosageModal-{{ $item->id }}" title="Edit">
                        <i class="ri-pencil-line"></i>
                      </button>
                      <form method="POST" action="{{ route('backoffice.settings.pharmacy.dosages.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this medicine dosage?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="3" class="text-center text-muted py-4">No medicine dosages found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
            <small class="text-muted">
              @if ($dosages->total() > 0)
                Records: {{ $dosages->firstItem() }} to {{ $dosages->lastItem() }} of {{ $dosages->total() }}
              @else
                Records: 0
              @endif
            </small>
            {{ $dosages->links('pagination::bootstrap-4') }}
          </div>

        @elseif ($tab === 'intervals')
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th class="text-end" style="width: 120px;">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($intervals as $item)
                  <tr>
                    <td>{{ $item->name }}</td>
                    <td class="text-end">
                      <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editIntervalModal-{{ $item->id }}" title="Edit">
                        <i class="ri-pencil-line"></i>
                      </button>
                      <form method="POST" action="{{ route('backoffice.settings.pharmacy.intervals.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this dose interval?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-4">No dose intervals found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
            <small class="text-muted">
              @if ($intervals->total() > 0)
                Records: {{ $intervals->firstItem() }} to {{ $intervals->lastItem() }} of {{ $intervals->total() }}
              @else
                Records: 0
              @endif
            </small>
            {{ $intervals->links('pagination::bootstrap-4') }}
          </div>

        @elseif ($tab === 'durations')
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th class="text-end" style="width: 120px;">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($durations as $item)
                  <tr>
                    <td>{{ $item->name }}</td>
                    <td class="text-end">
                      <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editDurationModal-{{ $item->id }}" title="Edit">
                        <i class="ri-pencil-line"></i>
                      </button>
                      <form method="POST" action="{{ route('backoffice.settings.pharmacy.durations.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this dose duration?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-4">No dose durations found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
            <small class="text-muted">
              @if ($durations->total() > 0)
                Records: {{ $durations->firstItem() }} to {{ $durations->lastItem() }} of {{ $durations->total() }}
              @else
                Records: 0
              @endif
            </small>
            {{ $durations->links('pagination::bootstrap-4') }}
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- ===================== ADD & EDIT MODALS ===================== --}}

@if ($tab === 'categories')
  <div class="modal fade" id="addModal-categories" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.settings.pharmacy.categories.store') }}" class="pharmacy-modal-form">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Add Medicine Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label class="form-label">Category Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required maxlength="255" placeholder="e.g. Syrup">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <span class="btn-text">Save</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ($categories as $item)
    <div class="modal fade" id="editCategoryModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.settings.pharmacy.categories.update', $item) }}" class="pharmacy-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit Medicine Category</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <label class="form-label">Category Name <span class="text-danger">*</span></label>
              <input type="text" name="name" value="{{ $item->name }}" class="form-control" required maxlength="255">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <span class="btn-text">Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

@elseif ($tab === 'suppliers')
  <div class="modal fade" id="addModal-suppliers" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.settings.pharmacy.suppliers.store') }}" class="pharmacy-modal-form">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Add Supplier</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Supplier Name <span class="text-danger">*</span></label>
                <input type="text" name="supplier_name" class="form-control" required maxlength="255">
              </div>
              <div class="col-md-6">
                <label class="form-label">Supplier Contact</label>
                <input type="text" name="supplier_contact" class="form-control" maxlength="50">
              </div>
              <div class="col-md-6">
                <label class="form-label">Contact Person Name</label>
                <input type="text" name="contact_person_name" class="form-control" maxlength="255">
              </div>
              <div class="col-md-6">
                <label class="form-label">Contact Person Phone</label>
                <input type="text" name="contact_person_phone" class="form-control" maxlength="50">
              </div>
              <div class="col-md-6">
                <label class="form-label">Drug License Number</label>
                <input type="text" name="drug_license_number" class="form-control" maxlength="100">
              </div>
              <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" maxlength="500">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <span class="btn-text">Save</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ($suppliers as $item)
    <div class="modal fade" id="editSupplierModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.settings.pharmacy.suppliers.update', $item) }}" class="pharmacy-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit Supplier</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Supplier Name <span class="text-danger">*</span></label>
                  <input type="text" name="supplier_name" value="{{ $item->supplier_name }}" class="form-control" required maxlength="255">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Supplier Contact</label>
                  <input type="text" name="supplier_contact" value="{{ $item->supplier_contact }}" class="form-control" maxlength="50">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Contact Person Name</label>
                  <input type="text" name="contact_person_name" value="{{ $item->contact_person_name }}" class="form-control" maxlength="255">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Contact Person Phone</label>
                  <input type="text" name="contact_person_phone" value="{{ $item->contact_person_phone }}" class="form-control" maxlength="50">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Drug License Number</label>
                  <input type="text" name="drug_license_number" value="{{ $item->drug_license_number }}" class="form-control" maxlength="100">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Address</label>
                  <input type="text" name="address" value="{{ $item->address }}" class="form-control" maxlength="500">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <span class="btn-text">Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

@elseif ($tab === 'dosages')
  <div class="modal fade" id="addModal-dosages" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.settings.pharmacy.dosages.store') }}" class="pharmacy-modal-form">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Add Medicine Dosage</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Medicine Category <span class="text-danger">*</span></label>
              <select name="medicine_category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach ($allCategories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="form-label">Dosage <span class="text-danger">*</span></label>
              <input type="text" name="dosage" class="form-control" required maxlength="255" placeholder="e.g. 1 (ML)">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <span class="btn-text">Save</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ($dosages as $item)
    <div class="modal fade" id="editDosageModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.settings.pharmacy.dosages.update', $item) }}" class="pharmacy-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit Medicine Dosage</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Medicine Category <span class="text-danger">*</span></label>
                <select name="medicine_category_id" class="form-select" required>
                  @foreach ($allCategories as $cat)
                    <option value="{{ $cat->id }}" {{ $item->medicine_category_id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label class="form-label">Dosage <span class="text-danger">*</span></label>
                <input type="text" name="dosage" value="{{ $item->dosage }}" class="form-control" required maxlength="255">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <span class="btn-text">Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

@elseif ($tab === 'intervals')
  <div class="modal fade" id="addModal-intervals" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.settings.pharmacy.intervals.store') }}" class="pharmacy-modal-form">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Add Dosage Interval</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required maxlength="255" placeholder="e.g. Morning">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <span class="btn-text">Save</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ($intervals as $item)
    <div class="modal fade" id="editIntervalModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.settings.pharmacy.intervals.update', $item) }}" class="pharmacy-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit Dosage Interval</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <label class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" name="name" value="{{ $item->name }}" class="form-control" required maxlength="255">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <span class="btn-text">Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

@elseif ($tab === 'durations')
  <div class="modal fade" id="addModal-durations" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.settings.pharmacy.durations.store') }}" class="pharmacy-modal-form">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Add Dosage Duration</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required maxlength="255" placeholder="e.g. 4 times a day">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <span class="btn-text">Save</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ($durations as $item)
    <div class="modal fade" id="editDurationModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.settings.pharmacy.durations.update', $item) }}" class="pharmacy-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit Dosage Duration</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <label class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" name="name" value="{{ $item->name }}" class="form-control" required maxlength="255">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <span class="btn-text">Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach
@endif
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.pharmacy-modal-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        const btn = form.querySelector('.btn-submit');
        if (btn) {
          btn.disabled = true;
          const spinner = btn.querySelector('.spinner-border');
          if (spinner) spinner.classList.remove('d-none');
        }
      });
    });
  });
</script>
@endpush
