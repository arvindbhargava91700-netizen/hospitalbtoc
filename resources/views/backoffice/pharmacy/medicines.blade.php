@extends('backoffice.layouts.app')

@section('title', 'Medicines Stock - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Pharmacy / Medicines Stock')

@section('content')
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

  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('backoffice.pharmacy.index') }}" class="btn btn-outline-secondary btn-sm" title="Back to Pharmacy Bill">
          <i class="ri-arrow-left-line"></i>
        </a>
        <h5 class="card-title mb-0">Medicines Stock</h5>
      </div>
      <div class="d-flex flex-wrap gap-2">
      
        <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
          <i class="ri-add-line me-1"></i> Add Medicine
        </button>
        <a href="{{ route('backoffice.pharmacy.purchases') }}" class="btn btn-outline-primary btn-sm shadow-sm">
          <i class="ri-shopping-cart-2-line me-1"></i> Purchase
        </a>
      </div>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.pharmacy.medicines') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([10, 25, 50, 100] as $size)
              <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="ms-2 small text-muted">entries</span>
        </div>

        <div class="col-md-auto ms-md-auto d-flex flex-wrap align-items-center gap-2">
          <button type="button" id="bulkDeleteBtn" class="btn btn-outline-danger btn-sm" disabled>
            <i class="ri-delete-bin-line me-1"></i> Delete Selected
          </button>
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search medicine..." style="width: 180px;">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.pharmacy.medicines') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
          @include('backoffice.pharmacy.partials.export-buttons', ['type' => 'medicines', 'search' => $search])
        </div>
      </form>

      <form id="bulkDeleteForm" method="POST" action="{{ route('backoffice.pharmacy.medicines.bulk-destroy') }}">
        @csrf
        @method('DELETE')
        <div id="bulkDeleteInputs"></div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr class="text-nowrap">
              <th style="width: 60px;">
                <div class="form-check mb-0 d-flex align-items-center gap-1">
                  <input class="form-check-input mt-0" type="checkbox" id="selectAllMedicines" aria-label="Select all">
                  <label class="form-check-label" for="selectAllMedicines">#</label>
                </div>
              </th>
              <th>Medicine Name</th>
              <th>Medicine Company</th>
              <th>Medicine Composition</th>
              <th>Medicine Category</th>
              <th>Medicine Group</th>
              <th>Unit</th>
              <th class="text-end">Available Qty</th>
              <th class="text-end" style="width: 110px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($medicines as $medicine)
              <tr>
                <td>
                  <div class="form-check mb-0 d-flex align-items-center gap-1">
                    <input class="form-check-input mt-0 medicine-checkbox" type="checkbox" value="{{ $medicine->id }}" aria-label="Select {{ $medicine->name }}">
                    <span class="small text-muted">{{ $medicines->firstItem() + $loop->index }}</span>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    @if ($medicine->photo)
                      <img src="{{ asset($medicine->photo) }}" alt="{{ $medicine->name }}" style="width: 34px; height: 34px; object-fit: cover; border-radius: 6px;">
                    @else
                      <div class="rounded bg-light text-primary d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="ri-capsule-line"></i>
                      </div>
                    @endif
                    <span class="fw-semibold text-dark">{{ $medicine->name }}</span>
                  </div>
                </td>
                <td>{{ $medicine->company }}</td>
                <td>{{ $medicine->composition }}</td>
                <td>{{ $medicine->category?->name ?? '—' }}</td>
                <td>{{ $medicine->group }}</td>
                <td>{{ $medicine->unit }}</td>
                <td class="text-end">
                  @if ($medicine->available_qty <= 0)
                    <span class="badge bg-danger rounded-pill px-2 py-1">{{ $medicine->available_qty }}</span>
                  @else
                    <span class="badge bg-success rounded-pill px-2 py-1">{{ $medicine->available_qty }}</span>
                  @endif
                </td>
                <td class="text-end text-nowrap">
                  <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editMedicineModal-{{ $medicine->id }}" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </button>
                  <form method="POST" action="{{ route('backoffice.pharmacy.medicines.destroy', $medicine) }}" class="d-inline" onsubmit="return confirm('Delete this medicine?');">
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
                <td colspan="9" class="text-center py-5">
                  <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary mb-3" style="width: 68px; height: 68px;">
                    <i class="ri-capsule-line" style="font-size: 2rem;"></i>
                  </div>
                  <h6 class="text-dark mb-1">No data available in table</h6>
                  <p class="text-muted small mb-0">
                    <i class="ri-arrow-left-line text-primary me-1"></i>Add a new medicine or search with different criteria.
                  </p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $medicines->firstItem() ?? 0 }} to {{ $medicines->lastItem() ?? 0 }} of {{ $medicines->total() }} entries
        </div>
        <div>
          {{ $medicines->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>

  {{-- Add Medicine Details Modal --}}
  <div class="modal fade" id="addMedicineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.pharmacy.medicines.store') }}" enctype="multipart/form-data" class="medicine-modal-form">
          @csrf
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title mb-0 text-white">Add Medicine Details</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label fw-semibold">Medicine Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required maxlength="255">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Medicine Category <span class="text-danger">*</span></label>
                <select name="medicine_category_id" class="form-select" required>
                  <option value="">Select</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('medicine_category_id') == $category->id ? 'selected' : '' }}>
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Medicine Company <span class="text-danger">*</span></label>
                <input type="text" name="company" value="{{ old('company') }}" class="form-control" required maxlength="255">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Medicine Composition <span class="text-danger">*</span></label>
                <input type="text" name="composition" value="{{ old('composition') }}" class="form-control" required maxlength="255">
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Medicine Group <span class="text-danger">*</span></label>
                <input type="text" name="group" value="{{ old('group') }}" class="form-control" required maxlength="255">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                <input type="text" name="unit" value="{{ old('unit') }}" class="form-control" required maxlength="100">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Min Level</label>
                <input type="text" name="min_level" value="{{ old('min_level') }}" class="form-control" maxlength="100">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Re-Order Level</label>
                <input type="text" name="reorder_level" value="{{ old('reorder_level') }}" class="form-control" maxlength="100">
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Tax</label>
                <div class="input-group">
                  <input type="number" step="0.01" min="0" max="100" name="tax" value="{{ old('tax') }}" class="form-control">
                  <span class="input-group-text">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Unit/Packing <span class="text-danger">*</span></label>
                <input type="text" name="unit_packing" value="{{ old('unit_packing') }}" class="form-control" required maxlength="100">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">VAT A/C</label>
                <input type="text" name="vat_account" value="{{ old('vat_account') }}" class="form-control" maxlength="100">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Note</label>
                <textarea name="note" rows="3" class="form-control">{{ old('note') }}</textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Medicine Photo ( JPG | JPEG | PNG )</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control">
                <small class="text-muted">Max file size: 2 MB</small>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <i class="ri-checkbox-circle-line me-1 btn-icon"></i>
              <span class="btn-text">Save</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Edit Medicine Details Modals --}}
  @foreach ($medicines as $medicine)
    <div class="modal fade" id="editMedicineModal-{{ $medicine->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.pharmacy.medicines.update', $medicine) }}" enctype="multipart/form-data" class="medicine-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title mb-0 text-white">Edit Medicine Details</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Medicine Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" value="{{ $medicine->name }}" class="form-control" required maxlength="255">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Medicine Category <span class="text-danger">*</span></label>
                  <select name="medicine_category_id" class="form-select" required>
                    <option value="">Select</option>
                    @foreach ($categories as $category)
                      <option value="{{ $category->id }}" {{ $medicine->medicine_category_id === $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Medicine Company <span class="text-danger">*</span></label>
                  <input type="text" name="company" value="{{ $medicine->company }}" class="form-control" required maxlength="255">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Medicine Composition <span class="text-danger">*</span></label>
                  <input type="text" name="composition" value="{{ $medicine->composition }}" class="form-control" required maxlength="255">
                </div>

                <div class="col-md-3">
                  <label class="form-label fw-semibold">Medicine Group <span class="text-danger">*</span></label>
                  <input type="text" name="group" value="{{ $medicine->group }}" class="form-control" required maxlength="255">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                  <input type="text" name="unit" value="{{ $medicine->unit }}" class="form-control" required maxlength="100">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Min Level</label>
                  <input type="text" name="min_level" value="{{ $medicine->min_level }}" class="form-control" maxlength="100">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Re-Order Level</label>
                  <input type="text" name="reorder_level" value="{{ $medicine->reorder_level }}" class="form-control" maxlength="100">
                </div>

                <div class="col-md-3">
                  <label class="form-label fw-semibold">Tax</label>
                  <div class="input-group">
                    <input type="number" step="0.01" min="0" max="100" name="tax" value="{{ $medicine->tax }}" class="form-control">
                    <span class="input-group-text">%</span>
                  </div>
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">Unit/Packing <span class="text-danger">*</span></label>
                  <input type="text" name="unit_packing" value="{{ $medicine->unit_packing }}" class="form-control" required maxlength="100">
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold">VAT A/C</label>
                  <input type="text" name="vat_account" value="{{ $medicine->vat_account }}" class="form-control" maxlength="100">
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Note</label>
                  <textarea name="note" rows="3" class="form-control">{{ $medicine->note }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Medicine Photo ( JPG | JPEG | PNG )</label>
                  <input type="file" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control">
                  @if ($medicine->photo)
                    <div class="mt-2 d-flex align-items-center gap-2">
                      <img src="{{ asset($medicine->photo) }}" alt="{{ $medicine->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px;">
                      <small class="text-muted">Leave blank to keep current photo</small>
                    </div>
                  @else
                    <small class="text-muted">Max file size: 2 MB</small>
                  @endif
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <i class="ri-checkbox-circle-line me-1 btn-icon"></i>
                <span class="btn-text">Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.medicine-modal-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        const btn = form.querySelector('.btn-submit');
        if (btn) {
          btn.disabled = true;
          const spinner = btn.querySelector('.spinner-border');
          const icon = btn.querySelector('.btn-icon');
          if (spinner) spinner.classList.remove('d-none');
          if (icon) icon.classList.add('d-none');
        }
      });
    });

    const selectAll = document.getElementById('selectAllMedicines');
    const checkboxes = document.querySelectorAll('.medicine-checkbox');
    const bulkBtn = document.getElementById('bulkDeleteBtn');
    const bulkForm = document.getElementById('bulkDeleteForm');
    const bulkInputs = document.getElementById('bulkDeleteInputs');

    function syncBulkBtn() {
      const checked = Array.from(checkboxes).filter(cb => cb.checked);
      if (bulkBtn) bulkBtn.disabled = checked.length === 0;
    }

    if (selectAll) {
      selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
        syncBulkBtn();
      });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', syncBulkBtn));

    if (bulkBtn && bulkForm && bulkInputs) {
      bulkBtn.addEventListener('click', function () {
        const checked = Array.from(checkboxes).filter(cb => cb.checked);
        if (checked.length === 0) return;
        if (!confirm('Delete ' + checked.length + ' selected medicine(s)?')) return;

        bulkInputs.innerHTML = '';
        checked.forEach(cb => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'ids[]';
          input.value = cb.value;
          bulkInputs.appendChild(input);
        });
        bulkForm.submit();
      });
    }
  });
</script>
@endpush
