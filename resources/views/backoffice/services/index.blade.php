@extends('backoffice.layouts.app')

@section('title', 'Services - Max Cure Hospital Backoffice')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-end align-items-center">
      <a href="{{ route('backoffice.services.create') }}" class="btn btn-primary btn-sm shadow-sm">
        + Add Service
      </a>
    </div>
    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.services.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $size)
              <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="ms-2 small text-muted">entries</span>
        </div>

        <div class="col-md-auto ms-md-auto d-flex flex-wrap align-items-center gap-2">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search service..." style="width: 200px;">

          <select name="status" class="form-select form-select-sm" style="width: 120px;">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>

          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.services.index') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Category</th>
              <th>Description</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($services as $service)
              <tr>
                <td>#{{ str_pad($service->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <div class="d-flex align-items-center">
                    <img
                      src="{{ asset($service->image ?: 'img/about.jpg') }}"
                      alt="{{ $service->title }}"
                      style="width: 36px; height: 36px; object-fit: cover; border-radius: 6px;"
                      class="me-2"
                    >
                    <span class="fw-bold text-dark">{{ $service->title }}</span>
                  </div>
                </td>
                <td>{{ $service->category ?: '—' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($service->description ?: '—', 55) }}</td>
                <td>
                  @if ($service->is_active)
                    <span class="badge bg-success rounded-pill px-2 py-1">Active</span>
                  @else
                    <span class="badge bg-danger rounded-pill px-2 py-1">Inactive</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('backoffice.services.show', $service) }}" class="btn btn-primary btn-sm py-1 px-2">View</a>
                  <a href="{{ route('backoffice.services.edit', $service) }}" class="btn btn-primary btn-sm py-1 px-2">Edit</a>
                  <form method="POST" action="{{ route('backoffice.services.destroy', $service) }}" class="d-inline" onsubmit="return confirm('Delete this service?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm py-1 px-2">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">No services found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $services->firstItem() ?? 0 }} to {{ $services->lastItem() ?? 0 }} of {{ $services->total() }} entries
        </div>
        <div>
          {{ $services->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
@endsection
