@extends('backoffice.layouts.app')

@section('title', 'Generate Pharmacy Bill - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Pharmacy / Generate Bill')

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
  <style>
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
      color: #212529;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 29px;
    }
    .select2-dropdown {
      font-size: 0.82rem;
      z-index: 1060;
    }
    .select2-container {
      width: 100% !important;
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

  <form method="POST" action="{{ route('backoffice.pharmacy.bills.store') }}" id="billForm">
    @csrf

    <div class="card">
      {{-- Top Patient & Prescription Bar --}}
      <div class="card-header bg-primary text-white py-3">
        <div class="row g-2 align-items-center">
          <div class="col-md-5 d-flex align-items-center gap-2">
            <a href="{{ route('backoffice.pharmacy.index') }}" class="btn btn-sm btn-light" title="Back to Pharmacy Bill">
              <i class="ri-arrow-left-line"></i>
            </a>
            <div class="flex-grow-1">
              <select name="patient_name" id="patient_name" class="form-select form-select-sm select2-patient" required>
                <option value="">Select Patient *</option>
                @foreach ($patients as $patientName)
                  <option value="{{ $patientName }}" {{ old('patient_name') === $patientName ? 'selected' : '' }}>
                    {{ $patientName }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-auto">
            <button type="button" id="newPatientBtn" class="btn btn-sm btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#addPatientModal">
              <i class="ri-add-line me-1"></i> Add Patient
            </button>
          </div>
          <div class="col-md-4 ms-md-auto">
            <div class="input-group input-group-sm">
              <input type="text" id="prescription_no" name="prescription_no" value="{{ old('prescription_no') }}" class="form-control" placeholder="Prescription No (e.g. RX-0001)">
              <button type="button" id="lookupRxBtn" class="btn btn-light border" title="Fetch Prescription">
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                <i class="ri-search-line text-primary btn-icon"></i>
              </button>
            </div>
            <div id="rxLookupStatus" class="small mt-1 d-none"></div>
          </div>
        </div>
      </div>

      {{-- Bill Meta Row --}}
      <div class="bg-light border-bottom px-4 py-2 d-flex flex-wrap align-items-center justify-content-between gap-3 small">
        <div class="d-flex flex-wrap align-items-center gap-3">
          <span><strong>Bill No:</strong> <span class="text-primary fw-bold">{{ $nextBillNo }}</span></span>
          <div class="d-flex align-items-center gap-2">
            <label for="case_id" class="fw-semibold mb-0">Case ID</label>
            <input type="text" id="case_id" name="case_id" value="{{ old('case_id') }}" class="form-control form-control-sm" style="width: 130px;" placeholder="Optional">
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <label for="bill_date" class="fw-semibold mb-0">Date</label>
          <input type="datetime-local" id="bill_date" name="bill_date" value="{{ old('bill_date', now()->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm" style="width: 195px;" required>
        </div>
      </div>

      <div class="card-body">
        {{-- Medicine Items Table --}}
        <div class="table-responsive mb-3">
          <table class="table table-bordered align-middle mb-0" id="billItemsTable" style="min-width: 1120px; font-size: 0.82rem;">
            <thead class="table-light text-nowrap">
              <tr>
                <th style="width: 160px;">Medicine Category <span class="text-danger">*</span></th>
                <th style="width: 190px;">Medicine Name <span class="text-danger">*</span></th>
                <th style="width: 150px;">Batch No <span class="text-danger">*</span></th>
                <th style="width: 135px;">Expiry Date <span class="text-danger">*</span></th>
                <th style="width: 150px;">Quantity <span class="text-danger">*</span> | Available Qty</th>
                <th style="width: 115px;">Sale Price (₹) <span class="text-danger">*</span></th>
                <th style="width: 95px;">Tax (%)</th>
                <th style="width: 110px;">Amount (₹) <span class="text-danger">*</span></th>
                <th style="width: 45px;"></th>
              </tr>
            </thead>
            <tbody id="billItemsBody">
              <tr class="bill-row">
                <td>
                  <select name="items[0][medicine_category_id]" class="form-select form-select-sm category-select" required>
                    <option value="">Select</option>
                    @foreach ($categories as $category)
                      <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <select name="items[0][medicine_id]" class="form-select form-select-sm medicine-select" required>
                    <option value="">Select</option>
                    @foreach ($medicines as $med)
                      <option value="{{ $med->id }}"
                              data-category="{{ $med->medicine_category_id }}"
                              data-tax="{{ $med->tax ?? 0 }}"
                              data-qty="{{ $med->available_qty }}">
                        {{ $med->name }}
                      </option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="text" name="items[0][batch_no]" class="form-control form-control-sm batch-input" list="batchList-0" placeholder="Batch no" required>
                  <datalist id="batchList-0" class="batch-datalist"></datalist>
                </td>
                <td>
                  <input type="date" name="items[0][expiry_date]" class="form-control form-control-sm expiry-input">
                </td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="number" min="1" name="items[0][quantity]" class="form-control qty-input" value="1" required>
                    <span class="input-group-text bg-light fw-semibold avail-qty" title="Available Qty">0</span>
                  </div>
                </td>
                <td>
                  <input type="number" step="0.01" min="0" name="items[0][sale_price]" class="form-control form-control-sm price-input" value="0" required>
                </td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="number" step="0.01" min="0" max="100" name="items[0][tax_percent]" class="form-control tax-input" value="0">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td>
                  <input type="number" step="0.01" min="0" class="form-control form-control-sm amount-input bg-light" value="0.00" readonly>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-row-btn" title="Remove Row" disabled>
                    <i class="ri-close-line"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <button type="button" id="addBillRowBtn" class="btn btn-primary btn-sm mb-4">
          <i class="ri-add-line me-1"></i> Add
        </button>

        {{-- Bottom Section --}}
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="doctor_id" class="form-label fw-semibold small">Hospital Doctor</label>
                <select id="doctor_id" name="doctor_id" class="form-select form-select-sm">
                  <option value="">Select</option>
                  @foreach ($doctors as $doc)
                    <option value="{{ $doc->id }}" data-name="{{ $doc->name }}" {{ old('doctor_id') == $doc->id ? 'selected' : '' }}>
                      {{ $doc->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label for="doctor_name" class="form-label fw-semibold small">Doctor Name</label>
                <input type="text" id="doctor_name" name="doctor_name" value="{{ old('doctor_name') }}" class="form-control form-control-sm" placeholder="Enter doctor name">
              </div>
            </div>
            <div>
              <label for="note" class="form-label fw-semibold small">Note</label>
              <textarea id="note" name="note" rows="3" class="form-control form-control-sm">{{ old('note') }}</textarea>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="border rounded p-3 bg-light">
              <div class="row g-2 align-items-center mb-2">
                <div class="col-5 fw-semibold small">Total (₹)</div>
                <div class="col-7 text-end fw-bold fs-6" id="billTotal">0.00</div>
              </div>
              <div class="row g-2 align-items-center mb-2">
                <div class="col-5 fw-semibold small">Discount (₹)</div>
                <div class="col-3">
                  <div class="input-group input-group-sm">
                    <input type="number" step="0.01" min="0" max="100" id="bill_discount_percent" name="discount_percent" value="{{ old('discount_percent', 0) }}" class="form-control text-end">
                    <span class="input-group-text">%</span>
                  </div>
                </div>
                <div class="col-4 text-end fw-bold fs-6" id="billDiscount">0.00</div>
              </div>
              <div class="row g-2 align-items-center mb-2">
                <div class="col-5 fw-semibold small">Tax (₹)</div>
                <div class="col-7 text-end fw-bold fs-6" id="billTax">0.00</div>
              </div>
              <div class="row g-2 align-items-center pt-2 border-top mb-3">
                <div class="col-5 fw-bold">Net Amount (₹)</div>
                <div class="col-7 text-end fw-bold fs-5 text-primary" id="billNet">0.00</div>
              </div>

              <div class="row g-2">
                <div class="col-md-6">
                  <label for="payment_mode" class="form-label fw-semibold small mb-1">Payment Mode</label>
                  <select id="payment_mode" name="payment_mode" class="form-select form-select-sm" required>
                    @foreach (['Cash', 'Card', 'UPI', 'Bank Transfer', 'Cheque'] as $mode)
                      <option value="{{ $mode }}" {{ old('payment_mode', 'Cash') === $mode ? 'selected' : '' }}>{{ $mode }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="paid_amount" class="form-label fw-semibold small mb-1">Payment Amount (₹) <span class="text-danger">*</span></label>
                  <input type="number" step="0.01" min="0" id="paid_amount" name="paid_amount" value="{{ old('paid_amount', '0.00') }}" class="form-control form-control-sm fw-semibold" required>
                </div>
              </div>
              <div class="mt-2 small text-end text-muted">
                Balance Amount (₹): <strong id="billBalance" class="text-danger">0.00</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card-footer bg-white border-top py-3 d-flex justify-content-end gap-2">
        <button type="button" id="billCalculateBtn" class="btn btn-outline-primary btn-sm">
          <i class="ri-calculator-line me-1"></i> Calculate
        </button>
        <button type="submit" id="saveBillBtn" class="btn btn-primary btn-sm">
          <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
          <i class="ri-save-line me-1 btn-icon"></i>
          <span>Save Bill</span>
        </button>
      </div>
    </div>
  </form>

  {{-- Add Patient Modal --}}
  <div class="modal fade" id="addPatientModal" tabindex="-1" aria-labelledby="addPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="addPatientForm">
          @csrf
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title mb-0 text-white" id="addPatientModalLabel">Add Patient</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div id="addPatientErrors" class="alert alert-danger py-2 px-3 small d-none"></div>

            <div class="mb-3">
              <label for="patient_modal_name" class="form-label fw-semibold small">Patient Name <span class="text-danger">*</span></label>
              <input type="text" id="patient_modal_name" name="name" class="form-control form-control-sm" required maxlength="255" placeholder="Enter patient name">
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="patient_modal_age" class="form-label fw-semibold small">Age</label>
                <input type="number" id="patient_modal_age" name="age" class="form-control form-control-sm" min="0" max="150" placeholder="e.g. 32">
              </div>
              <div class="col-md-6">
                <label for="patient_modal_gender" class="form-label fw-semibold small">Gender</label>
                <select id="patient_modal_gender" name="gender" class="form-select form-select-sm">
                  <option value="">Select Gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label for="patient_modal_phone" class="form-label fw-semibold small">Phone</label>
              <input type="text" id="patient_modal_phone" name="phone" class="form-control form-control-sm" maxlength="50" placeholder="Enter phone number">
            </div>

            <div class="mb-0">
              <label for="patient_modal_email" class="form-label fw-semibold small">Email</label>
              <input type="email" id="patient_modal_email" name="email" class="form-control form-control-sm" maxlength="255" placeholder="Enter email address">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" id="savePatientBtn" class="btn btn-primary btn-sm">
              <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
              <i class="ri-save-line me-1 btn-icon"></i>
              <span>Save Patient</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const batches = @json($batches);
    const allMedicines = @json($medicines);
    const body = document.getElementById('billItemsBody');
    const addBtn = document.getElementById('addBillRowBtn');
    const discountInput = document.getElementById('bill_discount_percent');
    const paidInput = document.getElementById('paid_amount');
    const calcBtn = document.getElementById('billCalculateBtn');
    const doctorSelect = document.getElementById('doctor_id');
    const doctorNameInput = document.getElementById('doctor_name');
    const patientSelect = $('#patient_name');
    const form = document.getElementById('billForm');
    const saveBtn = document.getElementById('saveBillBtn');

    let rowIndex = 1;
    let paidManuallyEdited = false;

    patientSelect.select2({
      placeholder: 'Select Patient *',
      allowClear: true,
      width: '100%'
    });

    const addPatientForm = document.getElementById('addPatientForm');
    const addPatientModalEl = document.getElementById('addPatientModal');
    const addPatientErrors = document.getElementById('addPatientErrors');
    const savePatientBtn = document.getElementById('savePatientBtn');

    if (addPatientForm) {
      addPatientForm.addEventListener('submit', function (e) {
        e.preventDefault();
        addPatientErrors.classList.add('d-none');
        addPatientErrors.innerHTML = '';

        savePatientBtn.disabled = true;
        savePatientBtn.querySelector('.spinner-border')?.classList.remove('d-none');
        savePatientBtn.querySelector('.btn-icon')?.classList.add('d-none');

        const formData = new FormData(addPatientForm);

        fetch("{{ route('backoffice.pharmacy.patients.store') }}", {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': formData.get('_token')
          },
          body: formData
        })
          .then(async function (res) {
            const data = await res.json();
            if (!res.ok) {
              throw data;
            }
            return data;
          })
          .then(function (data) {
            const name = data.patient.name;
            if (patientSelect.find('option').filter(function () { return this.value === name; }).length === 0) {
              const newOption = new Option(name, name, true, true);
              patientSelect.append(newOption);
            } else {
              patientSelect.val(name);
            }
            patientSelect.trigger('change');
            addPatientForm.reset();

            const modalInstance = bootstrap.Modal.getInstance(addPatientModalEl);
            if (modalInstance) modalInstance.hide();
          })
          .catch(function (err) {
            let messages = ['Unable to save patient. Please try again.'];
            if (err && err.errors) {
              messages = Object.values(err.errors).flat();
            } else if (err && err.message) {
              messages = [err.message];
            }
            addPatientErrors.innerHTML = messages.map(m => '<div>' + m + '</div>').join('');
            addPatientErrors.classList.remove('d-none');
          })
          .finally(function () {
            savePatientBtn.disabled = false;
            savePatientBtn.querySelector('.spinner-border')?.classList.add('d-none');
            savePatientBtn.querySelector('.btn-icon')?.classList.remove('d-none');
          });
      });
    }

    const $doctorSelect = $('#doctor_id');
    $doctorSelect.select2({
      placeholder: 'Select Doctor',
      allowClear: true,
      width: '100%'
    });

    $doctorSelect.on('change', function () {
      const opt = this.selectedOptions && this.selectedOptions[0];
      if (opt && opt.dataset.name) {
        doctorNameInput.value = opt.dataset.name;
      } else if (!this.value) {
        doctorNameInput.value = '';
      }
    });

    paidInput.addEventListener('input', function () {
      paidManuallyEdited = true;
      updateBalance();
    });

    function updateBalance() {
      const net = parseFloat(document.getElementById('billNet').textContent) || 0;
      const paid = parseFloat(paidInput.value) || 0;
      const bal = Math.max(0, net - paid);
      document.getElementById('billBalance').textContent = bal.toFixed(2);
    }

    function recalculate() {
      let total = 0;
      let totalTax = 0;

      body.querySelectorAll('.bill-row').forEach(function (row) {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const taxPct = parseFloat(row.querySelector('.tax-input').value) || 0;
        const lineAmount = qty * price;
        const lineTax = (lineAmount * taxPct) / 100;

        row.querySelector('.amount-input').value = lineAmount.toFixed(2);
        total += lineAmount;
        totalTax += lineTax;
      });

      const discountPct = parseFloat(discountInput.value) || 0;
      const discountAmount = (total * discountPct) / 100;
      const netAmount = total - discountAmount + totalTax;

      document.getElementById('billTotal').textContent = total.toFixed(2);
      document.getElementById('billDiscount').textContent = discountAmount.toFixed(2);
      document.getElementById('billTax').textContent = totalTax.toFixed(2);
      document.getElementById('billNet').textContent = netAmount.toFixed(2);

      if (!paidManuallyEdited) {
        paidInput.value = netAmount.toFixed(2);
      }
      updateBalance();
    }

    function populateBatches(row, medId) {
      const datalist = row.querySelector('.batch-datalist');
      datalist.innerHTML = '';
      const medBatches = batches.filter(b => String(b.medicine_id) === String(medId));
      const seen = new Set();
      medBatches.forEach(function (b) {
        if (seen.has(b.batch_no)) return;
        seen.add(b.batch_no);
        const opt = document.createElement('option');
        opt.value = b.batch_no;
        datalist.appendChild(opt);
      });
      if (medBatches.length > 0) {
        const first = medBatches[0];
        row.querySelector('.batch-input').value = first.batch_no;
        row.querySelector('.expiry-input').value = first.expiry_date || '';
        row.querySelector('.price-input').value = first.sale_price || 0;
        if (first.tax_percent) {
          row.querySelector('.tax-input').value = first.tax_percent;
        }
      }
    }

    function rebuildMedicineOptions($medSelect, catId, selectedValue) {
      $medSelect.empty();
      $medSelect.append(new Option('Select', '', false, false));
      allMedicines.forEach(function (med) {
        if (!catId || String(med.medicine_category_id) === String(catId)) {
          const opt = new Option(med.name, med.id, false, String(med.id) === String(selectedValue || ''));
          opt.dataset.category = med.medicine_category_id;
          opt.dataset.tax = med.tax || 0;
          opt.dataset.qty = med.available_qty || 0;
          $medSelect.append(opt);
        }
      });
      $medSelect.trigger('change.select2');
    }

    function updateRemoveButtons() {
      const rows = body.querySelectorAll('.bill-row');
      rows.forEach(row => {
        row.querySelector('.remove-row-btn').disabled = rows.length === 1;
      });
    }

    function bindRowEvents(row) {
      const $catSelect = $(row).find('.category-select');
      const $medSelect = $(row).find('.medicine-select');
      const batchInput = row.querySelector('.batch-input');

      $catSelect.select2({ placeholder: 'Select', allowClear: true, width: '100%' });
      $medSelect.select2({ placeholder: 'Select', allowClear: true, width: '100%' });

      $catSelect.on('change', function () {
        const catId = $(this).val();
        const currentMed = $medSelect.val();
        rebuildMedicineOptions($medSelect, catId, '');
        if (currentMed) {
          row.querySelector('.avail-qty').textContent = '0';
        }
      });

      $medSelect.on('change', function () {
        const selectedVal = $(this).val();
        const med = allMedicines.find(m => String(m.id) === String(selectedVal));
        const availEl = row.querySelector('.avail-qty');
        const qtyInput = row.querySelector('.qty-input');
        if (med) {
          if (String($catSelect.val()) !== String(med.medicine_category_id)) {
            $catSelect.val(med.medicine_category_id).trigger('change.select2');
          }
          const avail = parseInt(med.available_qty || 0, 10);
          availEl.textContent = avail;
          availEl.classList.toggle('text-danger', avail <= 0);
          availEl.classList.toggle('text-success', avail > 0);
          qtyInput.setAttribute('max', avail);
          row.querySelector('.tax-input').value = med.tax || 0;
          populateBatches(row, med.id);
          recalculate();
        } else {
          availEl.textContent = '0';
          availEl.classList.remove('text-danger', 'text-success');
          qtyInput.removeAttribute('max');
        }
      });

      batchInput.addEventListener('change', function () {
        const medId = $medSelect.val();
        const match = batches.find(b => String(b.medicine_id) === String(medId) && b.batch_no === this.value);
        if (match) {
          row.querySelector('.expiry-input').value = match.expiry_date || '';
          row.querySelector('.price-input').value = match.sale_price || 0;
          row.querySelector('.tax-input').value = match.tax_percent || 0;
          recalculate();
        }
      });

      row.querySelectorAll('.qty-input, .price-input, .tax-input').forEach(el => {
        el.addEventListener('input', recalculate);
      });

      row.querySelector('.remove-row-btn').addEventListener('click', function () {
        if (body.querySelectorAll('.bill-row').length > 1) {
          $catSelect.select2('destroy');
          $medSelect.select2('destroy');
          row.remove();
          updateRemoveButtons();
          recalculate();
        }
      });
    }

    const firstRow = body.querySelector('.bill-row');
    bindRowEvents(firstRow);

    const categoryOptionsHtml = `@foreach ($categories as $category)<option value="{{ $category->id }}">{{ e($category->name) }}</option>@endforeach`;
    const medicineOptionsHtml = `@foreach ($medicines as $med)<option value="{{ $med->id }}" data-category="{{ $med->medicine_category_id }}" data-tax="{{ $med->tax ?? 0 }}" data-qty="{{ $med->available_qty }}">{{ e($med->name) }}</option>@endforeach`;

    function appendBillRow() {
      const idx = rowIndex++;
      const newListId = 'batchList-' + idx;
      const tr = document.createElement('tr');
      tr.className = 'bill-row';
      tr.innerHTML = `
        <td>
          <select name="items[${idx}][medicine_category_id]" class="form-select form-select-sm category-select" required>
            <option value="">Select</option>
            ${categoryOptionsHtml}
          </select>
        </td>
        <td>
          <select name="items[${idx}][medicine_id]" class="form-select form-select-sm medicine-select" required>
            <option value="">Select</option>
            ${medicineOptionsHtml}
          </select>
        </td>
        <td>
          <input type="text" name="items[${idx}][batch_no]" class="form-control form-control-sm batch-input" list="${newListId}" placeholder="Batch no" required>
          <datalist id="${newListId}" class="batch-datalist"></datalist>
        </td>
        <td>
          <input type="date" name="items[${idx}][expiry_date]" class="form-control form-control-sm expiry-input">
        </td>
        <td>
          <div class="input-group input-group-sm">
            <input type="number" min="1" name="items[${idx}][quantity]" class="form-control qty-input" value="1" required>
            <span class="input-group-text bg-light fw-semibold avail-qty" title="Available Qty">0</span>
          </div>
        </td>
        <td>
          <input type="number" step="0.01" min="0" name="items[${idx}][sale_price]" class="form-control form-control-sm price-input" value="0" required>
        </td>
        <td>
          <div class="input-group input-group-sm">
            <input type="number" step="0.01" min="0" max="100" name="items[${idx}][tax_percent]" class="form-control tax-input" value="0">
            <span class="input-group-text">%</span>
          </div>
        </td>
        <td>
          <input type="number" step="0.01" min="0" class="form-control form-control-sm amount-input bg-light" value="0.00" readonly>
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-row-btn" title="Remove Row">
            <i class="ri-close-line"></i>
          </button>
        </td>
      `;
      body.appendChild(tr);
      bindRowEvents(tr);
      updateRemoveButtons();
      return tr;
    }

    addBtn.addEventListener('click', appendBillRow);

    // Prescription No Auto-Fetch
    const rxInput = document.getElementById('prescription_no');
    const lookupRxBtn = document.getElementById('lookupRxBtn');
    const rxLookupStatus = document.getElementById('rxLookupStatus');

    function showRxStatus(msg, isError) {
      if (!rxLookupStatus) return;
      rxLookupStatus.textContent = msg;
      rxLookupStatus.className = 'small mt-1 ' + (isError ? 'text-warning' : 'text-white');
    }

    function fetchPrescription() {
      const rxNo = (rxInput?.value || '').trim();
      if (!rxNo) {
        showRxStatus('Please enter a Prescription No.', true);
        return;
      }

      lookupRxBtn.disabled = true;
      lookupRxBtn.querySelector('.spinner-border')?.classList.remove('d-none');
      lookupRxBtn.querySelector('.btn-icon')?.classList.add('d-none');
      showRxStatus('Searching prescription...', false);

      fetch("{{ route('backoffice.pharmacy.prescriptions.lookup') }}?prescription_no=" + encodeURIComponent(rxNo), {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin'
      })
        .then(async function (res) {
          const data = await res.json();
          if (!res.ok) throw data;
          return data;
        })
        .then(function (data) {
          // 1. Auto-select Patient
          if (data.patient_name) {
            const pName = data.patient_name;
            if (patientSelect.find('option').filter(function () { return this.value === pName; }).length === 0) {
              patientSelect.append(new Option(pName, pName, true, true));
            } else {
              patientSelect.val(pName);
            }
            patientSelect.trigger('change');
          }

          // 2. Auto-select Doctor
          if (data.doctor_id) {
            $doctorSelect.val(String(data.doctor_id)).trigger('change');
          }
          if (data.doctor_name) {
            doctorNameInput.value = data.doctor_name;
          }

          // 3. Auto-fill Notes
          const noteEl = document.getElementById('note');
          if (noteEl && data.notes) {
            noteEl.value = data.notes;
          }

          // 4. Auto-fill Prescribed Medicines
          if (Array.isArray(data.items) && data.items.length > 0) {
            // Destroy existing Select2 instances and clear rows
            body.querySelectorAll('.bill-row').forEach(function (row) {
              $(row).find('.category-select, .medicine-select').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) {
                  $(this).select2('destroy');
                }
              });
            });
            body.innerHTML = '';

            let loadedCount = 0;
            data.items.forEach(function (item) {
              const row = appendBillRow();
              if (item.medicine_category_id) {
                $(row).find('.category-select').val(String(item.medicine_category_id)).trigger('change');
              }
              if (item.medicine_id) {
                $(row).find('.medicine-select').val(String(item.medicine_id)).trigger('change');
                loadedCount++;
              }
            });

            recalculate();
            showRxStatus(`Loaded ${data.prescription_no} — ${loadedCount} medicine(s) filled.`, false);
          } else {
            showRxStatus(`Loaded ${data.prescription_no} (no medicines found).`, true);
          }
        })
        .catch(function (err) {
          showRxStatus(err?.message || 'Prescription not found.', true);
        })
        .finally(function () {
          lookupRxBtn.disabled = false;
          lookupRxBtn.querySelector('.spinner-border')?.classList.add('d-none');
          lookupRxBtn.querySelector('.btn-icon')?.classList.remove('d-none');
        });
    }

    lookupRxBtn?.addEventListener('click', fetchPrescription);
    rxInput?.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        fetchPrescription();
      }
    });

    discountInput.addEventListener('input', recalculate);
    calcBtn.addEventListener('click', recalculate);

    form.addEventListener('submit', function (e) {
      recalculate();

      const requestedByMed = {};
      const medNames = {};
      const medAvail = {};

      body.querySelectorAll('.bill-row').forEach(function (row) {
        const medId = $(row).find('.medicine-select').val();
        const qty = parseInt(row.querySelector('.qty-input').value || '0', 10);
        if (!medId) return;
        const med = allMedicines.find(m => String(m.id) === String(medId));
        requestedByMed[medId] = (requestedByMed[medId] || 0) + qty;
        medNames[medId] = med ? med.name : 'Medicine';
        medAvail[medId] = med ? parseInt(med.available_qty || 0, 10) : 0;
      });

      const errors = [];
      Object.keys(requestedByMed).forEach(function (medId) {
        if (requestedByMed[medId] > medAvail[medId]) {
          errors.push(`Insufficient stock for ${medNames[medId]}. Available Qty: ${medAvail[medId]}, Requested Qty: ${requestedByMed[medId]}.`);
        }
      });

      if (errors.length > 0) {
        e.preventDefault();
        alert(errors.join('\n'));
        return;
      }

      if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.querySelector('.spinner-border')?.classList.remove('d-none');
        saveBtn.querySelector('.btn-icon')?.classList.add('d-none');
      }
    });
  });
</script>
@endpush
