@extends('backoffice.layouts.app')

@section('title', 'Role & Permission - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Role & Permission')

@section('content')
  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  {{-- KPI Summary Cards --}}
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
            <i class="ri-team-line"></i>
          </div>
          <div>
            <div class="small text-muted">Total Staff</div>
            <h4 class="fw-bold mb-0">{{ $totalStaff }}</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
            <i class="ri-shield-star-line"></i>
          </div>
          <div>
            <div class="small text-muted">Super Admins</div>
            <h4 class="fw-bold mb-0">{{ $totalSuperAdmins }}</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
            <i class="ri-user-settings-line"></i>
          </div>
          <div>
            <div class="small text-muted">Sub Admins / Staff</div>
            <h4 class="fw-bold mb-0">{{ $totalSubAdmins }}</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
            <i class="ri-key-2-line"></i>
          </div>
          <div>
            <div class="small text-muted">Total Permissions</div>
            <h4 class="fw-bold mb-0">{{ $totalPermissions }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Staff Table Card --}}
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h5 class="card-title mb-0">Staff &amp; Permission Management</h5>
        <small class="text-muted">Register staff members in <code>admins</code> table and assign module-wise permissions.</small>
      </div>
      <a href="{{ route('backoffice.staff.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="ri-user-add-line me-1"></i> Register Staff
      </a>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.staff.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-md-auto ms-md-auto d-flex gap-2">
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search name, email, role..." style="width: 220px;">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-search-line me-1"></i> Search
          </button>
          @if ($search !== '')
            <a href="{{ route('backoffice.staff.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
          @endif
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Staff Member</th>
              <th>Email</th>
              <th>Role</th>
              <th>Designation</th>
              <th>Permissions</th>
              <th class="text-end" style="width: 140px;">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($staffList as $staff)
              <tr>
                <td>#{{ str_pad($staff->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    @if ($staff->photo)
                      <img src="{{ asset($staff->photo) }}" alt="{{ $staff->name }}" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;">
                    @else
                      <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                        {{ strtoupper(substr($staff->name ?? 'S', 0, 1)) }}
                      </div>
                    @endif
                    <div class="fw-semibold text-dark">{{ $staff->name }}</div>
                  </div>
                </td>
                <td>
                  <div>{{ $staff->email }}</div>
                  @if ($staff->phone)
                    <small class="text-muted">{{ $staff->phone }}</small>
                  @endif
                </td>
                <td>
                  @if ($staff->isSuperAdmin())
                    <span class="badge bg-success rounded-pill px-2 py-1">Super Admin</span>
                  @else
                    <span class="badge bg-primary rounded-pill px-2 py-1">{{ ucwords(str_replace('_', ' ', $staff->role ?? 'sub_admin')) }}</span>
                  @endif
                </td>
                <td>{{ $staff->designation ?: 'Admin' }}</td>
                <td>
                  @if ($staff->isSuperAdmin())
                    <span class="badge bg-success rounded-pill px-2 py-1">All Access</span>
                  @else
                    <span class="badge bg-info text-dark rounded-pill px-2 py-1">
                      {{ $staff->permissions->count() }} / {{ $totalPermissions }}
                    </span>
                  @endif
                </td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('backoffice.staff.edit', $staff) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit Staff & Permissions">
                    <i class="ri-shield-keyhole-line me-1"></i> Edit
                  </a>
                  @if (! $staff->isSuperAdmin() && auth('admin')->id() !== $staff->id)
                    <form method="POST" action="{{ route('backoffice.staff.destroy', $staff) }}" class="d-inline" onsubmit="return confirm('Delete this staff member?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                        <i class="ri-delete-bin-line"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No staff members found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $staffList->firstItem() ?? 0 }} to {{ $staffList->lastItem() ?? 0 }} of {{ $staffList->total() }} entries
        </div>
        <div>
          {{ $staffList->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
@endsection
