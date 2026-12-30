@extends('backoffice.layouts.app')

@section('title', $department->name . ' - Max Cure Hospital Backoffice')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0 font-weight-bold text-dark">Department Details</h1>
    <div>
      <a href="{{ route('backoffice.departments.edit', $department) }}" class="btn btn-primary btn-sm mr-2">Edit</a>
      <a href="{{ route('backoffice.departments.index') }}" class="btn btn-light btn-sm shadow-sm">&larr; Back to Departments</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body p-4">
      <div class="row align-items-center">
        @if ($department->image)
          <div class="col-md-3 text-center mb-3 mb-md-0">
            <img src="{{ asset($department->image) }}" alt="{{ $department->name }}" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
          </div>
        @endif
        <div class="{{ $department->image ? 'col-md-9' : 'col-12' }}">
          <h3 class="font-weight-bold text-dark mb-2">{{ $department->name }}</h3>
          <p class="mb-2">
            <strong>Status:</strong>
            @if ($department->is_active)
              <span class="badge badge-soft-success px-2 py-1">Active</span>
            @else
              <span class="badge badge-soft-danger px-2 py-1">Inactive</span>
            @endif
          </p>
          <p class="mt-3 text-muted mb-0">{{ $department->description ?: 'No description provided.' }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
