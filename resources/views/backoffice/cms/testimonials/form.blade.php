@extends('backoffice.layouts.app')

@section('title', ($testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial') . ' - Max Cure Hospital Backoffice')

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
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
      <div>
        <h5 class="card-title mb-1 fw-bold">{{ $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial' }}</h5>
        <p class="text-muted small mb-0">Manage patient feedback displayed on the home page.</p>
      </div>
      <a href="{{ route('backoffice.cms.testimonials.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Back to Testimonials
      </a>
    </div>

    <div class="card-body p-4">
      <form
        id="testimonialForm"
        method="POST"
        action="{{ $testimonial->exists ? route('backoffice.cms.testimonials.update', $testimonial) : route('backoffice.cms.testimonials.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($testimonial->exists)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label for="patient_name" class="form-label fw-semibold">Patient Name <span class="text-danger">*</span></label>
            <input type="text" id="patient_name" name="patient_name" value="{{ old('patient_name', $testimonial->patient_name) }}" class="form-control" placeholder="e.g. Rahul Verma" required>
          </div>

          <div class="col-md-6">
            <label for="profession" class="form-label fw-semibold">Profession</label>
            <input type="text" id="profession" name="profession" value="{{ old('profession', $testimonial->profession) }}" class="form-control" placeholder="e.g. Business Owner, Kanpur">
          </div>

          <div class="col-md-12">
            <label for="message" class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
            <textarea id="message" name="message" rows="4" class="form-control" placeholder="Patient feedback..." required>{{ old('message', $testimonial->message) }}</textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold d-block">Patient Photo</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-1" style="font-size: 1.6rem; color: #0d9488;"></i>
                <span class="small text-dark">Click to upload photo</span>
                <input type="file" id="image" name="image" class="d-none" accept="image/*">
              </label>
              <div id="testiPreviewWrap" class="{{ $testimonial->image ? '' : 'd-none' }}">
                <img id="testiPreview" src="{{ $testimonial->image ? asset($testimonial->image) : '' }}" alt="Preview" style="height: 80px; width: 80px; object-fit: cover; border-radius: 50%; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex align-items-center">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="is_active">Active (Visible on Home Page)</label>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.cms.testimonials.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" id="testiSubmitBtn" class="btn btn-primary px-4">
            <span id="testiSubmitText">{{ $testimonial->exists ? 'Update Testimonial' : 'Save Testimonial' }}</span>
            <span id="testiSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ $testimonial->exists ? 'Updating...' : 'Saving...' }}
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
        document.getElementById('testiPreview').src = ev.target.result;
        document.getElementById('testiPreviewWrap').classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('testimonialForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('testiSubmitBtn');
    btn.disabled = true;
    document.getElementById('testiSubmitText').classList.add('d-none');
    document.getElementById('testiSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
