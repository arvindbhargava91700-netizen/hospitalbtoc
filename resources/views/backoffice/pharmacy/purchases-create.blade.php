@extends('backoffice.layouts.app')

@section('title', 'Purchase Medicine - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Pharmacy / Purchase Medicine')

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
    .supplier-select-wrap {
      min-width: 190px;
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

  <form method="POST" action="{{ route('backoffice.pharmacy.purchases.store') }}" enctype="multipart/form-data" id="purchaseForm">
    @csrf

    <div class="card">
      <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
          <a href="{{ route('backoffice.pharmacy.purchases') }}" class="btn btn-outline-secondary btn-sm" title="Back to Purchase List">
            <i class="ri-arrow-left-line"></i>
          </a>
          <h5 class="card-title mb-0">Purchase Medicine</h5>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
          <div class="d-flex align-items-center gap-2">
            <label for="bill_no" class="small fw-semibold mb-0 text-nowrap">Bill No</label>
            <input type="text" id="bill_no" name="bill_no" value="{{ $nextBillNo }}" class="form-control form-control-sm bg-light fw-semibold text-primary" style="width: 130px;" readonly>
          </div>
          <div class="d-flex align-items-center gap-2">
            <label for="medicine_supplier_id" class="small fw-semibold mb-0 text-nowrap">Supplier <span class="text-danger">*</span></label>
            <div class="supplier-select-wrap">
              <select id="medicine_supplier_id" name="medicine_supplier_id" class="form-select form-select-sm" required>
                <option value="">Select Supplier</option>
                @foreach ($suppliers as $supplier)
                  <option value="{{ $supplier->id }}" {{ old('medicine_supplier_id') == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->supplier_name }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <label for="purchase_date" class="small fw-semibold mb-0 text-nowrap">Purchase Date</label>
            <input type="datetime-local" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', now()->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm" style="width: 195px;" required>
          </div>
        </div>
      </div>

      <div class="card-body">
        {{-- Multi-Row Medicine Items --}}
        <div class="table-responsive mb-4">
          <table class="table table-bordered align-middle mb-0" id="purchaseItemsTable" style="min-width: 1320px; font-size: 0.82rem;">
            <thead class="table-light text-nowrap">
              <tr>
                <th style="width: 140px;">Medicine Category <span class="text-danger">*</span></th>
                <th style="width: 155px;">Medicine Name <span class="text-danger">*</span></th>
                <th style="width: 105px;">Batch No <span class="text-danger">*</span></th>
                <th style="width: 135px;">Expiry Date <span class="text-danger">*</span></th>
                <th style="width: 90px;">MRP (₹) <span class="text-danger">*</span></th>
                {{-- <th style="width: 100px;">Batch Amount (₹)</th> --}}
                <th style="width: 95px;">Sale Price (₹) <span class="text-danger">*</span></th>
                <th style="width: 90px;">Packing Qty</th>
                <th style="width: 80px;">Quantity <span class="text-danger">*</span></th>
                <th style="width: 105px;">Purchase Price (₹) <span class="text-danger">*</span></th>
                <th style="width: 95px;">Tax (%) <span class="text-danger">*</span></th>
                <th style="width: 105px;">Amount (₹) <span class="text-danger">*</span></th>
                <th style="width: 45px;" class="text-center">
                  <button type="button" id="addRowBtn" class="btn btn-primary btn-sm py-0 px-2" title="Add Row">
                    <i class="ri-add-line"></i>
                  </button>
                </th>
              </tr>
            </thead>
            <tbody id="purchaseItemsBody">
              <tr class="purchase-row">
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
                      <option value="{{ $med->id }}" data-category="{{ $med->medicine_category_id }}" data-tax="{{ $med->tax ?? 0 }}" data-packing="{{ $med->unit_packing }}">
                        {{ $med->name }}
                      </option>
                    @endforeach
                  </select>
                </td>
                <td><input type="text" name="items[0][batch_no]" class="form-control form-control-sm" required></td>
                <td><input type="date" name="items[0][expiry_date]" class="form-control form-control-sm" required></td>
                <td><input type="number" step="0.01" min="0" name="items[0][mrp]" class="form-control form-control-sm" required></td>
                {{-- <td><input type="number" step="0.01" min="0" name="items[0][batch_amount]" class="form-control form-control-sm"></td> --}}
                <td><input type="number" step="0.01" min="0" name="items[0][sale_price]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="items[0][packing_qty]" class="form-control form-control-sm packing-input"></td>
                <td><input type="number" min="1" name="items[0][quantity]" class="form-control form-control-sm qty-input" value="1" required></td>
                <td><input type="number" step="0.01" min="0" name="items[0][purchase_price]" class="form-control form-control-sm price-input" required></td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="number" step="0.01" min="0" max="100" name="items[0][tax_percent]" class="form-control tax-input" value="0" required>
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td><input type="number" step="0.01" min="0" name="items[0][amount]" class="form-control form-control-sm amount-input bg-light" value="0.00" readonly required></td>
                <td class="text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-row-btn" title="Remove Row" disabled>
                    <i class="ri-close-line"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        @if ($medicines->isEmpty())
          <div class="alert alert-warning small py-2 mb-4">
            <i class="ri-information-line me-1"></i>
            No medicines found in stock yet. <a href="{{ route('backoffice.pharmacy.medicines') }}" class="alert-link">Add a medicine first</a> to select it here.
          </div>
        @endif

        {{-- Bottom Section: Note/Document & Totals/Payment --}}
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="mb-3">
              <label for="note" class="form-label fw-semibold small">Note</label>
              <textarea id="note" name="note" rows="3" class="form-control form-control-sm">{{ old('note') }}</textarea>
            </div>
            <div>
              <label for="document" class="form-label fw-semibold small">Attach Document</label>
              <input type="file" id="document" name="document" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
              <small class="text-muted">Allowed: JPG, JPEG, PNG, PDF, DOC, DOCX (max 4 MB)</small>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="border rounded p-3 bg-light">
              <div class="row g-2 align-items-center mb-2">
                <div class="col-5 fw-semibold small">Total (₹)</div>
                <div class="col-7 text-end fw-bold fs-6" id="displayTotal">0.00</div>
              </div>
              <div class="row g-2 align-items-center mb-2">
                <div class="col-5 fw-semibold small">Discount (₹)</div>
                <div class="col-3">
                  <div class="input-group input-group-sm">
                    <input type="number" step="0.01" min="0" max="100" id="discount_percent" name="discount_percent" value="{{ old('discount_percent', 0) }}" class="form-control text-end" placeholder="0">
                    <span class="input-group-text">%</span>
                  </div>
                </div>
                <div class="col-4 text-end fw-bold fs-6" id="displayDiscount">0.00</div>
              </div>
              <div class="row g-2 align-items-center mb-2">
                <div class="col-5 fw-semibold small">Tax (₹)</div>
                <div class="col-7 text-end fw-bold fs-6" id="displayTax">0.00</div>
              </div>
              <div class="row g-2 align-items-center pt-2 border-top mb-3">
                <div class="col-5 fw-bold">Net Amount (₹)</div>
                <div class="col-7 text-end fw-bold fs-5 text-primary" id="displayNet">0.00</div>
              </div>

              <div class="row g-2 mb-2">
                <div class="col-md-6">
                  <label for="payment_mode" class="form-label fw-semibold small mb-1">Payment Mode</label>
                  <select id="payment_mode" name="payment_mode" class="form-select form-select-sm" required>
                    @foreach (['Cash', 'Card', 'UPI', 'Bank Transfer', 'Cheque'] as $mode)
                      <option value="{{ $mode }}" {{ old('payment_mode', 'Cash') === $mode ? 'selected' : '' }}>{{ $mode }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="payment_amount" class="form-label fw-semibold small mb-1">Payment Amount (₹)</label>
                  <input type="text" id="payment_amount" class="form-control form-control-sm bg-white fw-semibold" value="0.00" readonly>
                </div>
              </div>
              <div>
                <label for="payment_note" class="form-label fw-semibold small mb-1">Payment Note</label>
                <textarea id="payment_note" name="payment_note" rows="2" class="form-control form-control-sm">{{ old('payment_note') }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card-footer bg-white border-top py-3 d-flex justify-content-end gap-2">
        <button type="button" id="calculateBtn" class="btn btn-outline-primary btn-sm">
          <i class="ri-calculator-line me-1"></i> Calculate
        </button>
        <button type="submit" id="savePurchaseBtn" class="btn btn-primary btn-sm">
          <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
          <i class="ri-save-line me-1 btn-icon"></i>
          <span>Save</span>
        </button>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const allMedicines = @json($medicines);
    const body = document.getElementById('purchaseItemsBody');
    const addRowBtn = document.getElementById('addRowBtn');
    const discountInput = document.getElementById('discount_percent');
    const calculateBtn = document.getElementById('calculateBtn');
    const form = document.getElementById('purchaseForm');
    const saveBtn = document.getElementById('savePurchaseBtn');

    let rowIndex = 1;

    $('#medicine_supplier_id').select2({
      placeholder: 'Select Supplier',
      allowClear: true,
      width: '100%'
    });

    function rebuildMedicineOptions($medSelect, catId, selectedVal) {
      $medSelect.empty();
      $medSelect.append(new Option('Select', '', false, false));
      allMedicines.forEach(function (med) {
        if (!catId || String(med.medicine_category_id) === String(catId)) {
          $medSelect.append(new Option(med.name, med.id, false, String(med.id) === String(selectedVal || '')));
        }
      });
      $medSelect.trigger('change.select2');
    }

    function recalculate() {
      let total = 0;
      let totalTax = 0;

      body.querySelectorAll('.purchase-row').forEach(function (row) {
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

      document.getElementById('displayTotal').textContent = total.toFixed(2);
      document.getElementById('displayDiscount').textContent = discountAmount.toFixed(2);
      document.getElementById('displayTax').textContent = totalTax.toFixed(2);
      document.getElementById('displayNet').textContent = netAmount.toFixed(2);
      document.getElementById('payment_amount').value = netAmount.toFixed(2);
    }

    function updateRemoveButtons() {
      const rows = body.querySelectorAll('.purchase-row');
      rows.forEach(function (row) {
        row.querySelector('.remove-row-btn').disabled = rows.length === 1;
      });
    }

    function bindRowEvents(row) {
      const $catSelect = $(row).find('.category-select');
      const $medSelect = $(row).find('.medicine-select');

      $catSelect.select2({ placeholder: 'Select', allowClear: true, width: '100%' });
      $medSelect.select2({ placeholder: 'Select', allowClear: true, width: '100%' });

      $catSelect.on('change', function () {
        rebuildMedicineOptions($medSelect, $(this).val(), '');
      });

      $medSelect.on('change', function () {
        const med = allMedicines.find(m => String(m.id) === String($(this).val()));
        if (med) {
          if (String($catSelect.val()) !== String(med.medicine_category_id)) {
            $catSelect.val(med.medicine_category_id).trigger('change.select2');
          }
          if (med.tax !== undefined && med.tax !== null) {
            row.querySelector('.tax-input').value = med.tax;
          }
          if (med.unit_packing) {
            row.querySelector('.packing-input').value = med.unit_packing;
          }
          recalculate();
        }
      });

      row.querySelectorAll('.qty-input, .price-input, .tax-input').forEach(function (el) {
        el.addEventListener('input', recalculate);
      });

      row.querySelector('.remove-row-btn').addEventListener('click', function () {
        if (body.querySelectorAll('.purchase-row').length > 1) {
          $catSelect.select2('destroy');
          $medSelect.select2('destroy');
          row.remove();
          updateRemoveButtons();
          recalculate();
        }
      });
    }

    bindRowEvents(body.querySelector('.purchase-row'));

    const categoryOptionsHtml = `@foreach ($categories as $category)<option value="{{ $category->id }}">{{ e($category->name) }}</option>@endforeach`;
    const medicineOptionsHtml = `@foreach ($medicines as $med)<option value="{{ $med->id }}">{{ e($med->name) }}</option>@endforeach`;

    addRowBtn.addEventListener('click', function () {
      const idx = rowIndex++;
      const tr = document.createElement('tr');
      tr.className = 'purchase-row';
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
        <td><input type="text" name="items[${idx}][batch_no]" class="form-control form-control-sm" required></td>
        <td><input type="date" name="items[${idx}][expiry_date]" class="form-control form-control-sm" required></td>
        <td><input type="number" step="0.01" min="0" name="items[${idx}][mrp]" class="form-control form-control-sm" required></td>
        <td><input type="number" step="0.01" min="0" name="items[${idx}][sale_price]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="items[${idx}][packing_qty]" class="form-control form-control-sm packing-input"></td>
        <td><input type="number" min="1" name="items[${idx}][quantity]" class="form-control form-control-sm qty-input" value="1" required></td>
        <td><input type="number" step="0.01" min="0" name="items[${idx}][purchase_price]" class="form-control form-control-sm price-input" required></td>
        <td>
          <div class="input-group input-group-sm">
            <input type="number" step="0.01" min="0" max="100" name="items[${idx}][tax_percent]" class="form-control tax-input" value="0" required>
            <span class="input-group-text">%</span>
          </div>
        </td>
        <td><input type="number" step="0.01" min="0" name="items[${idx}][amount]" class="form-control form-control-sm amount-input bg-light" value="0.00" readonly required></td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-row-btn" title="Remove Row">
            <i class="ri-close-line"></i>
          </button>
        </td>
      `;
      body.appendChild(tr);
      bindRowEvents(tr);
      updateRemoveButtons();
    });

    discountInput.addEventListener('input', recalculate);
    calculateBtn.addEventListener('click', recalculate);

    form.addEventListener('submit', function () {
      recalculate();
      if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.querySelector('.spinner-border')?.classList.remove('d-none');
        saveBtn.querySelector('.btn-icon')?.classList.add('d-none');
      }
    });
  });
</script>
@endpush
