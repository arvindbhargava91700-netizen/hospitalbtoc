<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prescription - Appointment #{{ $appointment->id }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f6fa; font-family:Arial, Helvetica, sans-serif; color:#1e293b;">
  @php
    $primary = $setting?->primary_color ?: '#0f766e';
    $secondary = $setting?->secondary_color ?: '#1d2a4d';
    $siteName = $setting?->site_name ?: 'Max Cure Hospital';
    $phone = $setting?->phone ?: '9305196507';
    $email = $setting?->email ?: 'support@maxcurehospital.com';
    $address = $setting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022';
  @endphp

  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f6fa; padding:28px 12px;">
    <tr>
      <td align="center">
        <table width="640" cellpadding="0" cellspacing="0" border="0" style="max-width:640px; width:100%; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(15,23,42,0.08);">
          <!-- Header -->
          <tr>
            <td style="background:{{ $secondary }}; background-image:linear-gradient(135deg, {{ $secondary }} 0%, {{ $primary }} 100%); padding:28px; text-align:center;">
              <div style="display:inline-block; width:50px; height:50px; line-height:50px; border-radius:50%; background:rgba(255,255,255,0.2); color:#ffffff; font-size:24px; font-weight:bold; margin-bottom:8px;">
                Rx
              </div>
              <h1 style="margin:0; font-size:22px; font-weight:800; color:#ffffff; letter-spacing:0.4px;">
                {{ $siteName }}
              </h1>
              <p style="margin:6px 0 0; font-size:13px; color:rgba(255,255,255,0.9);">
                Digital Prescription &middot; {{ $prescription->prescription_no ?: ('RX-' . str_pad((string) $prescription->id, 4, '0', STR_PAD_LEFT)) }} &middot; Appointment #{{ str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT) }}
              </p>
            </td>
          </tr>

          <!-- Greeting & Summary -->
          <tr>
            <td style="padding:24px 28px 14px;">
              <p style="margin:0 0 8px; font-size:16px; font-weight:700; color:#0f172a;">
                Hello {{ $appointment->patient_name }},
              </p>
              <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#475569;">
                Your doctor has issued your prescription. Please review the prescribed medicines and advice carefully:
              </p>

              <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; font-size:13px;">
                <tr>
                  <td style="padding:10px 14px; border-bottom:1px solid #e2e8f0; width:50%;">
                    <span style="color:#64748b;">Doctor:</span><br>
                    <strong style="color:#0f172a;">{{ $doctor?->name ?? $appointment->doctor_name }}</strong>
                  </td>
                  <td style="padding:10px 14px; border-bottom:1px solid #e2e8f0; width:50%;">
                    <span style="color:#64748b;">Department:</span><br>
                    <strong style="color:#0f172a;">{{ $appointment->department }}</strong>
                  </td>
                </tr>
                <tr>
                  <td style="padding:10px 14px;">
                    <span style="color:#64748b;">Patient:</span><br>
                    <strong style="color:#0f172a;">{{ $appointment->patient_name }}</strong>
                  </td>
                  <td style="padding:10px 14px;">
                    <span style="color:#64748b;">Date:</span><br>
                    <strong style="color:#0f172a;">{{ now()->format('d M Y, h:i A') }}</strong>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Prescribed Medicines Table -->
          <tr>
            <td style="padding:6px 28px 18px;">
              <h3 style="margin:0 0 10px; font-size:15px; color:{{ $secondary }};">Prescribed Medicines</h3>
              <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #e2e8f0; font-size:12.5px;">
                <thead>
                  <tr style="background:{{ $primary }}; color:#ffffff;">
                    <th align="left" style="padding:9px 8px; border:1px solid {{ $primary }}; width:28px;">#</th>
                    <th align="left" style="padding:9px 8px; border:1px solid {{ $primary }};">Medicine</th>
                    <th align="left" style="padding:9px 8px; border:1px solid {{ $primary }};">Dosage</th>
                    <th align="left" style="padding:9px 8px; border:1px solid {{ $primary }};">Interval</th>
                    <th align="left" style="padding:9px 8px; border:1px solid {{ $primary }};">Duration</th>
                    <th align="left" style="padding:9px 8px; border:1px solid {{ $primary }};">Note</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($prescription->items as $idx => $item)
                    <tr style="background:{{ $idx % 2 === 1 ? '#f8fafc' : '#ffffff' }};">
                      <td style="padding:9px 8px; border:1px solid #e2e8f0;">{{ $idx + 1 }}</td>
                      <td style="padding:9px 8px; border:1px solid #e2e8f0; font-weight:700; color:#0f172a;">{{ $item->medicine_name }}</td>
                      <td style="padding:9px 8px; border:1px solid #e2e8f0;">{{ $item->dosage ?: '—' }}</td>
                      <td style="padding:9px 8px; border:1px solid #e2e8f0;">{{ $item->dose_interval ?: '—' }}</td>
                      <td style="padding:9px 8px; border:1px solid #e2e8f0;">{{ $item->dose_duration ?: '—' }}</td>
                      <td style="padding:9px 8px; border:1px solid #e2e8f0; color:#475569;">{{ $item->instruction ?: '—' }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </td>
          </tr>

          <!-- Doctor Notes -->
          @if ($prescription->notes)
            <tr>
              <td style="padding:0 28px 20px;">
                <div style="background:#f8fafc; border-left:4px solid {{ $primary }}; border-radius:8px; padding:12px 16px; font-size:13px; line-height:1.6; color:#334155;">
                  <strong style="color:#0f172a; display:block; margin-bottom:4px;">Doctor Notes / Diagnosis / Advice:</strong>
                  {!! nl2br(e($prescription->notes)) !!}
                </div>
              </td>
            </tr>
          @endif

          <!-- CTA -->
          <tr>
            <td align="center" style="padding:0 28px 26px;">
              <a href="tel:{{ $phone }}" style="display:inline-block; background:{{ $primary }}; color:#ffffff; text-decoration:none; font-size:13.5px; font-weight:700; padding:11px 24px; border-radius:999px;">
                In-House Pharmacy / Helpline: {{ $phone }}
              </a>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:16px 28px; text-align:center; font-size:12px; line-height:1.6; color:#64748b;">
              <strong style="color:#334155;">{{ $siteName }}</strong><br>
              {{ $address }}<br>
              Email: <a href="mailto:{{ $email }}" style="color:{{ $primary }}; text-decoration:none;">{{ $email }}</a> &middot; Phone: {{ $phone }}
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
