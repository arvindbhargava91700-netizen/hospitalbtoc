@extends('backoffice.layouts.app')

@section('title', 'Admin Profile - Max Cure Hospital Backoffice')

@push('styles')
<style>
  .upload-box {
    border: 2px dashed #b2dfdb;
    background: #eefaf9;
    border-radius: 8px;
    padding: 22px 18px;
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
      <h5 class="card-title mb-1 fw-bold">My Profile</h5>
      <p class="text-muted small mb-0">Update your name, email, profile photo, and password.</p>
    </div>

    <div class="card-body p-4">
      <form id="adminProfileForm" method="POST" action="{{ route('backoffice.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-12 mb-2">
            <label class="form-label fw-semibold d-block">Profile Photo</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <div id="adminAvatarPreviewWrap">
                @if ($admin->photo)
                  <img id="adminPhotoPreview" src="{{ asset($admin->photo) }}" alt="{{ $admin->name }}" style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%; border: 3px solid #0d9488;">
                @else
                  <div id="adminPhotoFallback" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 90px; height: 90px; font-size: 2rem; font-weight: 700;">
                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                  </div>
                  <img id="adminPhotoPreview" src="" alt="Preview" class="d-none" style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%; border: 3px solid #0d9488;">
                @endif
              </div>
              <label for="photo" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-1" style="font-size: 1.5rem; color: #0d9488;"></i>
                <span class="small text-dark">Click to upload new photo</span>
                <input type="file" id="photo" name="photo" class="d-none" accept="image/*">
              </label>
            </div>
          </div>

          <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-user-line"></i></span>
              <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required>
            </div>
          </div>

          <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-mail-line"></i></span>
              <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required>
            </div>
          </div>

          <div class="col-md-6">
            <label for="role" class="form-label fw-semibold">Role</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-shield-user-line"></i></span>
              <input type="text" id="role" value="{{ $admin->role ?? 'sub_admin' }}" class="form-control bg-light" disabled>
            </div>
          </div>

          <div class="col-md-6">
            <label for="designation" class="form-label fw-semibold">Designation</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-briefcase-4-line"></i></span>
              <input type="text" id="designation" value="{{ $admin->designation ?? 'Admin' }}" class="form-control bg-light" placeholder="Admin" disabled>
            </div>
          </div>

          <div class="col-12 mt-4">
            <h6 class="fw-bold border-bottom pb-2 mb-3">Change Password <span class="text-muted fw-normal small">(Leave blank to keep current password)</span></h6>
          </div>

          <div class="col-md-4">
            <label for="current_password" class="form-label fw-semibold">Current Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-lock-line"></i></span>
              <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Current password">
            </div>
          </div>

          <div class="col-md-4">
            <label for="password" class="form-label fw-semibold">New Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-lock-password-line"></i></span>
              <input type="password" id="password" name="password" class="form-control" placeholder="Min 6 characters">
            </div>
          </div>

          <div class="col-md-4">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="ri-lock-password-line"></i></span>
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm new password">
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="profileSubmitBtn" class="btn btn-primary px-4">
            <span id="profileSubmitText">Update Profile</span>
            <span id="profileSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Updating...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('photo')?.addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function (ev) {
        var preview = document.getElementById('adminPhotoPreview');
        var fallback = document.getElementById('adminPhotoFallback');
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        if (fallback) fallback.classList.add('d-none');
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('adminProfileForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('profileSubmitBtn');
    btn.disabled = true;
    document.getElementById('profileSubmitText').classList.add('d-none');
    document.getElementById('profileSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
