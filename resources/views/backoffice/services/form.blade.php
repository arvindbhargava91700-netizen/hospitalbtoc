@extends('backoffice.layouts.app')

@section('title', ($service->exists ? 'Edit Service' : 'Add Service') . ' - Max Cure Hospital Backoffice')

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
        <h5 class="card-title mb-1 fw-bold">{{ $service->exists ? 'Edit Service' : 'Add Service' }}</h5>
        <p class="text-muted small mb-0">Fill in the service information below.</p>
      </div>
      <a href="{{ route('backoffice.services.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Back to Services
      </a>
    </div>

    <div class="card-body p-4">
      <form
        id="serviceForm"
        method="POST"
        action="{{ $service->exists ? route('backoffice.services.update', $service) : route('backoffice.services.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($service->exists)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label for="title" class="form-label fw-semibold">Service Title <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-heart-pulse-line"></i></span>
              <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}" class="form-control" placeholder="e.g. 24 × 7 Emergency" required>
            </div>
          </div>

          <div class="col-md-6">
            <label for="category" class="form-label fw-semibold">Category</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-folder-2-line"></i></span>
              <input type="text" id="category" name="category" value="{{ old('category', $service->category) }}" class="form-control" placeholder="e.g. Emergency Care, Critical Care">
            </div>
          </div>

          <div class="col-md-12">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control" placeholder="Describe this service...">{{ old('description', $service->description) }}</textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold d-block">Service Image</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.8rem; color: #0d9488;"></i>
                <span class="small text-dark">Click here to upload image.</span>
                <input type="file" id="image" name="image" class="d-none" accept="image/*">
              </label>
              <div id="servicePreviewWrap" class="{{ $service->image ? '' : 'd-none' }}">
                <img id="servicePreview" src="{{ $service->image ? asset($service->image) : '' }}" alt="Preview" style="height: 100px; width: 100px; object-fit: cover; border-radius: 10px; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex align-items-center">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="is_active">Active (Visible on Website)</label>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.services.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" id="serviceSubmitBtn" class="btn btn-primary px-4">
            <span id="serviceSubmitText">{{ $service->exists ? 'Update Service' : 'Save Service' }}</span>
            <span id="serviceSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ $service->exists ? 'Updating...' : 'Saving...' }}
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
        document.getElementById('servicePreview').src = ev.target.result;
        document.getElementById('servicePreviewWrap').classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('serviceForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('serviceSubmitBtn');
    btn.disabled = true;
    document.getElementById('serviceSubmitText').classList.add('d-none');
    document.getElementById('serviceSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
