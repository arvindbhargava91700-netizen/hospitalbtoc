<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Portal Login - {{ $setting?->site_name ?? 'Max Cure Hospital' }}</title>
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
        <table width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(15,23,42,0.08);">
          <!-- Header -->
          <tr>
            <td style="background:{{ $secondary }}; background-image:linear-gradient(135deg, {{ $secondary }} 0%, {{ $primary }} 100%); padding:30px 28px; text-align:center;">
              <div style="display:inline-block; width:48px; height:48px; line-height:48px; border-radius:50%; background:rgba(255,255,255,0.2); color:#ffffff; font-size:22px; font-weight:bold; margin-bottom:10px;">
                &#128104;&#8205;&#9877;&#65039;
              </div>
              <h1 style="margin:0; font-size:22px; font-weight:800; color:#ffffff;">{{ $siteName }}</h1>
              <p style="margin:6px 0 0; font-size:13px; color:rgba(255,255,255,0.9);">Doctor Portal Login Credentials</p>
            </td>
          </tr>

          <!-- Greeting -->
          <tr>
            <td style="padding:28px 28px 14px;">
              <p style="margin:0 0 8px; font-size:16px; font-weight:700; color:#0f172a;">Hello {{ $doctor->name }},</p>
              <p style="margin:0; font-size:14px; line-height:1.65; color:#475569;">
                Welcome to <strong>{{ $siteName }}</strong>! Your Doctor Portal account has been created. Use the details below to log in and manage your appointments, prescriptions, and profile:
              </p>
            </td>
          </tr>

          <!-- Credentials Table -->
          <tr>
            <td style="padding:8px 28px 20px;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; border-collapse:separate;">
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b; width:38%;">Login URL</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:13px; font-weight:600;">
                    <a href="{{ $loginUrl }}" style="color:{{ $primary }}; text-decoration:none;">{{ $loginUrl }}</a>
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Department</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:600; color:#0f172a;">{{ $doctor->department }}</td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; color:#64748b;">Email (Username)</td>
                  <td style="padding:12px 16px; background:#ffffff; border-bottom:1px solid #e2e8f0; font-size:14px; font-weight:700; color:#0f172a;">{{ $doctor->email ?: 'Not provided' }}</td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; background:#f8fafc; font-size:13px; color:#64748b;">Password</td>
                  <td style="padding:12px 16px; background:#ffffff; font-size:14px; font-weight:700; color:{{ $primary }}; font-family:monospace;">{{ $plainPassword }}</td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Security Note -->
          <tr>
            <td style="padding:0 28px 22px;">
              <div style="background:#fef3c7; border-left:4px solid #f59e0b; border-radius:8px; padding:12px 16px; font-size:13px; line-height:1.55; color:#92400e;">
                <strong>Security Tip:</strong> Please change your password after your first login from your Doctor Portal &rarr; Edit Profile page.
              </div>
            </td>
          </tr>

          <!-- CTA -->
          <tr>
            <td align="center" style="padding:0 28px 28px;">
              <a href="{{ $loginUrl }}" style="display:inline-block; background:{{ $primary }}; color:#ffffff; text-decoration:none; font-size:14px; font-weight:700; padding:12px 28px; border-radius:999px;">
                Login to Doctor Portal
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
