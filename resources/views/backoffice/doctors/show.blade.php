@extends('backoffice.layouts.app')

@section('title', $doctor->name . ' - Max Cure Hospital Backoffice')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0 font-weight-bold text-dark">Doctor Profile</h1>
    <div>
      <a href="{{ route('backoffice.doctors.edit', $doctor) }}" class="btn btn-primary btn-sm mr-2">Edit</a>
      <a href="{{ route('backoffice.doctors.index') }}" class="btn btn-light btn-sm shadow-sm">&larr; Back to Doctors</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body p-4">
      <div class="row align-items-center">
        <div class="col-md-3 text-center mb-3 mb-md-0">
          <img src="{{ asset($doctor->photo ?: 'images/team/1.jpg') }}" alt="{{ $doctor->name }}" class="img-fluid rounded" style="max-height: 220px; object-fit: cover;">
        </div>
        <div class="col-md-9">
          <h3 class="font-weight-bold text-dark mb-1">{{ $doctor->name }}</h3>
          <p class="text-primary font-weight-bold mb-2">{{ $doctor->department }}</p>
          <p class="mb-2"><strong>Qualification:</strong> {{ $doctor->qualification ?: '—' }}</p>
          <p class="mb-2"><strong>Phone:</strong> {{ $doctor->phone ?: '—' }}</p>
          <p class="mb-2">
            <strong>Status:</strong>
            @if ($doctor->is_active)
              <span class="badge badge-soft-success px-2 py-1">Active</span>
            @else
              <span class="badge badge-soft-danger px-2 py-1">Inactive</span>
            @endif
          </p>
          @if ($doctor->bio)
            <p class="mt-3 text-muted mb-0">{{ $doctor->bio }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
