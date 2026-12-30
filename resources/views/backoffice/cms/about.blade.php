@extends('backoffice.layouts.app')

@section('title', 'About Section - Max Cure Hospital Backoffice')

@push('styles')
<style>
  .upload-box {
    border: 2px dashed #b2dfdb;
    background: #eefaf9;
    border-radius: 8px;
    padding: 28px 20px;
    text-align: center;
    cursor: pointer;
    max-width: 260px;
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
      <h5 class="card-title mb-1 fw-bold">About Section</h5>
      <p class="text-muted small mb-0">Manage the About Us image, heading, and text shown on the website.</p>
    </div>

    <div class="card-body p-4">
      <form id="aboutCmsForm" method="POST" action="{{ route('backoffice.cms.about.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-12">
            <label for="about_heading" class="form-label fw-semibold">Heading <span class="text-danger">*</span></label>
            <input type="text" id="about_heading" name="about_heading" value="{{ old('about_heading', $setting->about_heading ?? 'Best Medical Care For Yourself and Your Family') }}" class="form-control" required>
          </div>

          <div class="col-md-12">
            <label for="about_text" class="form-label fw-semibold">Text <span class="text-danger">*</span></label>
            <textarea id="about_text" name="about_text" rows="4" class="form-control" required>{{ old('about_text', $setting->about_text ?? 'Max Cure Hospital is an NABH-certified healthcare centre in Kanpur providing safe, ethical, and compassionate treatment with modern facilities, 24×7 emergency care, ICU, operation theatres, inbuilt laboratory, and pharmacy.') }}</textarea>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold d-block">About Image</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="about_image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.8rem; color: #0d9488;"></i>
                <span class="small text-dark">Click here to upload image.</span>
                <input type="file" id="about_image" name="about_image" class="d-none" accept="image/*">
              </label>
              <div id="aboutPreviewWrap">
                <img id="aboutPreview" src="{{ asset($setting->about_image ?: 'img/about.jpg') }}" alt="About Preview" style="height: 120px; width: 160px; object-fit: cover; border-radius: 10px; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="aboutSubmitBtn" class="btn btn-primary px-4">
            <span id="aboutSubmitText">Save About Section</span>
            <span id="aboutSubmitSpinner" class="d-none">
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
  document.getElementById('about_image')?.addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function (ev) {
        document.getElementById('aboutPreview').src = ev.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('aboutCmsForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('aboutSubmitBtn');
    btn.disabled = true;
    document.getElementById('aboutSubmitText').classList.add('d-none');
    document.getElementById('aboutSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
