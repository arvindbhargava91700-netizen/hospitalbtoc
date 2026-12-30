@extends('backoffice.layouts.app')

@section('title', 'Add Appointment - Max Cure Hospital Backoffice')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .select2-container .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: 12px;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
  }
</style>
@endpush

@section('content')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
      <div>
        <h5 class="card-title mb-1 fw-bold">Add Appointment</h5>
        <p class="text-muted small mb-0">Book a new patient appointment from the backoffice.</p>
      </div>
      <a href="{{ route('backoffice.appointments.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Back to Appointments
      </a>
    </div>

    <div class="card-body p-4">
      <form id="backofficeAppointmentForm" method="POST" action="{{ route('backoffice.appointments.store') }}">
        @csrf
        <div class="row g-3">
          <div class="col-md-4">
            <label for="patient_name" class="form-label fw-semibold">Patient Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-user-line"></i></span>
              <input type="text" id="patient_name" name="patient_name" value="{{ old('patient_name') }}" class="form-control" placeholder="Enter patient name" required>
            </div>
          </div>

          <div class="col-md-4">
            <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-phone-line"></i></span>
              <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="Enter phone number" required>
            </div>
          </div>

          <div class="col-md-4">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-mail-line"></i></span>
              <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter email for confirmation">
            </div>
          </div>

          <div class="col-md-6">
            <label for="department" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
            <select id="department" name="department" class="form-select" required>
              <option value="">Choose Department</option>
              @foreach ($departments as $dept)
                <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label for="doctor_name" class="form-label fw-semibold">Doctor</label>
            <select id="doctor_name" name="doctor_name" class="form-select">
              <option value="">Select Doctor</option>
              @foreach ($doctors as $doc)
                <option value="{{ $doc }}" {{ old('doctor_name') === $doc ? 'selected' : '' }}>{{ $doc }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label for="appointment_date" class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
            <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label for="time" class="form-label fw-semibold">Time Slot</label>
            <select id="time" name="time" class="form-select">
              <option value="">Select slot...</option>
              @foreach (['Morning (09:00–11:00)', 'Midday (11:30–13:30)', 'Afternoon (15:00–17:30)', 'Evening (17:30–19:30)'] as $slot)
                <option value="{{ $slot }}" {{ old('time') === $slot ? 'selected' : '' }}>{{ $slot }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select" required>
              @foreach (['Pending', 'Confirmed', 'Cancelled'] as $st)
                <option value="{{ $st }}" {{ old('status', 'Confirmed') === $st ? 'selected' : '' }}>{{ $st }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-12">
            <label for="message" class="form-label fw-semibold">Message / Notes</label>
            <textarea id="message" name="message" rows="3" class="form-control" placeholder="Optional notes...">{{ old('message') }}</textarea>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" id="apptSubmitBtn" class="btn btn-primary px-4">
            <span id="apptSubmitText">Save Appointment</span>
            <span id="apptSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Saving...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function () {
    $('#department').select2({
      placeholder: 'Choose Department',
      allowClear: true,
      width: '100%'
    });
    $('#doctor_name').select2({
      placeholder: 'Select Doctor',
      allowClear: true,
      width: '100%'
    });
  });
  document.getElementById('backofficeAppointmentForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('apptSubmitBtn');
    btn.disabled = true;
    document.getElementById('apptSubmitText').classList.add('d-none');
    document.getElementById('apptSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
