@extends('backoffice.layouts.app')

@section('title', 'SEO Setting - Max Cure Hospital Backoffice')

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
      <h5 class="card-title mb-1 fw-bold">SEO &amp; Social Share Meta Tags</h5>
      <p class="text-muted small mb-0">Configure title, description, keywords, and share image (shown on WhatsApp, Facebook, Google, etc.).</p>
    </div>

    <div class="card-body p-4">
      <form id="seoSettingForm" method="POST" action="{{ route('backoffice.settings.seo.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-12">
            <label for="meta_title" class="form-label fw-semibold">Meta Title <span class="text-danger">*</span></label>
            <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $setting->meta_title ?? 'Max Cure Hospital - NABH Certified Healthcare Centre in Kanpur') }}" class="form-control" required>
          </div>

          <div class="col-md-12">
            <label for="meta_keywords" class="form-label fw-semibold">Meta Keywords</label>
            <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $setting->meta_keywords ?? 'Max Cure Hospital, Kanpur, 24x7 Emergency, ICU, Neurosurgery, Orthopedics') }}" class="form-control" placeholder="Comma-separated keywords">
          </div>

          <div class="col-md-12">
            <label for="meta_description" class="form-label fw-semibold">Meta Description <span class="text-danger">*</span></label>
            <textarea id="meta_description" name="meta_description" rows="3" class="form-control" required>{{ old('meta_description', $setting->meta_description ?? 'Max Cure Hospital is an NABH-certified 50-bedded hospital in Gujaini, Kanpur offering 24x7 emergency, ICU, operation theatres, inbuilt lab, X-Ray, and pharmacy.') }}</textarea>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold d-block">Social Share / OG Image (Logo / Banner)</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="og_image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-1" style="font-size: 1.6rem; color: #0d9488;"></i>
                <span class="small text-dark">Click to upload OG image</span>
                <input type="file" id="og_image" name="og_image" class="d-none" accept="image/*">
              </label>
              <img id="ogPreview" src="{{ asset($setting->og_image ?: ($setting->logo ?: 'images/logo.webp')) }}" alt="OG Image" style="height: 90px; width: auto; max-width: 180px; object-fit: contain; border-radius: 8px; border: 2px solid #0d9488; padding: 4px;">
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="seoSubmitBtn" class="btn btn-primary px-4">
            <span id="seoSubmitText">Save SEO Settings</span>
            <span id="seoSubmitSpinner" class="d-none">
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
  document.getElementById('og_image')?.addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function (ev) {
        document.getElementById('ogPreview').src = ev.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('seoSettingForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('seoSubmitBtn');
    btn.disabled = true;
    document.getElementById('seoSubmitText').classList.add('d-none');
    document.getElementById('seoSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
