@extends('backoffice.layouts.app')

@section('title', 'Appointments - Max Cure Hospital Backoffice')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-end align-items-center">
      <a href="{{ route('backoffice.appointments.create') }}" class="btn btn-primary btn-sm shadow-sm">
        + Add Appointment
      </a>
    </div>
    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.appointments.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $size)
              <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="ms-2 small text-muted">entries</span>
        </div>

        <div class="col-md-auto ms-md-auto d-flex flex-wrap align-items-center gap-2">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Patient, doctor, phone..." style="width: 170px;">

          <select name="department" class="form-select form-select-sm" style="width: 160px;">
            <option value="">All Departments</option>
            @foreach ($departments as $dept)
              <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
          </select>

          <select name="status" class="form-select form-select-sm" style="width: 120px;">
            <option value="">All Status</option>
            @foreach (['Pending', 'Confirmed', 'Cancelled'] as $st)
              <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>

          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.appointments.index') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Patient Name</th>
              <th>Department</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time Slot</th>
              <th>Phone</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($appointments as $appointment)
              <tr>
                <td>#{{ str_pad($appointment->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="fw-bold text-dark">{{ $appointment->patient_name }}</td>
                <td>{{ $appointment->department }}</td>
                <td>{{ $appointment->doctor_name ?: '—' }}</td>
                <td>{{ $appointment->appointment_date ?: '—' }}</td>
                <td>{{ $appointment->time ?: '—' }}</td>
                <td>
                  <div>{{ $appointment->phone ?: '—' }}</div>
                  @if ($appointment->email)
                    <small class="text-muted">{{ $appointment->email }}</small>
                  @endif
                </td>
                <td>
                  <form method="POST" action="{{ route('backoffice.appointments.status', $appointment) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                      @foreach (['Pending', 'Confirmed', 'Cancelled'] as $status)
                        <option value="{{ $status }}" {{ $appointment->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
                <td>
                  <form method="POST" action="{{ route('backoffice.appointments.destroy', $appointment) }}" class="d-inline" onsubmit="return confirm('Delete this appointment?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm py-1 px-2">Delete</button>
                  </form>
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
