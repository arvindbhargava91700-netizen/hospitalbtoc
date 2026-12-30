@extends('doctor-portal.layout')

@section('title', 'Appointment Details - #' . str_pad($appointment->id, 4, '0', STR_PAD_LEFT))
@section('breadcrumb', 'My Appointments / #' . str_pad($appointment->id, 4, '0', STR_PAD_LEFT))

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
  <style>
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single {
      height: 31px;
      border: 1px solid #ced4da;
      border-radius: 0.25rem;
      display: flex;
      align-items: center;
      font-size: 0.82rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 29px;
      padding-left: 8px;
      padding-right: 24px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 29px;
    }
  </style>
@endpush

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

  {{-- Top Patient & Appointment Details Card --}}
  <div class="card mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('doctor_portal.appointments') }}" class="btn btn-outline-secondary btn-sm">
          <i class="ri-arrow-left-line"></i>
        </a>
        <div>
          <h5 class="card-title mb-0">Appointment #{{ str_pad($appointment->id, 4, '0', STR_PAD_LEFT) }}</h5>
          <small class="text-muted">Booked on {{ $appointment->created_at?->format('d M Y, h:i A') }}</small>
        </div>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2">
        @if ($appointment->status === 'Confirmed')
          <span class="badge bg-success rounded-pill px-3 py-2">Admin Status: Confirmed</span>
        @elseif ($appointment->status === 'Cancelled')
          <span class="badge bg-danger rounded-pill px-3 py-2">Admin Status: Cancelled</span>
        @else
          <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Admin Status: Pending</span>
        @endif

        @if ($appointment->visit_status === 'Visited')
          <span class="badge bg-info text-dark rounded-pill px-3 py-2">
            <i class="ri-checkbox-circle-line me-1"></i>Visited
            @if ($appointment->visited_at)
              ({{ $appointment->visited_at->format('d M, h:i A') }})
            @endif
          </span>
        @else
          <form method="POST" action="{{ route('doctor_portal.appointments.visit_done', $appointment) }}" id="visitDoneForm" class="m-0">
            @csrf
            <button type="submit" id="visitDoneBtn" class="btn btn-success btn-sm">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <i class="ri-check-double-line me-1 btn-icon"></i>
              <span>Mark Visit Done</span>
            </button>
          </form>
        @endif
      </div>
    </div>

    <div class="card-body">
      <div class="row g-3 small">
        <div class="col-md-3">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Patient Name</div>
            <div class="fw-bold text-dark fs-6">{{ $appointment->patient_name }}</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Phone Number</div>
            <div class="fw-semibold text-dark">
              <a href="tel:{{ $appointment->phone }}" class="text-decoration-none">{{ $appointment->phone ?: '—' }}</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Email Address</div>
            <div class="fw-semibold text-dark">{{ $appointment->email ?: '—' }}</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Department</div>
            <div class="fw-semibold text-dark">{{ $appointment->department }}</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Appointment Date</div>
            <div class="fw-semibold text-dark">{{ $appointment->appointment_date ?: '—' }}</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Time Slot</div>
            <div class="fw-semibold text-dark">{{ $appointment->time ?: '—' }}</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 bg-light rounded h-100">
            <div class="text-muted mb-1">Patient Message / Symptoms</div>
            <div class="text-dark">{{ $appointment->message ?: 'No message provided.' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Prescription Form Card --}}
  @php
    $existingItems = $appointment->prescription?->items ?? collect();
    $initialRows = old('items', $existingItems->isNotEmpty() ? $existingItems->map(fn ($i) => [
        'medicine_id' => $i->medicine_id,
        'medicine_name' => $i->medicine_name,
        'dosage' => $i->dosage,
        'dose_interval' => $i->dose_interval,
        'dose_duration' => $i->dose_duration,
        'instruction' => $i->instruction,
    ])->all() : [[
        'medicine_id' => '',
        'medicine_name' => '',
        'dosage' => '',
        'dose_interval' => '',
        'dose_duration' => '',
        'instruction' => '',
    ]]);
  @endphp

  <div class="card">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h5 class="card-title mb-0">
          <i class="ri-file-list-3-line text-primary me-1"></i> Prescription
          @if ($appointment->prescription?->prescription_no)
            <span class="badge bg-primary ms-2">{{ $appointment->prescription->prescription_no }}</span>
          @endif
        </h5>
        <small class="text-muted">Add multiple medicines, dosage instructions, and clinical notes.</small>
      </div>
      <div class="d-flex flex-wrap gap-2">
        @if ($appointment->prescription)
          <a href="{{ route('doctor_portal.appointments.prescription.print', $appointment) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="ri-printer-line me-1"></i> Print
          </a>
          <a href="{{ route('doctor_portal.appointments.prescription.download', $appointment) }}" class="btn btn-outline-success btn-sm">
            <i class="ri-download-2-line me-1"></i> Download PDF
          </a>
        @endif
        <button type="button" id="addRxRowBtn" class="btn btn-outline-primary btn-sm">
          <i class="ri-add-line me-1"></i> Add Medicine
        </button>
      </div>
    </div>

    <div class="card-body">
      @if ($appointment->visit_status !== 'Visited')
        <div class="alert alert-info py-2 small mb-3">
          <i class="ri-information-line me-1"></i>
          Click <strong>Mark Visit Done</strong> once the patient consultation is complete — saving a prescription will also automatically mark the visit as Done.
        </div>
      @endif

      <form method="POST" action="{{ route('doctor_portal.appointments.prescription', $appointment) }}" id="prescriptionForm">
        @csrf

        <div class="table-responsive mb-4">
          <table class="table table-bordered align-middle mb-0" style="min-width: 960px; font-size: 0.85rem;">
            <thead class="table-light text-nowrap">
              <tr>
                <th style="width: 24%;">Medicine Name <span class="text-danger">*</span></th>
                <th style="width: 14%;">Dosage</th>
                <th style="width: 16%;">Interval</th>
                <th style="width: 15%;">Duration</th>
                <th style="width: 26%;">Instruction / Note</th>
                <th style="width: 5%;"></th>
              </tr>
            </thead>
            <tbody id="rxItemsBody">
              @foreach ($initialRows as $idx => $row)
                <tr class="rx-row">
                  <td>
                    <select name="items[{{ $idx }}][medicine_id]" class="form-select form-select-sm rx-medicine-select">
                      <option value="">Select or type below</option>
                      @foreach ($medicines as $med)
                        <option value="{{ $med->id }}" data-name="{{ $med->name }}" {{ (string) ($row['medicine_id'] ?? '') === (string) $med->id ? 'selected' : '' }}>
                          {{ $med->name }} ({{ $med->unit }})
                        </option>
                      @endforeach
                    </select>
                    <input type="text"
                           name="items[{{ $idx }}][medicine_name]"
                           value="{{ $row['medicine_name'] ?? '' }}"
                           class="form-control form-control-sm mt-1 rx-medicine-name"
                           placeholder="Medicine name *"
                           required>
                  </td>
                  <td>
                    <select name="items[{{ $idx }}][dosage]" class="form-select form-select-sm rx-dosage-select">
                      <option value="">Select Dosage</option>
                      @foreach ($dosages as $d)
                        <option value="{{ $d }}" {{ ($row['dosage'] ?? '') === $d ? 'selected' : '' }}>{{ $d }}</option>
                      @endforeach
                      @if (!empty($row['dosage']) && !$dosages->contains($row['dosage']))
                        <option value="{{ $row['dosage'] }}" selected>{{ $row['dosage'] }}</option>
                      @endif
                    </select>
                  </td>
                  <td>
                    <select name="items[{{ $idx }}][dose_interval]" class="form-select form-select-sm rx-interval-select">
                      <option value="">Select Interval</option>
                      @foreach ($intervals as $i)
                        <option value="{{ $i }}" {{ ($row['dose_interval'] ?? '') === $i ? 'selected' : '' }}>{{ $i }}</option>
                      @endforeach
                      @if (!empty($row['dose_interval']) && !$intervals->contains($row['dose_interval']))
                        <option value="{{ $row['dose_interval'] }}" selected>{{ $row['dose_interval'] }}</option>
                      @endif
                    </select>
                  </td>
                  <td>
                    <select name="items[{{ $idx }}][dose_duration]" class="form-select form-select-sm rx-duration-select">
                      <option value="">Select Duration</option>
                      @foreach ($durations as $du)
                        <option value="{{ $du }}" {{ ($row['dose_duration'] ?? '') === $du ? 'selected' : '' }}>{{ $du }}</option>
                      @endforeach
                      @if (!empty($row['dose_duration']) && !$durations->contains($row['dose_duration']))
                        <option value="{{ $row['dose_duration'] }}" selected>{{ $row['dose_duration'] }}</option>
                      @endif
                    </select>
                  </td>
                  <td>
                    <input type="text"
                           name="items[{{ $idx }}][instruction]"
                           value="{{ $row['instruction'] ?? '' }}"
                           class="form-control form-control-sm"
                           placeholder="e.g. After meal">
                  </td>
                  <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-rx-row" title="Remove">
                      <i class="ri-close-line"></i>
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <datalist id="dosageOptions">
          @foreach ($dosages as $d)
            <option value="{{ $d }}"></option>
          @endforeach
        </datalist>
        <datalist id="intervalOptions">
          @foreach ($intervals as $i)
            <option value="{{ $i }}"></option>
          @endforeach
        </datalist>
        <datalist id="durationOptions">
          @foreach ($durations as $du)
            <option value="{{ $du }}"></option>
          @endforeach
        </datalist>

        <div class="mb-4">
          <label for="rx_notes" class="form-label fw-semibold">Doctor Notes / Diagnosis / Advice</label>
          <textarea id="rx_notes" name="notes" rows="4" class="form-control" placeholder="Write diagnosis, precautions, follow-up advice...">{{ old('notes', $appointment->prescription?->notes) }}</textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
          <a href="{{ route('doctor_portal.appointments') }}" class="btn btn-light btn-sm px-3">Back</a>
          <button type="submit" id="saveRxBtn" class="btn btn-primary btn-sm px-4">
            <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
            <i class="ri-save-line me-1 btn-icon"></i>
            <span>Save Prescription</span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const body = document.getElementById('rxItemsBody');
    const addBtn = document.getElementById('addRxRowBtn');
    const medicineOptionsHtml = `@foreach ($medicines as $med)<option value="{{ $med->id }}" data-name="{{ e($med->name) }}">{{ e($med->name) }} ({{ e($med->unit) }})</option>@endforeach`;
    const dosageOptionsHtml = `@foreach ($dosages as $d)<option value="{{ e($d) }}">{{ e($d) }}</option>@endforeach`;
    const intervalOptionsHtml = `@foreach ($intervals as $i)<option value="{{ e($i) }}">{{ e($i) }}</option>@endforeach`;
    const durationOptionsHtml = `@foreach ($durations as $du)<option value="{{ e($du) }}">{{ e($du) }}</option>@endforeach`;
    let rowIndex = {{ count($initialRows) }};

    function updateRemoveButtons() {
      const rows = body.querySelectorAll('.rx-row');
      rows.forEach(function (row) {
        row.querySelector('.remove-rx-row').disabled = rows.length === 1;
      });
    }

    function bindRow(row) {
      const $select = $(row).find('.rx-medicine-select');
      const $dosage = $(row).find('.rx-dosage-select');
      const $interval = $(row).find('.rx-interval-select');
      const $duration = $(row).find('.rx-duration-select');
      const nameInput = row.querySelector('.rx-medicine-name');

      $select.select2({ placeholder: 'Select medicine', allowClear: true, width: '100%' });
      $dosage.select2({ placeholder: 'Select Dosage', allowClear: true, width: '100%' });
      $interval.select2({ placeholder: 'Select Interval', allowClear: true, width: '100%' });
      $duration.select2({ placeholder: 'Select Duration', allowClear: true, width: '100%' });

      $select.on('change', function () {
        const opt = this.selectedOptions && this.selectedOptions[0];
        if (opt && opt.dataset.name) {
          nameInput.value = opt.dataset.name;
        }
      });

      row.querySelector('.remove-rx-row').addEventListener('click', function () {
        if (body.querySelectorAll('.rx-row').length > 1) {
          $select.select2('destroy');
          $dosage.select2('destroy');
          $interval.select2('destroy');
          $duration.select2('destroy');
          row.remove();
          updateRemoveButtons();
        }
      });
    }

    body.querySelectorAll('.rx-row').forEach(bindRow);
    updateRemoveButtons();

    addBtn.addEventListener('click', function () {
      const idx = rowIndex++;
      const tr = document.createElement('tr');
      tr.className = 'rx-row';
      tr.innerHTML = `
        <td>
          <select name="items[${idx}][medicine_id]" class="form-select form-select-sm rx-medicine-select">
            <option value="">Select or type below</option>
            ${medicineOptionsHtml}
          </select>
          <input type="text" name="items[${idx}][medicine_name]" class="form-control form-control-sm mt-1 rx-medicine-name" placeholder="Medicine name *" required>
        </td>
        <td>
          <select name="items[${idx}][dosage]" class="form-select form-select-sm rx-dosage-select">
            <option value="">Select Dosage</option>
            ${dosageOptionsHtml}
          </select>
        </td>
        <td>
          <select name="items[${idx}][dose_interval]" class="form-select form-select-sm rx-interval-select">
            <option value="">Select Interval</option>
            ${intervalOptionsHtml}
          </select>
        </td>
        <td>
          <select name="items[${idx}][dose_duration]" class="form-select form-select-sm rx-duration-select">
            <option value="">Select Duration</option>
            ${durationOptionsHtml}
          </select>
        </td>
        <td><input type="text" name="items[${idx}][instruction]" class="form-control form-control-sm" placeholder="e.g. After meal"></td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-rx-row" title="Remove">
            <i class="ri-close-line"></i>
          </button>
        </td>
      `;
      body.appendChild(tr);
      bindRow(tr);
      updateRemoveButtons();
    });

    ['visitDoneForm', 'prescriptionForm'].forEach(function (id) {
      const form = document.getElementById(id);
      if (!form) return;
      form.addEventListener('submit', function () {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.querySelector('.spinner-border')?.classList.remove('d-none');
          btn.querySelector('.btn-icon')?.classList.add('d-none');
        }
      });
    });
  });
</script>
@endpush
