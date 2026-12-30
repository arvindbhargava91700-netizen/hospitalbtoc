@extends('backoffice.layouts.app')

@section('title', 'Patients - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Patients')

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
      <h5 class="card-title mb-0">Patients List</h5>
      <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#addPatientListModal">
        <i class="ri-add-line me-1"></i> Add Patient
      </button>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.patients.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $size)
              <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="ms-2 small text-muted">entries</span>
        </div>

        <div class="col-md-auto ms-md-auto d-flex flex-wrap align-items-center gap-2">
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Name, phone, email..." style="width: 190px;">
          <select name="gender" class="form-select form-select-sm" style="width: 130px;">
            <option value="">All Gender</option>
            @foreach (['Male', 'Female', 'Other'] as $g)
              <option value="{{ $g }}" {{ $gender === $g ? 'selected' : '' }}>{{ $g }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.patients.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Patient Name</th>
              <th>Age</th>
              <th>Gender</th>
              <th>Phone</th>
              <th>Email</th>
              <th class="text-center">Appointments</th>
              <th class="text-end" style="width: 120px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($patients as $patient)
              <tr>
                <td>#{{ str_pad($patient->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="fw-bold text-dark">{{ $patient->name }}</td>
                <td>{{ $patient->age !== null ? $patient->age . ' Yr' : '—' }}</td>
                <td>{{ $patient->gender ?: '—' }}</td>
                <td>{{ $patient->phone ?: '—' }}</td>
                <td>{{ $patient->email ?: '—' }}</td>
                <td class="text-center">
                  <span class="badge bg-info text-dark rounded-pill px-2 py-1">{{ $patient->appointments_count }}</span>
                </td>
                <td class="text-end text-nowrap">
                  <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editPatientModal-{{ $patient->id }}" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </button>
                  <form method="POST" action="{{ route('backoffice.patients.destroy', $patient) }}" class="d-inline" onsubmit="return confirm('Delete this patient?');">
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
                <td colspan="8" class="text-center text-muted py-4">No patients found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $patients->firstItem() ?? 0 }} to {{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }} entries
        </div>
        <div>
          {{ $patients->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>

  {{-- Add Patient Modal --}}
  <div class="modal fade" id="addPatientListModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('backoffice.patients.store') }}" class="patient-modal-form">
          @csrf
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title mb-0 text-white">Add Patient</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-semibold small">Patient Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control form-control-sm" required maxlength="255">
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small">Age</label>
                <input type="number" name="age" class="form-control form-control-sm" min="0" max="150">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small">Gender</label>
                <select name="gender" class="form-select form-select-sm">
                  <option value="">Select Gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold small">Phone</label>
              <input type="text" name="phone" class="form-control form-control-sm" maxlength="50">
            </div>
            <div>
              <label class="form-label fw-semibold small">Email</label>
              <input type="email" name="email" class="form-control form-control-sm" maxlength="255">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm btn-submit">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <span>Save Patient</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Edit Patient Modals --}}
  @foreach ($patients as $patient)
    <div class="modal fade" id="editPatientModal-{{ $patient->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="POST" action="{{ route('backoffice.patients.update', $patient) }}" class="patient-modal-form">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title mb-0 text-white">Edit Patient</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label fw-semibold small">Patient Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ $patient->name }}" class="form-control form-control-sm" required maxlength="255">
              </div>
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Age</label>
                  <input type="number" name="age" value="{{ $patient->age }}" class="form-control form-control-sm" min="0" max="150">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Gender</label>
                  <select name="gender" class="form-select form-select-sm">
                    <option value="">Select Gender</option>
                    @foreach (['Male', 'Female', 'Other'] as $g)
                      <option value="{{ $g }}" {{ $patient->gender === $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold small">Phone</label>
                <input type="text" name="phone" value="{{ $patient->phone }}" class="form-control form-control-sm" maxlength="50">
              </div>
              <div>
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" value="{{ $patient->email }}" class="form-control form-control-sm" maxlength="255">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary btn-sm btn-submit">
                <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                <span>Update Patient</span>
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
    document.querySelectorAll('.patient-modal-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        const btn = form.querySelector('.btn-submit');
        if (btn) {
          btn.disabled = true;
          btn.querySelector('.spinner-border')?.classList.remove('d-none');
        }
      });
    });
  });
</script>
@endpush
