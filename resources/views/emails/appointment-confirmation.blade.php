<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Confirmation #{{ $appointment->id }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f6fa; font-family:Arial, Helvetica, sans-serif; color:#1e293b;">
  @php
    $primary = $setting?->primary_color ?: '#0f766e';
    $secondary = $setting?->secondary_color ?: '#1d2a4d';
    $siteName = $setting?->site_name ?: 'Max Cure Hospital';
    $phone = $setting?->phone ?: '9305196507';
    $email = $setting?->email ?: 'support@maxcurehospital.com';
    $address = $setting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022';

    $formattedDate = $appointment->appointment_date;
    try {
      $formattedDate = \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y');
    } catch (\Throwable $e) {
      // keep raw value
    }

    $statusKey = strtolower((string) $appointment->status);
    $statusStyles = match ($statusKey) {
      'confirmed' => 'background:#dcfce7; color:#166534;',
      'cancelled' => 'background:#fee2e2; color:#991b1b;',
      default => 'background:#fef3c7; color:#92400e;',
    };
    $headerSymbol = match ($statusKey) {
      'confirmed' => '&#10003;',
      'cancelled' => '&#10005;',
      default => '&#10003;',
    };
    $emailHeading = $heading ?? 'Appointment Confirmation';
    $emailIntro = $intro ?? "Thank you for choosing <strong>{$siteName}</strong>. Your appointment request has been successfully received. Here is a summary of your booking details:";
  @endphp

  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f6fa; padding:28px 12px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(15,23,42,0.08);">
          <!-- Header -->
          <tr>
            <td style="background:{{ $secondary }}; background-image:linear-gradient(135deg, {{ $secondary }} 0%, {{ $primary }} 100%); padding:30px 28px; text-align:center;">
              <div style="display:inline-block; width:48px; height:48px; line-height:48px; border-radius:50%; background:rgba(255,255,255,0.2); color:#ffffff; font-size:24px; font-weight:bold; margin-bottom:10px;">
                {!! $headerSymbol !!}
              </div>
              <h1 style="margin:0; font-size:22px; font-weight:800; color:#ffffff; letter-spacing:0.4px;">
                {{ $siteName }}
              </h1>
              <p style="margin:6px 0 0; font-size:13px; color:rgba(255,255,255,0.88);">
                {{ $emailHeading }} &middot; #{{ $appointment->id }}
              </p>
            </td>
          </tr>

          <!-- Greeting -->
          <tr>
            <td style="padding:28px 28px 14px;">
              <p style="margin:0 0 8px; font-size:16px; font-weight:700; color:#0f172a;">
                Hello {{ $appointment->patient_name }},
              </p>
              <p style="margin:0; font-size:14px; line-height:1.65; color:#475569;">
                {!! $emailIntro !!}
              </p>
            </td>
          </tr>

          <!-- Details Table -->
          <tr>
            <td style="padding:8px 28px 20px;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; border-collapse:separate;">
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b; width:40%;">Appointment ID</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:700; color:{{ $primary }};">#{{ $appointment->id }}</td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Department</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:600; color:#0f172a;">{{ $appointment->department }}</td>
                </tr>
                @if ($appointment->doctor_name)
                  <tr>
                    <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Doctor</td>
                    <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:600; color:#0f172a;">{{ $appointment->doctor_name }}</td>
                  </tr>
                @endif
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Date</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:600; color:#0f172a;">{{ $formattedDate }}</td>
                </tr>
                @if ($appointment->time)
                  <tr>
                    <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Time Slot</td>
                    <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:600; color:#0f172a;">{{ $appointment->time }}</td>
                  </tr>
                @endif
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Phone</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:600; color:#0f172a;">{{ $appointment->phone }}</td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; font-size:13px; color:#64748b;">Status</td>
                  <td style="padding:12px 16px; background:#ffffff;">
                    <span style="display:inline-block; padding:4px 12px; border-radius:999px; font-size:12px; font-weight:700; {{ $statusStyles }}">
                      {{ $appointment->status }}
                    </span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Reminder Box -->
          <tr>
            <td style="padding:0 28px 22px;">
              <div style="background:#f8fafc; border-left:4px solid {{ $primary }}; border-radius:8px; padding:12px 16px; font-size:13px; line-height:1.55; color:#475569;">
                <strong style="color:#0f172a;">Helpful Reminder:</strong> Please arrive at least <strong>15 minutes early</strong> with any previous medical reports or prescriptions. For urgent changes, call our helpline directly.
              </div>
            </td>
          </tr>

          <!-- CTA Button -->
          <tr>
            <td align="center" style="padding:0 28px 28px;">
              <a href="tel:{{ $phone }}" style="display:inline-block; background:{{ $primary }}; color:#ffffff; text-decoration:none; font-size:14px; font-weight:700; padding:12px 26px; border-radius:999px;">
                Call Helpline: {{ $phone }}
              </a>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:18px 28px; text-align:center; font-size:12px; line-height:1.6; color:#64748b;">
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
