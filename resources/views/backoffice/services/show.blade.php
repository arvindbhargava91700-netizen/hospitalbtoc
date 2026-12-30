@extends('backoffice.layouts.app')

@section('title', $service->title . ' - Max Cure Hospital Backoffice')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0 font-weight-bold text-dark">Service Details</h1>
    <div>
      <a href="{{ route('backoffice.services.edit', $service) }}" class="btn btn-primary btn-sm mr-2">Edit</a>
      <a href="{{ route('backoffice.services.index') }}" class="btn btn-light btn-sm shadow-sm">&larr; Back to Services</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body p-4">
      <div class="row align-items-center">
        @if ($service->image)
          <div class="col-md-3 text-center mb-3 mb-md-0">
            <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
          </div>
        @endif
        <div class="{{ $service->image ? 'col-md-9' : 'col-12' }}">
          <h3 class="font-weight-bold text-dark mb-1">{{ $service->title }}</h3>
          <p class="text-primary font-weight-bold mb-2">{{ $service->category ?: 'General Service' }}</p>
          <p class="mb-2">
            <strong>Status:</strong>
            @if ($service->is_active)
              <span class="badge badge-soft-success px-2 py-1">Active</span>
            @else
              <span class="badge badge-soft-danger px-2 py-1">Inactive</span>
            @endif
          </p>
          <p class="mt-3 text-muted mb-0">{{ $service->description ?: 'No description provided.' }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
