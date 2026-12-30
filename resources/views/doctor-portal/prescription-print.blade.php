<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $prescription->prescription_no ?: 'Prescription' }} — {{ $appointment->patient_name }}</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: {{ ($isPdf ?? false) ? 'DejaVu Sans, sans-serif' : 'Arial, Helvetica, sans-serif' }};
      font-size: 12.5px;
      color: #111827;
      margin: 0;
      padding: {{ ($isPdf ?? false) ? '14px' : '20px' }};
      background: {{ ($isPdf ?? false) ? '#ffffff' : '#f3f4f6' }};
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
    .sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #ffffff;
      padding: 22px 26px;
      border: {{ ($isPdf ?? false) ? 'none' : '1px solid #d1d5db' }};
    }
    .top-contact {
      width: 100%;
      border-collapse: collapse;
      font-size: 11.5px;
      color: #374151;
      margin-bottom: 6px;
    }
    .letterhead {
      width: 100%;
      border-collapse: collapse;
      border-bottom: 3px solid #1e3a5f;
      padding-bottom: 10px;
      margin-bottom: 14px;
    }
    .letterhead td {
      vertical-align: middle;
      padding-bottom: 10px;
    }
    .hospital-name {
      margin: 0;
      font-size: 22px;
      font-weight: 800;
      text-transform: uppercase;
      color: {{ $webSetting?->primary_color ?? '#0f766e' }};
    }
    .hospital-address {
      margin: 3px 0 0;
      font-size: 11.5px;
      color: #374151;
    }
    .rx-banner {
      text-align: center;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #1e3a5f;
      margin: 0 0 12px;
    }
    .meta-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 14px;
      font-size: 12px;
      line-height: 1.6;
    }
    .meta-table td {
      vertical-align: top;
    }
    .items-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 6px;
    }
    .items-table th {
      background: #0f766e;
      color: #ffffff;
      padding: 8px 7px;
      font-size: 11.5px;
      text-align: left;
      border: 1px solid #0f766e;
    }
    .items-table td {
      padding: 8px 7px;
      border: 1px solid #d1d5db;
      font-size: 11.5px;
      vertical-align: top;
    }
    .items-table tr:nth-child(even) td {
      background: #f9fafb;
    }
    .notes-box {
      margin-top: 16px;
      border-left: 4px solid #0f766e;
      background: #f8fafc;
      padding: 10px 14px;
      font-size: 12px;
      line-height: 1.55;
    }
    .sig-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 48px;
      font-size: 11.5px;
      color: #374151;
    }
    .sig-line {
      border-top: 1px solid #6b7280;
      display: inline-block;
      min-width: 170px;
      padding-top: 4px;
      text-align: center;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none !important; }
      .sheet { border: none; padding: 10px 14px; max-width: 100%; }
    }
  </style>
</head>
<body>
  @php
    $rxNo = $prescription->prescription_no ?: ('RX-' . str_pad((string) $prescription->id, 4, '0', STR_PAD_LEFT));
    $logoPath = public_path($webSetting?->logo ?: 'images/logo.webp');
    $logoSrc = ($isPdf ?? false) ? $logoPath : asset($webSetting?->logo ?: 'images/logo.webp');
  @endphp

  @if (! ($isPdf ?? false))
    <div class="toolbar">
      <button type="button" class="btn btn-outline" onclick="window.close()">Close</button>
      <a href="{{ route('doctor_portal.appointments.prescription.download', $appointment) }}" class="btn btn-outline">Download PDF</a>
      <button type="button" class="btn" onclick="window.print()">Print Prescription</button>
    </div>
  @endif

  <div class="sheet">
    <table class="top-contact">
      <tr>
        <td><strong>Email:</strong> {{ $webSetting?->email ?? 'support@maxcurehospital.com' }}</td>
        <td style="text-align: right;"><strong>Mob.:</strong> {{ $webSetting?->phone ?? '9305196507' }}</td>
      </tr>
    </table>

    <table class="letterhead">
      <tr>
        <td style="width: 78px;">
          @if (! ($isPdf ?? false) || file_exists($logoPath))
            <img src="{{ $logoSrc }}" alt="Logo" style="height: 60px; width: auto;">
          @endif
        </td>
        <td style="text-align: center;">
          <h1 class="hospital-name">{{ $webSetting?->site_name ?? 'Max Cure Hospital' }}</h1>
          <p class="hospital-address"><strong>Add.:</strong> {{ $webSetting?->address ?? 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022' }}</p>
        </td>
        <td style="width: 78px;"></td>
      </tr>
    </table>

    <div class="rx-banner">Medical Prescription (Rx)</div>

    <table class="meta-table">
      <tr>
        <td style="width: 58%;">
          <div><strong>Prescription No:</strong> {{ $rxNo }}</div>
          <div><strong>Appointment ID:</strong> #{{ str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT) }}</div>
          <div><strong>Patient Name:</strong> {{ strtoupper($appointment->patient_name) }}</div>
          <div><strong>Age / Gender:</strong> {{ $patient?->age !== null ? $patient->age . ' Yr' : '—' }} / {{ $patient?->gender ?: '—' }}</div>
          <div><strong>Phone:</strong> {{ $appointment->phone ?: '—' }}</div>
          @if ($appointment->email)
            <div><strong>Email:</strong> {{ $appointment->email }}</div>
          @endif
        </td>
        <td style="width: 42%; text-align: right;">
          <div><strong>Date:</strong> {{ $prescription->updated_at?->format('d/m/Y h:i A') ?? now()->format('d/m/Y h:i A') }}</div>
          <div><strong>Doctor:</strong> {{ $doctor?->name ?? $appointment->doctor_name }}</div>
          @if ($doctor?->qualification)
            <div>{{ $doctor->qualification }}</div>
          @endif
          <div><strong>Department:</strong> {{ $appointment->department }}</div>
        </td>
      </tr>
    </table>

    <table class="items-table">
      <thead>
        <tr>
          <th style="width: 30px;">#</th>
          <th>Medicine Name</th>
          <th style="width: 95px;">Dosage</th>
          <th style="width: 105px;">Interval</th>
          <th style="width: 100px;">Duration</th>
          <th>Instruction / Note</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($prescription->items as $idx => $item)
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td><strong>{{ $item->medicine_name }}</strong></td>
            <td>{{ $item->dosage ?: '—' }}</td>
            <td>{{ $item->dose_interval ?: '—' }}</td>
            <td>{{ $item->dose_duration ?: '—' }}</td>
            <td>{{ $item->instruction ?: '—' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    @if ($prescription->notes)
      <div class="notes-box">
        <strong>Doctor Notes / Diagnosis / Advice:</strong><br>
        {!! nl2br(e($prescription->notes)) !!}
      </div>
    @endif

    <table class="sig-table">
      <tr>
        <td style="text-align: left;">
          <span class="sig-line">Patient Signature</span>
        </td>
        <td style="text-align: right;">
          <span class="sig-line">{{ $doctor?->name ?? 'Doctor Signature' }}</span>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
