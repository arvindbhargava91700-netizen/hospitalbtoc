@extends('backoffice.layouts.app')

@section('title', 'Pharmacy Bill - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Pharmacy / Pharmacy Bill')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h5 class="card-title mb-0">Pharmacy Bill</h5>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('backoffice.pharmacy.bills.create') }}" class="btn btn-primary btn-sm shadow-sm">
          <i class="ri-add-line me-1"></i> Generate Bill
        </a>
        <a href="{{ route('backoffice.pharmacy.medicines') }}" class="btn btn-outline-primary btn-sm shadow-sm">
          <i class="ri-capsule-line me-1"></i> Medicines
        </a>
      </div>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.pharmacy.index') }}" class="row g-2 align-items-center mb-3">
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
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Bill no, patient, doctor..." style="width: 190px;">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.pharmacy.index') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
          @include('backoffice.pharmacy.partials.export-buttons', ['type' => 'bills', 'search' => $search])
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr class="text-nowrap">
              <th>Bill No</th>
              <th>Case ID</th>
              <th>Date</th>
              <th>Patient Name</th>
              <th>Doctor Name</th>
              <th class="text-end">Discount (₹)</th>
              <th class="text-end">Amount (₹)</th>
              <th class="text-end">Paid Amount (₹)</th>
              <th class="text-end">Balance Amount (₹)</th>
              <th class="text-end" style="width: 110px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($bills as $bill)
              <tr>
                <td class="fw-semibold text-primary">{{ $bill->bill_no }}</td>
                <td>{{ $bill->case_id ?: '—' }}</td>
                <td>{{ $bill->bill_date?->format('d/m/Y h:i A') }}</td>
                <td class="fw-semibold text-dark">{{ $bill->patient_name }}</td>
                <td>{{ $bill->doctor_name ?: '—' }}</td>
                <td class="text-end">{{ number_format($bill->discount_amount, 2) }}</td>
                <td class="text-end fw-semibold">{{ number_format($bill->net_amount, 2) }}</td>
                <td class="text-end text-success">{{ number_format($bill->paid_amount, 2) }}</td>
                <td class="text-end {{ $bill->balance_amount > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ number_format($bill->balance_amount, 2) }}</td>
                <td class="text-end text-nowrap">
                  @if ($bill->balance_amount > 0)
                    <button type="button" class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" data-bs-target="#payDueModal-{{ $bill->id }}" title="Pay / Clear Due">
                      <i class="ri-wallet-3-line"></i>
                    </button>
                  @endif
                  <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#viewBillModal-{{ $bill->id }}" title="View Details">
                    <i class="ri-eye-line"></i>
                  </button>
                  <a href="{{ route('backoffice.pharmacy.bills.receipt', $bill) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-1" title="Print Receipt">
                    <i class="ri-printer-line"></i>
                  </a>
                  <form method="POST" action="{{ route('backoffice.pharmacy.bills.destroy', $bill) }}" class="d-inline" onsubmit="return confirm('Delete this bill? Medicine stock will be restored.');">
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
                <td colspan="10" class="text-center py-5">
                  <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary mb-3" style="width: 68px; height: 68px;">
                    <i class="ri-file-list-3-line" style="font-size: 2rem;"></i>
                  </div>
                  <h6 class="text-dark mb-1">No data available in table</h6>
                  <p class="text-muted small mb-0">
                    <i class="ri-arrow-left-line text-primary me-1"></i>Add a new pharmacy bill or search with different criteria.
                  </p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $bills->firstItem() ?? 0 }} to {{ $bills->lastItem() ?? 0 }} of {{ $bills->total() }} entries
        </div>
        <div>
          {{ $bills->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>

  {{-- View Bill Details Modals --}}
  @foreach ($bills as $bill)
    <div class="modal fade" id="viewBillModal-{{ $bill->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title mb-0 text-white">Pharmacy Bill — {{ $bill->bill_no }}</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3 mb-3 small">
              <div class="col-md-3"><strong>Patient:</strong> {{ $bill->patient_name }}</div>
              <div class="col-md-3"><strong>Doctor:</strong> {{ $bill->doctor_name ?: '—' }}</div>
              <div class="col-md-3"><strong>Case ID:</strong> {{ $bill->case_id ?: '—' }}</div>
              <div class="col-md-3"><strong>Prescription No:</strong> {{ $bill->prescription_no ?: '—' }}</div>
              <div class="col-md-3"><strong>Bill Date:</strong> {{ $bill->bill_date?->format('d/m/Y h:i A') }}</div>
              <div class="col-md-3"><strong>Payment Mode:</strong> {{ $bill->payment_mode }}</div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-sm align-middle mb-3" style="font-size: 0.82rem;">
                <thead class="table-light">
                  <tr>
                    <th>Medicine</th>
                    <th>Batch No</th>
                    <th>Expiry</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Sale Price (₹)</th>
                    <th class="text-end">Tax %</th>
                    <th class="text-end">Amount (₹)</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($bill->items as $item)
                    <tr>
                      <td>{{ $item->medicine?->name ?? '—' }}</td>
                      <td>{{ $item->batch_no }}</td>
                      <td>{{ $item->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                      <td class="text-end">{{ $item->quantity }}</td>
                      <td class="text-end">{{ number_format($item->sale_price, 2) }}</td>
                      <td class="text-end">{{ number_format($item->tax_percent, 2) }}%</td>
                      <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="row">
              <div class="col-md-6 small">
                @if ($bill->note)
                  <p class="mb-0"><strong>Note:</strong> {{ $bill->note }}</p>
                @endif
              </div>
              <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0 ms-auto" style="max-width: 280px;">
                  <tr><th>Total (₹)</th><td class="text-end">{{ number_format($bill->total_amount, 2) }}</td></tr>
                  <tr><th>Discount ({{ $bill->discount_percent }}%)</th><td class="text-end">{{ number_format($bill->discount_amount, 2) }}</td></tr>
                  <tr><th>Tax (₹)</th><td class="text-end">{{ number_format($bill->tax_amount, 2) }}</td></tr>
                  <tr class="border-top"><th class="fs-6">Net Amount (₹)</th><td class="text-end fw-bold fs-6">{{ number_format($bill->net_amount, 2) }}</td></tr>
                  <tr><th>Paid Amount (₹)</th><td class="text-end text-success">{{ number_format($bill->paid_amount, 2) }}</td></tr>
                  <tr><th>Balance Amount (₹)</th><td class="text-end text-danger">{{ number_format($bill->balance_amount, 2) }}</td></tr>
                </table>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    @if ($bill->balance_amount > 0)
      <div class="modal fade" id="payDueModal-{{ $bill->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <form method="POST" action="{{ route('backoffice.pharmacy.bills.pay-due', $bill) }}" class="pay-due-form">
              @csrf
              <div class="modal-header bg-success text-white">
                <h5 class="modal-title mb-0 text-white">Clear Due — {{ $bill->bill_no }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="bg-light rounded p-3 mb-3 small">
                  <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Patient Name:</span>
                    <strong>{{ $bill->patient_name }}</strong>
                  </div>
                  <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Net Amount:</span>
                    <strong>₹{{ number_format($bill->net_amount, 2) }}</strong>
                  </div>
                  <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Already Paid:</span>
                    <strong class="text-success">₹{{ number_format($bill->paid_amount, 2) }}</strong>
                  </div>
                  <div class="d-flex justify-content-between border-top pt-1 mt-1">
                    <span class="fw-semibold">Pending Due:</span>
                    <strong class="text-danger">₹{{ number_format($bill->balance_amount, 2) }}</strong>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Payment Amount (₹) <span class="text-danger">*</span></label>
                  <input type="number" step="0.01" min="0.01" max="{{ $bill->balance_amount }}" name="amount" value="{{ number_format($bill->balance_amount, 2, '.', '') }}" class="form-control form-control-sm fw-semibold" required>
                </div>

                <div class="mb-0">
                  <label class="form-label fw-semibold small">Payment Mode <span class="text-danger">*</span></label>
                  <select name="payment_mode" class="form-select form-select-sm" required>
                    @foreach (['Cash', 'Card', 'UPI', 'Bank Transfer', 'Cheque'] as $mode)
                      <option value="{{ $mode }}" {{ $bill->payment_mode === $mode ? 'selected' : '' }}>{{ $mode }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success btn-sm btn-pay-submit">
                  <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                  <i class="ri-check-double-line me-1 btn-icon"></i>
                  <span>Pay Due</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endif
  @endforeach
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.pay-due-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        const btn = form.querySelector('.btn-pay-submit');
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
