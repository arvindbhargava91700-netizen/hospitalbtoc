@extends('backoffice.layouts.app')

@section('title', 'Medicine Purchase List - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Pharmacy / Medicine Purchase List')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('backoffice.pharmacy.medicines') }}" class="btn btn-outline-secondary btn-sm" title="Back to Medicines Stock">
          <i class="ri-arrow-left-line"></i>
        </a>
        <h5 class="card-title mb-0">Medicine Purchase List</h5>
      </div>
      <a href="{{ route('backoffice.pharmacy.purchases.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="ri-add-line me-1"></i> Purchase Medicine
      </a>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.pharmacy.purchases') }}" class="row g-2 align-items-center mb-3">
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
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Purchase no, bill no, supplier..." style="width: 210px;">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.pharmacy.purchases') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
          @include('backoffice.pharmacy.partials.export-buttons', ['type' => 'purchases', 'search' => $search])
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr class="text-nowrap">
              <th>Pharmacy Purchase No</th>
              <th>Purchase Date</th>
              <th>Bill No</th>
              <th>Supplier Name</th>
              <th class="text-end">Total (₹)</th>
              <th class="text-end">Tax (₹)</th>
              <th class="text-end">Discount (₹)</th>
              <th class="text-end">Net Amount (₹)</th>
              <th class="text-end" style="width: 110px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($purchases as $purchase)
              <tr>
                <td class="fw-semibold text-primary">{{ $purchase->purchase_no }}</td>
                <td>{{ $purchase->purchase_date?->format('d/m/Y h:i A') }}</td>
                <td>{{ $purchase->bill_no ?: '—' }}</td>
                <td>{{ $purchase->supplier?->supplier_name ?? '—' }}</td>
                <td class="text-end">{{ number_format($purchase->total_amount, 2) }}</td>
                <td class="text-end">{{ number_format($purchase->tax_amount, 2) }}</td>
                <td class="text-end">{{ number_format($purchase->discount_amount, 2) }}</td>
                <td class="text-end fw-semibold">{{ number_format($purchase->net_amount, 2) }}</td>
                <td class="text-end text-nowrap">
                  <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#viewPurchaseModal-{{ $purchase->id }}" title="View Details">
                    <i class="ri-eye-line"></i>
                  </button>
                  <form method="POST" action="{{ route('backoffice.pharmacy.purchases.destroy', $purchase) }}" class="d-inline" onsubmit="return confirm('Delete this purchase? Stock will be adjusted.');">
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
                    <i class="ri-shopping-cart-2-line" style="font-size: 2rem;"></i>
                  </div>
                  <h6 class="text-dark mb-1">No data available in table</h6>
                  <p class="text-muted small mb-0">
                    <i class="ri-arrow-left-line text-primary me-1"></i>Add a new record or search with different criteria.
                  </p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of {{ $purchases->total() }} entries
        </div>
        <div>
          {{ $purchases->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>

  {{-- View Purchase Details Modals --}}
  @foreach ($purchases as $purchase)
    <div class="modal fade" id="viewPurchaseModal-{{ $purchase->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title mb-0 text-white">Purchase Details — {{ $purchase->purchase_no }}</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3 mb-3 small">
              <div class="col-md-3"><strong>Supplier:</strong> {{ $purchase->supplier?->supplier_name ?? '—' }}</div>
              <div class="col-md-3"><strong>Bill No:</strong> {{ $purchase->bill_no ?: '—' }}</div>
              <div class="col-md-3"><strong>Purchase Date:</strong> {{ $purchase->purchase_date?->format('d/m/Y h:i A') }}</div>
              <div class="col-md-3"><strong>Payment Mode:</strong> {{ $purchase->payment_mode }}</div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-sm align-middle mb-3" style="font-size: 0.82rem;">
                <thead class="table-light">
                  <tr>
                    <th>Medicine</th>
                    <th>Batch No</th>
                    <th>Expiry</th>
                    <th class="text-end">MRP (₹)</th>
                    <th class="text-end">Sale Price (₹)</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Purchase Price (₹)</th>
                    <th class="text-end">Tax %</th>
                    <th class="text-end">Amount (₹)</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($purchase->items as $item)
                    <tr>
                      <td>{{ $item->medicine?->name ?? '—' }}</td>
                      <td>{{ $item->batch_no }}</td>
                      <td>{{ $item->expiry_date?->format('d/m/Y') }}</td>
                      <td class="text-end">{{ number_format($item->mrp, 2) }}</td>
                      <td class="text-end">{{ number_format($item->sale_price, 2) }}</td>
                      <td class="text-end">{{ $item->quantity }}</td>
                      <td class="text-end">{{ number_format($item->purchase_price, 2) }}</td>
                      <td class="text-end">{{ number_format($item->tax_percent, 2) }}%</td>
                      <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="row">
              <div class="col-md-6 small">
                @if ($purchase->note)
                  <p class="mb-1"><strong>Note:</strong> {{ $purchase->note }}</p>
                @endif
                @if ($purchase->payment_note)
                  <p class="mb-1"><strong>Payment Note:</strong> {{ $purchase->payment_note }}</p>
                @endif
                @if ($purchase->document)
                  <a href="{{ asset($purchase->document) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                    <i class="ri-attachment-2 me-1"></i> View Attached Document
                  </a>
                @endif
              </div>
              <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0 ms-auto" style="max-width: 280px;">
                  <tr><th>Total (₹)</th><td class="text-end">{{ number_format($purchase->total_amount, 2) }}</td></tr>
                  <tr><th>Discount ({{ $purchase->discount_percent }}%)</th><td class="text-end">{{ number_format($purchase->discount_amount, 2) }}</td></tr>
                  <tr><th>Tax (₹)</th><td class="text-end">{{ number_format($purchase->tax_amount, 2) }}</td></tr>
                  <tr class="border-top"><th class="fs-6">Net Amount (₹)</th><td class="text-end fw-bold fs-6">{{ number_format($purchase->net_amount, 2) }}</td></tr>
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
  @endforeach
@endsection
