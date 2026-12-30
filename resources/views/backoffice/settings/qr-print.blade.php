<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ $qrTitle }} - {{ $setting->site_name ?: 'Max Cure Hospital' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f1f5f9;
      color: #0f172a;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 28px 16px;
    }
    .toolbar {
      margin-bottom: 20px;
      display: flex;
      gap: 10px;
    }
    .btn {
      padding: 10px 22px;
      border-radius: 8px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-print { background: {{ $setting->primary_color ?: '#13c5dd' }}; color: #fff; }
    .btn-close { background: #e2e8f0; color: #1e293b; }
    .standee {
      width: 100%;
      max-width: 520px;
      background: #ffffff;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 20px 50px rgba(15, 23, 42, 0.14);
      border: 1px solid #e2e8f0;
      text-align: center;
    }
    .standee-top {
      background: linear-gradient(135deg, {{ $setting->secondary_color ?: '#1d2a4d' }}, {{ $setting->primary_color ?: '#13c5dd' }});
      color: #fff;
      padding: 36px 28px 28px;
    }
    .standee-logo {
      width: 78px;
      height: 78px;
      object-fit: contain;
      background: #fff;
      border-radius: 16px;
      padding: 8px;
      margin-bottom: 14px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.18);
    }
    .hospital-name {
      font-size: 26px;
      font-weight: 800;
      letter-spacing: 0.3px;
    }
    .hospital-sub {
      font-size: 13px;
      opacity: 0.9;
      margin-top: 4px;
    }
    .standee-body {
      padding: 34px 30px 30px;
    }
    .qr-title {
      font-size: 24px;
      font-weight: 800;
      color: {{ $setting->secondary_color ?: '#1d2a4d' }};
      margin-bottom: 8px;
    }
    .stars {
      font-size: 28px;
      color: #f59e0b;
      letter-spacing: 4px;
      margin-bottom: 10px;
    }
    .qr-subtitle {
      font-size: 14px;
      color: #475569;
      line-height: 1.5;
      margin-bottom: 24px;
    }
    .qr-frame {
      display: inline-flex;
      padding: 20px;
      border-radius: 20px;
      border: 4px solid {{ $setting->primary_color ?: '#13c5dd' }};
      background: #fff;
      margin-bottom: 18px;
    }
    .scan-hint {
      font-size: 15px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 8px;
    }
    .qr-url {
      font-size: 11px;
      color: #64748b;
      word-break: break-all;
      background: #f8fafc;
      padding: 8px 12px;
      border-radius: 8px;
    }
    .standee-footer {
      background: #f8fafc;
      border-top: 1px solid #e2e8f0;
      padding: 16px 24px;
      font-size: 12px;
      color: #475569;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .standee { box-shadow: none; border: 2px solid #cbd5e1; margin: 20px auto; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <button type="button" class="btn btn-print" onclick="window.print()">Print Standee Poster</button>
    <button type="button" class="btn btn-close" onclick="window.close()">Close</button>
  </div>

  <div class="standee">
    <div class="standee-top">
      @if ($setting->logo)
        <img src="{{ asset($setting->logo) }}" alt="{{ $setting->site_name }}" class="standee-logo">
      @endif
      <div class="hospital-name">{{ $setting->site_name ?: 'Max Cure Hospital' }}</div>
      <div class="hospital-sub">NABH Certified Healthcare Centre</div>
    </div>

    <div class="standee-body">
      <div class="qr-title">{{ $qrTitle }}</div>
      @if ($isReview)
        <div class="stars">★★★★★</div>
      @endif
      <p class="qr-subtitle">{{ $qrSubtitle }}</p>

      <div class="qr-frame" id="printQrBox"></div>

      <div class="scan-hint">Open Camera &rarr; Scan QR Code &rarr; Tap Link</div>
      <div class="qr-url">{{ $qrUrl }}</div>
    </div>

    <div class="standee-footer">
      {{ $setting->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022' }}
      @if ($setting->phone)
        &nbsp;|&nbsp; Helpline: {{ $setting->phone }}
      @endif
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
  <script>
    new QRCode(document.getElementById('printQrBox'), {
      text: @json($isReview ? route('google.review') : $qrUrl),
      width: 280,
      height: 280,
      colorDark: '#000000',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M
    });
  </script>
</body>
</html>
