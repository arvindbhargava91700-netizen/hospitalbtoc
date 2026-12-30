@extends('backoffice.layouts.app')

@section('title', 'QR Code Setting - Max Cure Hospital Backoffice')

@push('styles')
<style>
  .qr-preview-card {
    border: 1px solid #e6eef2;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .qr-preview-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(13, 148, 136, 0.12);
  }
  .qr-preview-header {
    padding: 18px 22px;
    color: #fff;
  }
  .qr-preview-header.website {
    background: linear-gradient(135deg, var(--bs-primary, #0d9488), #0f766e);
  }
  .qr-preview-header.review {
    background: linear-gradient(135deg, #1d2a4d, #2563eb);
  }
  .qr-canvas-box {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: #ffffff;
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
  }
  .qr-canvas-box img,
  .qr-canvas-box canvas {
    display: block;
  }
  .qr-url-chip {
    font-size: 0.8rem;
    background: #f1f5f9;
    color: #334155;
    border-radius: 8px;
    padding: 8px 12px;
    word-break: break-all;
  }
</style>
@endpush

@section('content')
  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <!-- Settings Form -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
      <h5 class="card-title mb-1 fw-bold"><i class="ri-qr-code-line me-1 text-primary"></i> QR Code Setting</h5>
      <p class="text-muted small mb-0">Configure your Website URL and Google Review link. Both QR codes automatically update here, in the Footer, and on the Contact page.</p>
    </div>
    <div class="card-body p-4">
      <form id="qrSettingForm" method="POST" action="{{ route('backoffice.settings.qr.update') }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-6">
            <label for="website_qr_url" class="form-label fw-semibold">Website Visit URL</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-global-line"></i></span>
              <input type="url" id="website_qr_url" name="website_qr_url" class="form-control"
                     value="{{ old('website_qr_url', $setting->website_qr_url ?: url('/')) }}"
                     placeholder="{{ url('/') }}">
            </div>
            <div class="form-text">Leave blank to use default site URL (<code>{{ url('/') }}</code>).</div>
          </div>

          <div class="col-md-6">
            <label for="google_review_url" class="form-label fw-semibold">Google Review URL</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-star-smile-line text-warning"></i></span>
              <input type="url" id="google_review_url" name="google_review_url" class="form-control"
                     value="{{ old('google_review_url', $setting->google_review_url) }}"
                     placeholder="https://g.page/r/YOUR_PLACE_ID/review">
            </div>
            <div class="form-text">Currently using a placeholder Google Maps link. Replace anytime with your direct Google Review link.</div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="qrSaveBtn" class="btn btn-primary px-4">
            <span id="qrSaveText"><i class="ri-save-line me-1"></i> Save QR Links</span>
            <span id="qrSaveSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Saving...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Live QR Preview Cards -->
  <div class="row g-4">
    <!-- Card 1: Website QR -->
    <div class="col-lg-6">
      <div class="qr-preview-card h-100 d-flex flex-column">
        <div class="qr-preview-header website d-flex align-items-center justify-content-between">
          <div>
            <h5 class="mb-0 fw-bold text-white"><i class="ri-global-line me-1"></i> Visit Our Website</h5>
            <small class="opacity-75">Scan to open hospital website</small>
          </div>
          <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-semibold">QR #1</span>
        </div>

        <div class="p-4 text-center flex-grow-1 d-flex flex-column justify-content-between">
          <div>
            <div class="qr-canvas-box mb-3" id="qrWebsiteBox"></div>
            <div class="fw-bold text-dark mb-1">{{ $setting->site_name ?: 'Max Cure Hospital' }}</div>
            <div class="qr-url-chip mb-3" id="qrWebsiteUrlText">{{ $setting->website_qr_url ?: url('/') }}</div>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-center mt-2">
            <button type="button" class="btn btn-primary btn-sm px-3" onclick="downloadQr('qrWebsiteBox', 'website-qr-code.png', 'Visit Our Website', '{{ addslashes($setting->site_name ?: 'Max Cure Hospital') }}')">
              <i class="ri-download-2-line me-1"></i> Download PNG
            </button>
            <a href="{{ route('backoffice.settings.qr.print', 'website') }}" target="_blank" class="btn btn-outline-primary btn-sm px-3">
              <i class="ri-printer-line me-1"></i> Print Standee
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="copyQrLink('{{ $setting->website_qr_url ?: url('/') }}', this)">
              <i class="ri-file-copy-line me-1"></i> Copy Link
            </button>
            <a href="{{ $setting->website_qr_url ?: url('/') }}" target="_blank" rel="noopener" class="btn btn-light border btn-sm px-3">
              <i class="ri-external-link-line me-1"></i> Open
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Card 2: Google Review QR -->
    <div class="col-lg-6">
      <div class="qr-preview-card h-100 d-flex flex-column">
        <div class="qr-preview-header review d-flex align-items-center justify-content-between">
          <div>
            <h5 class="mb-0 fw-bold text-white"><i class="ri-star-fill text-warning me-1"></i> Rate Us on Google</h5>
            <small class="opacity-75">Scan to leave a Google Review</small>
          </div>
          <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold">QR #2</span>
        </div>

        <div class="p-4 text-center flex-grow-1 d-flex flex-column justify-content-between">
          <div>
            <div class="qr-canvas-box mb-3" id="qrReviewBox"></div>
            <div class="text-warning mb-1" style="font-size: 1.05rem;">
              <i class="ri-star-fill"></i>
              <i class="ri-star-fill"></i>
              <i class="ri-star-fill"></i>
              <i class="ri-star-fill"></i>
              <i class="ri-star-fill"></i>
            </div>
            <div class="fw-bold text-dark mb-1">{{ $setting->site_name ?: 'Max Cure Hospital' }}</div>
            <div class="qr-url-chip mb-3" id="qrReviewUrlText">{{ $setting->google_review_url }}</div>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-center mt-2">
            <button type="button" class="btn btn-primary btn-sm px-3" onclick="downloadQr('qrReviewBox', 'google-review-qr-code.png', 'Rate Us on Google', '{{ addslashes($setting->site_name ?: 'Max Cure Hospital') }}')">
              <i class="ri-download-2-line me-1"></i> Download PNG
            </button>
            <a href="{{ route('backoffice.settings.qr.print', 'google-review') }}" target="_blank" class="btn btn-outline-primary btn-sm px-3">
              <i class="ri-printer-line me-1"></i> Print Standee
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="copyQrLink('{{ $setting->google_review_url }}', this)">
              <i class="ri-file-copy-line me-1"></i> Copy Link
            </button>
            <a href="{{ $setting->google_review_url }}" target="_blank" rel="noopener" class="btn btn-light border btn-sm px-3">
              <i class="ri-external-link-line me-1"></i> Open
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
  const websiteUrl = @json($setting->website_qr_url ?: url('/'));
  const reviewUrl = @json(route('google.review'));

  function renderQr(containerId, text) {
    const el = document.getElementById(containerId);
    if (!el || !text) return;
    el.innerHTML = '';
    new QRCode(el, {
      text: text,
      width: 220,
      height: 220,
      colorDark: '#000000',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M
    });
    el.querySelectorAll('canvas, img').forEach((n) => {
      n.style.imageRendering = 'pixelated';
    });
  }

  renderQr('qrWebsiteBox', websiteUrl);
  renderQr('qrReviewBox', reviewUrl);

  function downloadQr(containerId, filename, heading, siteName) {
    const container = document.getElementById(containerId);
    const sourceCanvas = container?.querySelector('canvas');
    const sourceImg = container?.querySelector('img');
    if (!sourceCanvas && !sourceImg) return;

    const size = 640;
    const pad = 60;
    const headerH = 120;
    const footerH = 70;
    const out = document.createElement('canvas');
    out.width = size + pad * 2;
    out.height = size + headerH + footerH + pad;
    const ctx = out.getContext('2d');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, out.width, out.height);

    ctx.fillStyle = '#0d9488';
    ctx.fillRect(0, 0, out.width, 16);

    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 34px Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(siteName, out.width / 2, 66);

    ctx.fillStyle = '#0d9488';
    ctx.font = 'bold 26px Arial, sans-serif';
    ctx.fillText(heading, out.width / 2, 108);

    const drawSource = (src) => {
      ctx.drawImage(src, pad, headerH + 10, size, size);
      ctx.fillStyle = '#64748b';
      ctx.font = '20px Arial, sans-serif';
      ctx.fillText('Scan this QR code with your phone camera', out.width / 2, headerH + size + 52);

      const link = document.createElement('a');
      link.download = filename;
      link.href = out.toDataURL('image/png');
      link.click();
    };

    if (sourceCanvas) {
      drawSource(sourceCanvas);
    } else if (sourceImg) {
      drawSource(sourceImg);
    }
  }

  function copyQrLink(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
      const original = btn.innerHTML;
      btn.innerHTML = '<i class="ri-check-line me-1"></i> Copied!';
      btn.classList.remove('btn-outline-secondary');
      btn.classList.add('btn-success');
      setTimeout(() => {
        btn.innerHTML = original;
        btn.classList.remove('btn-success');
        btn.classList.add('btn-outline-secondary');
      }, 1800);
    });
  }

  document.getElementById('qrSettingForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('qrSaveBtn');
    btn.disabled = true;
    document.getElementById('qrSaveText').classList.add('d-none');
    document.getElementById('qrSaveSpinner').classList.remove('d-none');
  });
</script>
@endpush
