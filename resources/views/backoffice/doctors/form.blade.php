@extends('backoffice.layouts.app')

@section('title', ($doctor->exists ? 'Edit Doctor' : 'Add Doctor') . ' - Max Cure Hospital Backoffice')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet" />
<style>
  .nav-tabs-custom .nav-link {
    border: 0;
    border-bottom: 2px solid transparent;
    color: #495057;
    font-weight: 500;
    padding: 0.75rem 1.25rem;
  }
  .nav-tabs-custom .nav-link.active {
    color: #0d9488;
    border-bottom-color: #0d9488;
    background: transparent;
  }
  .upload-box {
    border: 2px dashed #b2dfdb;
    background: #eefaf9;
    border-radius: 8px;
    padding: 32px 20px;
    text-align: center;
    cursor: pointer;
    max-width: 280px;
  }
  .select2-container .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: 12px;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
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
    <div class="card-body">
      <form
        id="doctorProfileForm"
        method="POST"
        action="{{ $doctor->exists ? route('backoffice.doctors.update', $doctor) : route('backoffice.doctors.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($doctor->exists)
          @method('PUT')
        @endif

        <!-- Tabs -->
        <ul class="nav nav-tabs nav-tabs-custom mb-4" id="doctorTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-personal" data-bs-toggle="tab" data-bs-target="#pane-personal" type="button" role="tab">
              <i class="ri-briefcase-4-line me-1"></i> Personal Details
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-bio" data-bs-toggle="tab" data-bs-target="#pane-bio" type="button" role="tab">
              <i class="ri-user-line me-1"></i> Profile and Bio
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-availability" data-bs-toggle="tab" data-bs-target="#pane-availability" type="button" role="tab">
              <i class="ri-calendar-check-line me-1"></i> Availability
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-account" data-bs-toggle="tab" data-bs-target="#pane-account" type="button" role="tab">
              <i class="ri-lock-line me-1"></i> Account Details
            </button>
          </li>
        </ul>

        <div class="tab-content" id="doctorTabContent">
          <!-- Tab 1: Personal Details -->
          <div class="tab-pane fade show active" id="pane-personal" role="tabpanel">
            <div class="row g-3">
              <div class="col-md-3">
                <label for="name" class="form-label fw-semibold">Doctor Name <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ri-user-line"></i></span>
                  <input type="text" id="name" name="name" value="{{ old('name', $doctor->name) }}" class="form-control" placeholder="Enter Doctor Name" required>
                </div>
              </div>

              <div class="col-md-3">
                <label for="department" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                <select id="department" name="department" class="form-select" required>
                  <option value="">Select Department</option>
                  @foreach ($departments as $dept)
                    <option value="{{ $dept }}" {{ old('department', $doctor->department) === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-3">
                <label for="qualification" class="form-label fw-semibold">Qualification</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ri-award-line"></i></span>
                  <input type="text" id="qualification" name="qualification" value="{{ old('qualification', $doctor->qualification) }}" class="form-control" placeholder="e.g. MBBS, MD">
                </div>
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Gender</label>
                <div class="pt-2">
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male" checked>
                    <label class="form-check-label" for="genderMale">Male</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female">
                    <label class="form-check-label" for="genderFemale">Female</label>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <label for="phone" class="form-label fw-semibold">Mobile Number</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ri-phone-line"></i></span>
                  <input type="text" id="phone" name="phone" value="{{ old('phone', $doctor->phone) }}" class="form-control" placeholder="Enter Mobile Number">
                </div>
              </div>

              <div class="col-md-3">
                <label for="email" class="form-label fw-semibold">Email ID</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ri-mail-line"></i></span>
                  <input type="email" id="email" name="email" value="{{ old('email', $doctor->email) }}" class="form-control" placeholder="Enter Email ID">
                </div>
              </div>

              <div class="col-md-3">
                <label for="blood_group" class="form-label fw-semibold">Blood Group</label>
                <select id="blood_group" name="blood_group" class="form-select">
                  <option value="">Select</option>
                  @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                    <option value="{{ $bg }}" {{ old('blood_group', $doctor->blood_group) === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-3">
                <label for="address" class="form-label fw-semibold">Address</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ri-map-pin-line"></i></span>
                  <input type="text" id="address" name="address" value="{{ old('address', $doctor->address) }}" class="form-control" placeholder="Enter Address">
                </div>
              </div>

              <div class="col-md-12 mt-3">
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $doctor->is_active) ? 'checked' : '' }}>
                  <label class="form-check-label fw-semibold" for="is_active">Active (Visible on Website)</label>
                </div>
              </div>
            </div>
          </div>

          <!-- Tab 2: Profile and Bio -->
          <div class="tab-pane fade" id="pane-bio" role="tabpanel">
            <div class="mb-4">
              <label class="form-label fw-semibold d-block">Upload Profile</label>
              <div class="d-flex align-items-center gap-4 flex-wrap">
                <label for="photo" class="upload-box mb-0">
                  <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.8rem; color: #0d9488;"></i>
                  <span class="small text-dark">Click here to upload your photo.</span>
                  <input type="file" id="photo" name="photo" class="d-none" accept="image/*">
                </label>
                <div id="photoPreviewWrap" class="{{ $doctor->photo ? '' : 'd-none' }}">
                  <img id="photoPreview" src="{{ $doctor->photo ? asset($doctor->photo) : '' }}" alt="Preview" style="height: 110px; width: 110px; object-fit: cover; border-radius: 10px; border: 2px solid #0d9488;">
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label for="bio" class="form-label fw-semibold">Write Bio</label>
              <div id="bioEditor" style="height: 160px; background: #fff;">{!! old('bio', $doctor->bio) !!}</div>
              <textarea id="bio" name="bio" class="d-none">{{ old('bio', $doctor->bio) }}</textarea>
            </div>
          </div>

          <!-- Tab 3: Availability -->
          <div class="tab-pane fade" id="pane-availability" role="tabpanel">
            <div class="row g-3">
              @foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                @php
                  $fromVal = old("availability.$day.from", $doctor->availability[$day]['from'] ?? '');
                  $toVal = old("availability.$day.to", $doctor->availability[$day]['to'] ?? '');
                @endphp
                <div class="col-md-3">
                  <label class="form-label fw-semibold">{{ $day }}</label>
                  <div class="input-group">
                    <select name="availability[{{ $day }}][from]" class="form-select">
                      <option value="">From</option>
                      @foreach (['09:00 AM', '10:00 AM', '11:00 AM'] as $t)
                        <option value="{{ $t }}" {{ $fromVal === $t ? 'selected' : '' }}>{{ $t }}</option>
                      @endforeach
                    </select>
                    <select name="availability[{{ $day }}][to]" class="form-select">
                      <option value="">To</option>
                      @foreach (['01:00 PM', '05:00 PM', '08:00 PM'] as $t)
                        <option value="{{ $t }}" {{ $toVal === $t ? 'selected' : '' }}>{{ $t }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <!-- Tab 4: Account Details -->
          <div class="tab-pane fade" id="pane-account" role="tabpanel">
            <div class="row justify-content-center">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-semibold">User Name</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ri-user-line"></i></span>
                    <input type="text" class="form-control" placeholder="Enter username">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ri-lock-line"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="New Password (leave blank to keep current)">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Confirm Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ri-lock-line"></i></span>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
          <div>
            <button type="button" id="prevTabBtn" class="btn btn-outline-secondary d-none">&larr; Previous</button>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('backoffice.doctors.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="button" id="nextTabBtn" class="btn btn-primary px-4">Next &rarr;</button>
            <button type="submit" id="submitDoctorBtn" class="btn btn-primary px-4 d-none">
              <span id="submitDoctorText">{{ $doctor->exists ? 'Update Doctor Profile' : 'Create Doctor Profile' }}</span>
              <span id="submitDoctorSpinner" class="d-none">
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                {{ $doctor->exists ? 'Updating...' : 'Creating...' }}
              </span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script>
  $(document).ready(function () {
    // Live photo preview
    document.getElementById('photo')?.addEventListener('change', function (e) {
      var file = e.target.files[0];
      if (file) {
        var reader = new FileReader();
        reader.onload = function (ev) {
          document.getElementById('photoPreview').src = ev.target.result;
          document.getElementById('photoPreviewWrap').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
      }
    });

    // Quill rich text editor for Bio
    var quill = new Quill('#bioEditor', {
      theme: 'snow',
      placeholder: 'Write doctor bio and experience here...',
      modules: {
        toolbar: [
          [{ header: [1, 2, false] }],
          ['bold', 'italic', 'underline'],
          ['link', { list: 'ordered' }, { list: 'bullet' }],
          ['clean']
        ]
      }
    });
    quill.on('text-change', function () {
      document.getElementById('bio').value = quill.root.innerHTML;
    });
    $('#department').select2({
      placeholder: 'Select Department',
      allowClear: true,
      width: '100%'
    });

    var tabButtons = Array.from(document.querySelectorAll('#doctorTab button[data-bs-toggle="tab"]'));
    var prevBtn = document.getElementById('prevTabBtn');
    var nextBtn = document.getElementById('nextTabBtn');
    var submitBtn = document.getElementById('submitDoctorBtn');

    function updateWizardButtons(index) {
      prevBtn.classList.toggle('d-none', index === 0);
      nextBtn.classList.toggle('d-none', index === tabButtons.length - 1);
      submitBtn.classList.toggle('d-none', index !== tabButtons.length - 1);
    }

    function getActiveIndex() {
      return tabButtons.findIndex(function (btn) { return btn.classList.contains('active'); });
    }

    tabButtons.forEach(function (btn, idx) {
      btn.addEventListener('shown.bs.tab', function () {
        updateWizardButtons(idx);
      });
    });

    nextBtn.addEventListener('click', function () {
      var idx = getActiveIndex();
      var activePane = document.querySelector(tabButtons[idx].getAttribute('data-bs-target'));
      var inputs = activePane.querySelectorAll('input, select, textarea');
      for (var i = 0; i < inputs.length; i++) {
        if (!inputs[i].checkValidity()) {
          if (inputs[i].id === 'department') {
            $('#department').select2('open');
          } else {
            inputs[i].reportValidity();
          }
          return;
        }
      }
      if (idx < tabButtons.length - 1) {
        bootstrap.Tab.getOrCreateInstance(tabButtons[idx + 1]).show();
      }
    });

    prevBtn.addEventListener('click', function () {
      var idx = getActiveIndex();
      if (idx > 0) {
        bootstrap.Tab.getOrCreateInstance(tabButtons[idx - 1]).show();
      }
    });

    updateWizardButtons(0);

    document.getElementById('doctorProfileForm')?.addEventListener('submit', function () {
      submitBtn.disabled = true;
      document.getElementById('submitDoctorText').classList.add('d-none');
      document.getElementById('submitDoctorSpinner').classList.remove('d-none');
    });
  });
</script>
@endpush
