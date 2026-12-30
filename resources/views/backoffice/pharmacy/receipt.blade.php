<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Receipt — {{ $bill->bill_no }}</title>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 13px;
      color: #111827;
      margin: 0;
      padding: 20px;
      background: #f3f4f6;
    }
    .receipt-sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #ffffff;
      padding: 24px 28px;
      border: 1px solid #d1d5db;
    }
    .toolbar {
      max-width: 820px;
      margin: 0 auto 12px;
      display: flex;
      justify-content: flex-end;
      gap: 8px;
    }
    .btn {
      padding: 7px 14px;
      font-size: 13px;
      border: 1px solid #0f766e;
      background: #0f766e;
      color: #fff;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-outline {
      background: #fff;
      color: #374151;
      border-color: #d1d5db;
    }
    .top-contact {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      color: #374151;
      margin-bottom: 8px;
    }
    .letterhead {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      padding-bottom: 10px;
      border-bottom: 3px solid #1e3a5f;
      margin-bottom: 14px;
    }
    .letterhead img {
      height: 68px;
      width: auto;
      object-fit: contain;
    }
    .hospital-info {
      text-align: center;
    }
    .hospital-name {
      margin: 0;
      font-size: 24px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: {{ $webSetting?->primary_color ?? '#b91c1c' }};
      line-height: 1.2;
    }
    .hospital-address {
      margin: 4px 0 0;
      font-size: 12.5px;
      color: #374151;
    }
    .receipt-title {
      text-align: center;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin: 0 0 12px;
      color: #1e3a5f;
    }
    .meta-grid {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 14px;
      line-height: 1.65;
    }
    .meta-right {
      text-align: right;
    }
    table.items-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 6px;
    }
    table.items-table thead th {
      border-top: 2px solid #111827;
      border-bottom: 2px solid #111827;
      padding: 8px 6px;
      font-size: 12.5px;
      text-align: left;
      background: #f9fafb;
    }
    table.items-table tbody td {
      padding: 8px 6px;
      border-bottom: 1px solid #e5e7eb;
      vertical-align: top;
      font-size: 12.5px;
    }
    .text-end {
      text-align: right !important;
    }
    .text-center {
      text-align: center !important;
    }
    .sub-text {
      font-size: 11px;
      color: #4b5563;
      margin-top: 2px;
    }
    .totals-wrap {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-top: 2px solid #111827;
      padding-top: 10px;
      margin-top: 4px;
      gap: 20px;
    }
    .note-box {
      flex: 1;
      font-size: 12px;
      color: #374151;
    }
    table.totals-table {
      width: 280px;
      border-collapse: collapse;
      margin-left: auto;
    }
    table.totals-table th,
    table.totals-table td {
      padding: 5px 6px;
      font-size: 13px;
    }
    table.totals-table th {
      text-align: right;
      font-weight: 700;
    }
    table.totals-table td {
      text-align: right;
      font-weight: 700;
      width: 115px;
    }
    table.totals-table tr.grand-row th,
    table.totals-table tr.grand-row td {
      border-top: 1px solid #d1d5db;
      padding-top: 7px;
      font-size: 14px;
    }
    table.totals-table tr.due-row th,
    table.totals-table tr.due-row td {
      border-top: 1px solid #111827;
      padding-top: 7px;
      color: #b91c1c;
      font-size: 14px;
    }
    .signature-row {
      display: flex;
      justify-content: space-between;
      margin-top: 48px;
      font-size: 12px;
      color: #374151;
    }
    .signature-box {
      border-top: 1px solid #6b7280;
      padding-top: 4px;
      min-width: 160px;
      text-align: center;
    }
    @media print {
      body {
        background: #fff;
        padding: 0;
      }
      .toolbar {
        display: none !important;
      }
      .receipt-sheet {
        border: none;
        padding: 10px 14px;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <button type="button" class="btn btn-outline" onclick="window.close()">Close</button>
    <button type="button" class="btn" onclick="window.print()">Print Receipt</button>
  </div>

  <div class="receipt-sheet">
    {{-- Top Contact Row --}}
    <div class="top-contact">
      <div><strong>Email:</strong> {{ $webSetting?->email ?? 'support@maxcurehospital.com' }}</div>
      <div><strong>Mob.:</strong> {{ $webSetting?->phone ?? '9305196507' }}</div>
    </div>

    {{-- Hospital Letterhead --}}
    <div class="letterhead">
      <img src="{{ asset($webSetting?->logo ?: 'images/logo.webp') }}" alt="{{ $webSetting?->site_name ?? 'Max Cure Hospital' }}">
      <div class="hospital-info">
        <h1 class="hospital-name">{{ $webSetting?->site_name ?? 'Max Cure Hospital' }}</h1>
        <p class="hospital-address">
          <strong>Add.:</strong> {{ $webSetting?->address ?? 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022' }}
        </p>
      </div>
    </div>

    <div class="receipt-title">Pharmacy Bill Receipt</div>

    {{-- Bill & Patient Meta --}}
    <div class="meta-grid">
      <div>
        <div><strong>Bill No:</strong> {{ $bill->bill_no }}</div>
        <div>
          <strong>Patient:</strong> {{ strtoupper($bill->patient_name) }}
          @if ($patient?->id)
            ({{ $patient->id }})
          @endif
        </div>
        <div><strong>Case ID:</strong> {{ $bill->case_id ?: '—' }}</div>
        @if ($bill->prescription_no)
          <div><strong>Prescription No:</strong> {{ $bill->prescription_no }}</div>
        @endif
        <div><strong>Age:</strong> {{ $patient?->age !== null ? $patient->age . ' Year' : '—' }}</div>
        <div><strong>Gender:</strong> {{ $patient?->gender ?: '—' }}</div>
        @if ($patient?->phone)
          <div><strong>Phone:</strong> {{ $patient->phone }}</div>
        @endif
        <div><strong>Doctor:</strong> {{ $bill->doctor_name ?: ($bill->doctor?->name ?? '—') }}</div>
      </div>

      <div class="meta-right">
        <div><strong>Date:</strong> {{ $bill->bill_date?->format('d/m/Y h:i A') }}</div>
        <div><strong>Payment Mode:</strong> {{ $bill->payment_mode }}</div>
        <div><strong>Status:</strong> {{ $bill->balance_amount > 0 ? 'Partial / Due' : 'Paid' }}</div>
      </div>
    </div>

    {{-- Items Table --}}
    <table class="items-table">
      <thead>
        <tr>
          <th style="width: 34px;">#</th>
          <th>Medicine Name</th>
          <th class="text-center" style="width: 95px;">Batch No</th>
          <th class="text-center" style="width: 90px;">Expiry</th>
          <th class="text-end" style="width: 55px;">Qty</th>
          <th class="text-end" style="width: 95px;">Rate (₹)</th>
          <th class="text-end" style="width: 105px;">Tax (%)</th>
          <th class="text-end" style="width: 105px;">Amount (₹)</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($bill->items as $index => $item)
          @php
            $itemTaxAmount = round(((float) $item->amount * (float) $item->tax_percent) / 100, 2);
          @endphp
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>
              <strong>{{ $item->medicine?->name ?? 'Medicine' }}</strong>
              @if ($item->category?->name)
                <div class="sub-text">({{ $item->category->name }})</div>
              @endif
            </td>
            <td class="text-center">{{ $item->batch_no }}</td>
            <td class="text-center">{{ $item->expiry_date?->format('d/m/Y') ?? '—' }}</td>
            <td class="text-end">{{ $item->quantity }}</td>
            <td class="text-end">{{ number_format((float) $item->sale_price, 2) }}</td>
            <td class="text-end">{{ number_format($itemTaxAmount, 2) }} ({{ number_format((float) $item->tax_percent, 2) }}%)</td>
            <td class="text-end">{{ number_format((float) $item->amount, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    {{-- Totals Section --}}
    <div class="totals-wrap">
      <div class="note-box">
        @if ($bill->note)
          <strong>Note:</strong> {{ $bill->note }}
        @endif
      </div>

      <table class="totals-table">
        <tr>
          <th>Total</th>
          <td>₹{{ number_format((float) $bill->total_amount, 2) }}</td>
        </tr>
        <tr>
          <th>Discount @if($bill->discount_percent > 0)({{ number_format((float) $bill->discount_percent, 2) }}%)@endif</th>
          <td>₹{{ number_format((float) $bill->discount_amount, 2) }}</td>
        </tr>
        <tr>
          <th>Tax</th>
          <td>₹{{ number_format((float) $bill->tax_amount, 2) }}</td>
        </tr>
        <tr class="grand-row">
          <th>Net Amount</th>
          <td>₹{{ number_format((float) $bill->net_amount, 2) }}</td>
        </tr>
        <tr>
          <th>Paid</th>
          <td style="color: #15803d;">₹{{ number_format((float) $bill->paid_amount, 2) }}</td>
        </tr>
        <tr class="due-row">
          <th>Total Due</th>
          <td>₹{{ number_format((float) $bill->balance_amount, 2) }}</td>
        </tr>
      </table>
    </div>

    <div class="signature-row">
      <div class="signature-box">Patient / Receiver Signature</div>
      <div class="signature-box">Authorized Signatory</div>
    </div>
  </div>
</body>
</html>
