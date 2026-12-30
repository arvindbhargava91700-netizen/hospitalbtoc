@extends('backoffice.layouts.app')

@section('title', ($department->exists ? 'Edit Department' : 'Add Department') . ' - Max Cure Hospital Backoffice')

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
        <h5 class="card-title mb-1 fw-bold">{{ $department->exists ? 'Edit Department' : 'Add Department' }}</h5>
        <p class="text-muted small mb-0">Fill in the department information below.</p>
      </div>
      <a href="{{ route('backoffice.departments.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Back to Departments
      </a>
    </div>

    <div class="card-body p-4">
      <form
        id="departmentForm"
        method="POST"
        action="{{ $department->exists ? route('backoffice.departments.update', $department) : route('backoffice.departments.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($department->exists)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-building-2-line"></i></span>
              <input type="text" id="name" name="name" value="{{ old('name', $department->name) }}" class="form-control" placeholder="e.g. Emergency, ICU, Neurosurgery" required>
            </div>
          </div>

          <div class="col-md-6 d-flex align-items-end">
            <div class="form-check mb-2">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $department->is_active) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="is_active">Active (Visible on Website)</label>
            </div>
          </div>

          <div class="col-md-12">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control" placeholder="Describe services offered in this department...">{{ old('description', $department->description) }}</textarea>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold d-block">Department Image</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.8rem; color: #0d9488;"></i>
                <span class="small text-dark">Click here to upload image.</span>
                <input type="file" id="image" name="image" class="d-none" accept="image/*">
              </label>
              <div id="deptPreviewWrap" class="{{ $department->image ? '' : 'd-none' }}">
                <img id="deptPreview" src="{{ $department->image ? asset($department->image) : '' }}" alt="Preview" style="height: 100px; width: 100px; object-fit: cover; border-radius: 10px; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.departments.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" id="deptSubmitBtn" class="btn btn-primary px-4">
            <span id="deptSubmitText">{{ $department->exists ? 'Update Department' : 'Save Department' }}</span>
            <span id="deptSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ $department->exists ? 'Updating...' : 'Saving...' }}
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
        document.getElementById('deptPreview').src = ev.target.result;
        document.getElementById('deptPreviewWrap').classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('departmentForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('deptSubmitBtn');
    btn.disabled = true;
    document.getElementById('deptSubmitText').classList.add('d-none');
    document.getElementById('deptSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
