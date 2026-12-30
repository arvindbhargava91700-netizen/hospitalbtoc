@extends('backoffice.layouts.app')

@section('title', ($staff->exists ? 'Edit Staff & Permissions' : 'Register Staff') . ' - Backoffice')
@section('breadcrumb', 'Role & Permission / ' . ($staff->exists ? 'Edit Staff' : 'Register Staff'))

@push('styles')
<style>
  .perm-module-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
  }
  .perm-module-card:hover {
    border-color: #0d9488;
    box-shadow: 0 8px 20px rgba(13, 148, 136, 0.08);
  }
  .perm-module-header {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .perm-check-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 8px;
    border-radius: 8px;
    transition: background 0.15s ease;
    cursor: pointer;
    margin: 0;
  }
  .perm-check-item:hover {
    background: #eefaf9;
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

  <form method="POST" action="{{ $staff->exists ? route('backoffice.staff.update', $staff) : route('backoffice.staff.store') }}" enctype="multipart/form-data" id="staffForm">
    @csrf
    @if ($staff->exists)
      @method('PUT')
    @endif

    {{-- Staff Details Card --}}
    <div class="card mb-4">
      <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">{{ $staff->exists ? 'Edit Staff Member' : 'Register New Staff Member' }}</h5>
          <small class="text-muted">Saved securely in the <code>admins</code> table.</small>
        </div>
        <a href="{{ route('backoffice.staff.index') }}" class="btn btn-outline-secondary btn-sm">
          &larr; Back to List
        </a>
      </div>

      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name', $staff->name) }}" class="form-control form-control-sm" placeholder="Enter staff name" required>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
            <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="form-control form-control-sm" placeholder="staff@maxcurehospital.com" required>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Phone / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="form-control form-control-sm" placeholder="e.g. 9305196507">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Profile Photo</label>
            <input type="file" name="photo" accept="image/*" class="form-control form-control-sm">
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold small">Role <span class="text-danger">*</span></label>
            <select name="role" class="form-select form-select-sm" required>
              @foreach (['sub_admin' => 'Sub Admin', 'super_admin' => 'Super Admin', 'pharmacist' => 'Pharmacist', 'receptionist' => 'Receptionist', 'accountant' => 'Accountant', 'cms_manager' => 'CMS Manager'] as $val => $label)
                <option value="{{ $val }}" {{ old('role', $staff->role) === $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Designation <span class="text-danger">*</span></label>
            <input type="text" name="designation" value="{{ old('designation', $staff->designation ?: 'Staff') }}" class="form-control form-control-sm" placeholder="e.g. Receptionist" required>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Password {!! $staff->exists ? '' : '<span class="text-danger">*</span>' !!}</label>
            <input type="password" name="password" class="form-control form-control-sm" placeholder="{{ $staff->exists ? 'Leave blank to keep' : 'Min 6 characters' }}" {{ $staff->exists ? '' : 'required' }}>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold small">Confirm Password {!! $staff->exists ? '' : '<span class="text-danger">*</span>' !!}</label>
            <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Confirm password" {{ $staff->exists ? '' : 'required' }}>
          </div>
        </div>
      </div>
    </div>

    {{-- Permissions Matrix Card --}}
    <div class="card">
      <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="card-title mb-0"><i class="ri-shield-keyhole-line text-primary me-1"></i> Assign Module Permissions</h5>
          <small class="text-muted">Stored separately in <code>permissions</code> &amp; <code>admin_permission</code> tables.</small>
        </div>
        <div class="form-check form-switch mb-0">
          <input class="form-check-input" type="checkbox" role="switch" id="selectAllGlobal">
          <label class="form-check-label fw-semibold small" for="selectAllGlobal">Select All Permissions</label>
        </div>
      </div>

      <div class="card-body">
        <div class="row g-3">
          @foreach ($groupedPermissions as $module => $perms)
            <div class="col-md-6 col-xl-4">
              <div class="perm-module-card">
                <div class="perm-module-header">
                  <span class="fw-bold text-dark small">{{ $module }}</span>
                  <div class="form-check mb-0">
                    <input class="form-check-input module-select-all" type="checkbox" data-module="{{ Str::slug($module) }}" id="mod-{{ Str::slug($module) }}">
                    <label class="form-check-label small text-muted" for="mod-{{ Str::slug($module) }}">All</label>
                  </div>
                </div>
                <div class="p-2 d-flex flex-column gap-1">
                  @foreach ($perms as $perm)
                    <label class="perm-check-item">
                      <input
                        class="form-check-input mt-0 perm-checkbox"
                        type="checkbox"
                        name="permissions[]"
                        value="{{ $perm->id }}"
                        data-module="{{ Str::slug($module) }}"
                        {{ in_array($perm->id, old('permissions', $assignedIds)) ? 'checked' : '' }}
                      >
                      <span class="small text-dark">{{ $perm->name }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.staff.index') }}" class="btn btn-light btn-sm px-3">Cancel</a>
          <button type="submit" id="saveStaffBtn" class="btn btn-primary btn-sm px-4">
            <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
            <i class="ri-save-line me-1 btn-icon"></i>
            <span>{{ $staff->exists ? 'Update Staff & Permissions' : 'Register Staff' }}</span>
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const globalToggle = document.getElementById('selectAllGlobal');
    const allChecks = document.querySelectorAll('.perm-checkbox');
    const moduleToggles = document.querySelectorAll('.module-select-all');

    function syncToggles() {
      moduleToggles.forEach(function (modToggle) {
        const mod = modToggle.dataset.module;
        const modChecks = Array.from(document.querySelectorAll('.perm-checkbox[data-module="' + mod + '"]'));
        modToggle.checked = modChecks.length > 0 && modChecks.every(cb => cb.checked);
      });
      if (globalToggle) {
        globalToggle.checked = allChecks.length > 0 && Array.from(allChecks).every(cb => cb.checked);
      }
    }

    globalToggle?.addEventListener('change', function () {
      allChecks.forEach(cb => { cb.checked = globalToggle.checked; });
      moduleToggles.forEach(mt => { mt.checked = globalToggle.checked; });
    });

    moduleToggles.forEach(function (modToggle) {
      modToggle.addEventListener('change', function () {
        const mod = modToggle.dataset.module;
        document.querySelectorAll('.perm-checkbox[data-module="' + mod + '"]').forEach(cb => {
          cb.checked = modToggle.checked;
        });
        syncToggles();
      });
    });

    allChecks.forEach(cb => cb.addEventListener('change', syncToggles));
    syncToggles();

    document.getElementById('staffForm')?.addEventListener('submit', function () {
      const btn = document.getElementById('saveStaffBtn');
      if (btn) {
        btn.disabled = true;
        btn.querySelector('.spinner-border')?.classList.remove('d-none');
        btn.querySelector('.btn-icon')?.classList.add('d-none');
      }
    });
  });
</script>
@endpush
