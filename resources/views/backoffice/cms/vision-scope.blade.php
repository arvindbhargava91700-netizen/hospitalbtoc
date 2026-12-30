@extends('backoffice.layouts.app')

@section('title', 'Mission & Vision - Max Cure Hospital Backoffice')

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
      <h5 class="card-title mb-1 fw-bold">Our Mission &amp; Our Vision</h5>
      <p class="text-muted small mb-0">Manage Our Mission and Our Vision displayed on the home page.</p>
    </div>

    <div class="card-body p-4">
      <form id="visionScopeForm" method="POST" action="{{ route('backoffice.cms.vision_scope.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
          <!-- Vision -->
          <div class="col-md-6">
            <div class="p-3 border rounded h-100">
              <h6 class="fw-bold text-primary mb-3">Vision</h6>
              <div class="mb-3">
                <label for="vision_title" class="form-label fw-semibold">Vision Title <span class="text-danger">*</span></label>
                <input type="text" id="vision_title" name="vision_title" value="{{ old('vision_title', $setting->vision_title ?? 'Our Vision') }}" class="form-control" required>
              </div>
              <div class="mb-3">
                <label for="vision_description" class="form-label fw-semibold">Vision Description <span class="text-danger">*</span></label>
                <textarea id="vision_description" name="vision_description" rows="4" class="form-control" required>{{ old('vision_description', $setting->vision_description ?? 'To be the most trusted NABH-certified healthcare centre in Kanpur, delivering ethical, affordable, and compassionate medical care.') }}</textarea>
              </div>
              <div>
                <label class="form-label fw-semibold d-block">Vision Image</label>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                  <label for="vision_image" class="upload-box mb-0">
                    <i class="ri-upload-cloud-2-line d-block mb-1" style="font-size: 1.5rem; color: #0d9488;"></i>
                    <span class="small text-dark">Upload Vision Image</span>
                    <input type="file" id="vision_image" name="vision_image" class="d-none" accept="image/*">
                  </label>
                  <img id="visionPreview" src="{{ asset($setting->vision_image ?: 'img/about.jpg') }}" alt="Vision" style="height: 90px; width: 130px; object-fit: cover; border-radius: 8px; border: 2px solid #0d9488;">
                </div>
              </div>
            </div>
          </div>

          <!-- Scope -->
          <div class="col-md-6">
            <div class="p-3 border rounded h-100">
              <h6 class="fw-bold text-primary mb-3">Our Mission</h6>
              <div class="mb-3">
                <label for="scope_title" class="form-label fw-semibold">Mission Title <span class="text-danger">*</span></label>
                <input type="text" id="scope_title" name="scope_title" value="{{ old('scope_title', $setting->scope_title ?? 'Our Mission') }}" class="form-control" required>
              </div>
              <div class="mb-3">
                <label for="scope_description" class="form-label fw-semibold">Mission Description <span class="text-danger">*</span></label>
                <textarea id="scope_description" name="scope_description" rows="4" class="form-control" required>{{ old('scope_description', $setting->scope_description ?? '24×7 Emergency, ICU with Central Oxygen & Suction, 2 Operation Theatres, Inbuilt Lab, 24×7 X-Ray, Pharmacy, and Ambulance with Oxygen Support.') }}</textarea>
              </div>
              <div>
                <label class="form-label fw-semibold d-block">Scope Image</label>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                  <label for="scope_image" class="upload-box mb-0">
                    <i class="ri-upload-cloud-2-line d-block mb-1" style="font-size: 1.5rem; color: #0d9488;"></i>
                    <span class="small text-dark">Upload Scope Image</span>
                    <input type="file" id="scope_image" name="scope_image" class="d-none" accept="image/*">
                  </label>
                  <img id="scopePreview" src="{{ asset($setting->scope_image ?: 'img/hero.jpg') }}" alt="Scope" style="height: 90px; width: 130px; object-fit: cover; border-radius: 8px; border: 2px solid #0d9488;">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="vsSubmitBtn" class="btn btn-primary px-4">
            <span id="vsSubmitText">Save Mission &amp; Vision</span>
            <span id="vsSubmitSpinner" class="d-none">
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
  function bindPreview(inputId, previewId) {
    document.getElementById(inputId)?.addEventListener('change', function (e) {
      var file = e.target.files[0];
      if (file) {
        var reader = new FileReader();
        reader.onload = function (ev) {
          document.getElementById(previewId).src = ev.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  }
  bindPreview('vision_image', 'visionPreview');
  bindPreview('scope_image', 'scopePreview');

  document.getElementById('visionScopeForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('vsSubmitBtn');
    btn.disabled = true;
    document.getElementById('vsSubmitText').classList.add('d-none');
    document.getElementById('vsSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
