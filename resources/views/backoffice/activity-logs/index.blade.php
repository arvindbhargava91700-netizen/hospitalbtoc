@extends('backoffice.layouts.app')

@section('title', 'Activity Logs - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Activity Logs')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h5 class="card-title mb-0">System Activity Logs</h5>
        <small class="text-muted">Tracks who performed each action, IP address, browser, OS, old data &amp; new data.</small>
      </div>
      @if ($logs->total() > 0)
        <form method="POST" action="{{ route('backoffice.activity_logs.clear') }}" onsubmit="return confirm('Clear ALL activity logs? This cannot be undone.');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-outline-danger btn-sm">
            <i class="ri-delete-bin-6-line me-1"></i> Clear All Logs
          </button>
        </form>
      @endif
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.activity_logs.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([15, 25, 50, 100] as $size)
              <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md ms-md-auto d-flex flex-wrap justify-content-md-end align-items-center gap-2">
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="User, IP, browser, description..." style="width: 195px;">
          <select name="actor_type" class="form-select form-select-sm" style="width: 120px;">
            <option value="">All Roles</option>
            @foreach (['admin', 'doctor', 'patient', 'customer', 'guest'] as $role)
              <option value="{{ $role }}" {{ $actorType === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
            @endforeach
          </select>
          <select name="action" class="form-select form-select-sm" style="width: 120px;">
            <option value="">All Actions</option>
            @foreach ($actions as $act)
              <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ ucfirst($act) }}</option>
            @endforeach
          </select>
          <select name="module" class="form-select form-select-sm" style="width: 140px;">
            <option value="">All Modules</option>
            @foreach ($modules as $mod)
              <option value="{{ $mod }}" {{ $module === $mod ? 'selected' : '' }}>{{ $mod }}</option>
            @endforeach
          </select>
          <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" style="width: 145px;">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.activity_logs.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.84rem;">
          <thead>
            <tr class="text-nowrap">
              <th>Date &amp; Time</th>
              <th>User</th>
              <th>Action</th>
              <th>Module</th>
              <th>Description</th>
              <th>IP Address</th>
              <th>Browser / OS</th>
              <th class="text-end" style="width: 100px;">Details</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($logs as $log)
              <tr>
                <td class="text-nowrap">
                  <div>{{ $log->created_at?->format('d M Y') }}</div>
                  <small class="text-muted">{{ $log->created_at?->format('h:i:s A') }}</small>
                </td>
                <td>
                  <div class="fw-semibold text-dark">{{ $log->actor_name ?: 'Guest' }}</div>
                  <span class="badge bg-light text-dark border" style="font-size: 0.68rem;">{{ ucfirst($log->actor_type) }}</span>
                </td>
                <td>
                  @if ($log->action === 'created')
                    <span class="badge bg-success rounded-pill px-2 py-1">Created</span>
                  @elseif ($log->action === 'updated')
                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1">Updated</span>
                  @elseif ($log->action === 'deleted')
                    <span class="badge bg-danger rounded-pill px-2 py-1">Deleted</span>
                  @elseif ($log->action === 'login')
                    <span class="badge bg-primary rounded-pill px-2 py-1">Login</span>
                  @elseif ($log->action === 'logout')
                    <span class="badge bg-secondary rounded-pill px-2 py-1">Logout</span>
                  @else
                    <span class="badge bg-info text-dark rounded-pill px-2 py-1">{{ ucfirst($log->action) }}</span>
                  @endif
                </td>
                <td><span class="fw-semibold">{{ $log->module }}</span></td>
                <td>{{ \Illuminate\Support\Str::limit($log->description, 50) }}</td>
                <td class="text-nowrap"><code>{{ $log->ip_address ?: '—' }}</code></td>
                <td class="text-nowrap">
                  <div>{{ $log->browser ?: 'Unknown' }}</div>
                  <small class="text-muted">{{ $log->platform ?: 'Unknown' }}</small>
                </td>
                <td class="text-end text-nowrap">
                  <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#logModal-{{ $log->id }}" title="View Details & Diff">
                    <i class="ri-eye-line"></i>
                  </button>
                  <form method="POST" action="{{ route('backoffice.activity_logs.destroy', $log) }}" class="d-inline" onsubmit="return confirm('Delete this log entry?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-5">
                  <i class="ri-history-line d-block mb-2" style="font-size: 2rem;"></i>
                  No activity logs recorded yet. Perform any login, create, update, or delete action to see logs here.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $logs->firstItem() ?? 0 }} to {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} entries
        </div>
        <div>
          {{ $logs->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>

  {{-- Log Detail & Old vs New Diff Modals --}}
  @foreach ($logs as $log)
    <div class="modal fade" id="logModal-{{ $log->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title mb-0 text-white">
              Activity #{{ $log->id }} — {{ ucfirst($log->action) }} {{ $log->module }}
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body small">
            <div class="row g-2 mb-3 bg-light p-3 rounded">
              <div class="col-md-4"><strong>Actor:</strong> {{ $log->actor_name }} ({{ ucfirst($log->actor_type) }})</div>
              <div class="col-md-4"><strong>Email:</strong> {{ $log->actor_email ?: '—' }}</div>
              <div class="col-md-4"><strong>Date:</strong> {{ $log->created_at?->format('d M Y, h:i:s A') }}</div>
              <div class="col-md-4"><strong>IP Address:</strong> <code>{{ $log->ip_address ?: '—' }}</code></div>
              <div class="col-md-4"><strong>Browser / OS:</strong> {{ $log->browser }} / {{ $log->platform }}</div>
              <div class="col-md-4"><strong>Method:</strong> <span class="badge bg-secondary">{{ $log->method ?: '—' }}</span></div>
              <div class="col-12"><strong>URL:</strong> <code>{{ $log->url ?: '—' }}</code></div>
              <div class="col-12"><strong>User Agent:</strong> <span class="text-muted">{{ $log->user_agent ?: '—' }}</span></div>
            </div>

            @if ($log->old_data || $log->new_data)
              <div class="row g-3">
                <div class="col-md-6">
                  <h6 class="fw-bold text-danger mb-2">Old Data</h6>
                  <pre class="bg-light border rounded p-3 mb-0" style="max-height: 300px; overflow: auto; font-size: 0.78rem;">{{ $log->old_data ? json_encode($log->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '—' }}</pre>
                </div>
                <div class="col-md-6">
                  <h6 class="fw-bold text-success mb-2">New Data</h6>
                  <pre class="bg-light border rounded p-3 mb-0" style="max-height: 300px; overflow: auto; font-size: 0.78rem;">{{ $log->new_data ? json_encode($log->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '—' }}</pre>
                </div>
              </div>
            @else
              <p class="text-muted mb-0">{{ $log->description }}</p>
            @endif
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  @endforeach
@endsection
