@extends('doctor-portal.layout')

@section('title', 'My Appointments - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))
@section('breadcrumb', 'My Appointments')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
      <h5 class="card-title mb-0">My Appointments</h5>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('doctor_portal.appointments') }}" class="row g-2 align-items-center mb-3">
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
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Patient, phone, email..." style="width: 190px;">
          <select name="status" class="form-select form-select-sm" style="width: 130px;">
            <option value="">All Status</option>
            @foreach (['Pending', 'Confirmed', 'Cancelled'] as $st)
              <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('doctor_portal.appointments') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Patient Name</th>
              <th>Department</th>
              <th>Date</th>
              <th>Time Slot</th>
              <th>Phone / Email</th>
              <th>Status</th>
              <th>Visit Status</th>
              <th class="text-end" style="width: 140px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($appointments as $appointment)
              <tr>
                <td>#{{ str_pad($appointment->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="fw-bold text-dark">{{ $appointment->patient_name }}</td>
                <td>{{ $appointment->department }}</td>
                <td>{{ $appointment->appointment_date ?: '—' }}</td>
                <td>{{ $appointment->time ?: '—' }}</td>
                <td>
                  <div>{{ $appointment->phone ?: '—' }}</div>
                  @if ($appointment->email)
                    <small class="text-muted">{{ $appointment->email }}</small>
                  @endif
                </td>
                <td>
                  @if ($appointment->status === 'Confirmed')
                    <span class="badge bg-success rounded-pill px-2 py-1">Confirmed</span>
                  @elseif ($appointment->status === 'Cancelled')
                    <span class="badge bg-danger rounded-pill px-2 py-1">Cancelled</span>
                  @else
                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1">Pending</span>
                  @endif
                </td>
                <td>
                  @if ($appointment->visit_status === 'Visited')
                    <span class="badge bg-info text-dark rounded-pill px-2 py-1">Visited</span>
                  @else
                    <span class="badge bg-light text-muted border rounded-pill px-2 py-1">Not Visited</span>
                  @endif
                  @if ($appointment->prescription?->prescription_no)
                    <div class="small text-primary fw-semibold mt-1">{{ $appointment->prescription->prescription_no }}</div>
                  @endif
                </td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('doctor_portal.appointments.show', $appointment) }}" class="btn btn-primary btn-sm py-1 px-2 me-1" title="Details / Prescription">
                    <i class="ri-eye-line me-1"></i>{{ $appointment->prescription ? 'Edit Rx' : 'Details / Rx' }}
                  </a>
                  @if ($appointment->prescription)
                    <a href="{{ route('doctor_portal.appointments.prescription.print', $appointment) }}" target="_blank" class="btn btn-outline-secondary btn-sm py-1 px-2 me-1" title="Print Prescription">
                      <i class="ri-printer-line"></i>
                    </a>
                    <a href="{{ route('doctor_portal.appointments.prescription.download', $appointment) }}" class="btn btn-outline-success btn-sm py-1 px-2" title="Download Prescription PDF">
                      <i class="ri-download-2-line"></i>
                    </a>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center text-muted py-4">No appointments found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $appointments->firstItem() ?? 0 }} to {{ $appointments->lastItem() ?? 0 }} of {{ $appointments->total() }} entries
        </div>
        <div>
          {{ $appointments->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
@endsection
