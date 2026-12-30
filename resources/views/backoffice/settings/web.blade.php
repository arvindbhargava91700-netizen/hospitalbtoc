@extends('backoffice.layouts.app')

@section('title', 'Web Setting - Max Cure Hospital Backoffice')

@push('styles')
<style>
  .upload-box {
    border: 2px dashed #b2dfdb;
    background: #eefaf9;
    border-radius: 8px;
    padding: 24px 18px;
    text-align: center;
    cursor: pointer;
    max-width: 240px;
  }
</style>
@endpush

@section('content')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
      <h5 class="card-title mb-1 fw-bold">Website Settings</h5>
      <p class="text-muted small mb-0">Manage website name, favicon, logo, full address, phone, and email.</p>
    </div>
    <div class="card-body p-4">
      <form id="webSettingForm" method="POST" action="{{ route('backoffice.settings.web.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-6">
            <label for="site_name" class="form-label fw-semibold">Website Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-hospital-line"></i></span>
              <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $setting->site_name) }}" class="form-control" required>
            </div>
          </div>

          <div class="col-md-6">
            <label for="phone" class="form-label fw-semibold">Phone Number</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-phone-line"></i></span>
              <input type="text" id="phone" name="phone" value="{{ old('phone', $setting->phone) }}" class="form-control">
            </div>
          </div>

          <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Support Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-mail-line"></i></span>
              <input type="email" id="email" name="email" value="{{ old('email', $setting->email) }}" class="form-control">
            </div>
          </div>

          <div class="col-md-6">
            <label for="address" class="form-label fw-semibold">Full Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-map-pin-line"></i></span>
              <input type="text" id="address" name="address" value="{{ old('address', $setting->address) }}" class="form-control">
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold d-block">Website Logo</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="logo" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.6rem; color: #0d9488;"></i>
                <span class="small text-dark">Click to upload logo</span>
                <input type="file" id="logo" name="logo" class="d-none" accept="image/*">
              </label>
              <div id="logoPreviewWrap" class="{{ $setting->logo ? '' : 'd-none' }}">
                <img id="logoPreview" src="{{ $setting->logo ? asset($setting->logo) : '' }}" alt="Logo" style="height: 70px; width: auto; border-radius: 8px; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold d-block">Favicon Icon</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="favicon" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.6rem; color: #0d9488;"></i>
                <span class="small text-dark">Click to upload favicon</span>
                <input type="file" id="favicon" name="favicon" class="d-none" accept=".ico,.png,.webp,.jpg,.jpeg">
              </label>
              <div id="faviconPreviewWrap" class="{{ $setting->favicon ? '' : 'd-none' }}">
                <img id="faviconPreview" src="{{ $setting->favicon ? asset($setting->favicon) : '' }}" alt="Favicon" style="height: 48px; width: 48px; object-fit: contain; border-radius: 8px; border: 2px solid #0d9488; padding: 4px;">
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="webSettingBtn" class="btn btn-primary px-4">
            <span id="webSettingText">Save Settings</span>
            <span id="webSettingSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Saving...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function bindPreview(inputId, previewId, wrapId) {
    document.getElementById(inputId)?.addEventListener('change', function (e) {
      var file = e.target.files[0];
      if (file) {
        var reader = new FileReader();
        reader.onload = function (ev) {
          document.getElementById(previewId).src = ev.target.result;
          document.getElementById(wrapId).classList.remove('d-none');
        };
        reader.readAsDataURL(file);
      }
    });
  }
  bindPreview('logo', 'logoPreview', 'logoPreviewWrap');
  bindPreview('favicon', 'faviconPreview', 'faviconPreviewWrap');

  document.getElementById('webSettingForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('webSettingBtn');
    btn.disabled = true;
    document.getElementById('webSettingText').classList.add('d-none');
    document.getElementById('webSettingSpinner').classList.remove('d-none');
  });
</script>
@endpush
