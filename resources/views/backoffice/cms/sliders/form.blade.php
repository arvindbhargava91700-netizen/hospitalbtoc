@extends('backoffice.layouts.app')

@section('title', ($slider->exists ? 'Edit Slider' : 'Add Slider') . ' - Max Cure Hospital Backoffice')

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
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
      <div>
        <h5 class="card-title mb-1 fw-bold">{{ $slider->exists ? 'Edit Slider' : 'Add Slider' }}</h5>
        <p class="text-muted small mb-0">Manage homepage hero slider banner.</p>
      </div>
      <a href="{{ route('backoffice.cms.sliders.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Back to Sliders
      </a>
    </div>

    <div class="card-body p-4">
      <form
        id="sliderForm"
        method="POST"
        action="{{ $slider->exists ? route('backoffice.cms.sliders.update', $slider) : route('backoffice.cms.sliders.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($slider->exists)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label for="subtitle" class="form-label fw-semibold">Subtitle</label>
            <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $slider->subtitle) }}" class="form-control" placeholder="e.g. Welcome To Max Cure Hospital">
          </div>

          <div class="col-md-6">
            <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $slider->title) }}" class="form-control" placeholder="e.g. Best Healthcare Solution In Your City" required>
          </div>

          <div class="col-md-6">
            <label for="button_text" class="form-label fw-semibold">Button Text</label>
            <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $slider->button_text ?? 'Appointment') }}" class="form-control" placeholder="e.g. Appointment">
          </div>

          <div class="col-md-6">
            <label for="button_link" class="form-label fw-semibold">Button Link</label>
            <input type="text" id="button_link" name="button_link" value="{{ old('button_link', $slider->button_link ?? '/appointment') }}" class="form-control" placeholder="e.g. /appointment">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold d-block">Slider Image</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.8rem; color: #0d9488;"></i>
                <span class="small text-dark">Click here to upload image.</span>
                <input type="file" id="image" name="image" class="d-none" accept="image/*">
              </label>
              <div id="sliderPreviewWrap" class="{{ $slider->image ? '' : 'd-none' }}">
                <img id="sliderPreview" src="{{ $slider->image ? asset($slider->image) : '' }}" alt="Preview" style="height: 100px; width: 160px; object-fit: cover; border-radius: 10px; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex align-items-center">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="is_active">Active (Visible on Home Page)</label>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.cms.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" id="sliderSubmitBtn" class="btn btn-primary px-4">
            <span id="sliderSubmitText">{{ $slider->exists ? 'Update Slider' : 'Save Slider' }}</span>
            <span id="sliderSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ $slider->exists ? 'Updating...' : 'Saving...' }}
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('image')?.addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function (ev) {
        document.getElementById('sliderPreview').src = ev.target.result;
        document.getElementById('sliderPreviewWrap').classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('sliderForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('sliderSubmitBtn');
    btn.disabled = true;
    document.getElementById('sliderSubmitText').classList.add('d-none');
    document.getElementById('sliderSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
