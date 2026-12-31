@extends('backoffice.layouts.app')

@section('title', $doctor->name . ' - Max Cure Hospital Backoffice')

@section('content')
  <style>
    .doctor-profile-banner {
      height: 110px;
      background: linear-gradient(135deg, #0f766e 0%, #14b8a6 60%, #2dd4bf 100%);
      border-radius: 0.5rem 0.5rem 0 0;
    }
    .doctor-avatar-wrap {
      margin-top: -58px;
    }
    .doctor-avatar {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border: 4px solid #ffffff;
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
      background-color: #f8fafc;
    }
    .doctor-status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 600;
    }
    .doctor-status-active {
      background-color: #dcfce7;
      color: #15803d;
    }
    .doctor-status-inactive {
      background-color: #fee2e2;
      color: #b91c1c;
    }
    .doctor-dept-badge {
      display: inline-block;
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      background-color: #ccfbf1;
      color: #0f766e;
    }
    .info-item {
      display: flex;
      align-items: flex-start;
      padding: 0.75rem 0;
      border-bottom: 1px solid #f1f5f9;
    }
    .info-item:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }
    .info-icon {
      width: 34px;
      height: 34px;
      border-radius: 0.5rem;
      background-color: #f0fdfa;
      color: #0d9488;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-right: 0.85rem;
      flex-shrink: 0;
      font-size: 0.9rem;
    }
    .doctor-bio {
      color: #334155;
      line-height: 1.7;
      font-size: 0.95rem;
    }
    .doctor-bio p:last-child {
      margin-bottom: 0;
    }
  </style>

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h4 mb-1 font-weight-bold text-dark">Doctor Profile</h1>
      <p class="text-muted small mb-0">View and manage doctor details, contact information, and biography</p>
    </div>
    <div class="mt-2 mt-sm-0">
      <a href="{{ route('backoffice.doctors.edit', $doctor) }}" class="btn btn-primary btn-sm mr-2 px-3 shadow-sm d-inline-flex align-items-center" style="gap: 5px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Edit Profile
      </a>
      <a href="{{ route('backoffice.doctors.index') }}" class="btn btn-light btn-sm px-3 shadow-sm border">
        &larr; Back to Doctors
      </a>
    </div>
  </div>

  {{-- Profile Header Card --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="doctor-profile-banner"></div>
    <div class="card-body px-4 pb-4 pt-0">
      <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between">
        <div class="d-flex flex-column flex-sm-row align-items-sm-end">
          <div class="doctor-avatar-wrap mr-sm-4 mb-3 mb-sm-0">
            <img src="{{ asset($doctor->photo ?: 'images/team/1.jpg') }}" alt="{{ $doctor->name }}" class="doctor-avatar">
          </div>
          <div class="pb-1">
            <div class="d-flex flex-wrap align-items-center mb-1" style="gap: 8px;">
              <h2 class="h4 font-weight-bold text-dark mb-0">{{ $doctor->name }}</h2>
              @if ($doctor->is_active)
                <span class="doctor-status-badge doctor-status-active">
                  <span style="width:7px;height:7px;border-radius:50%;background:#16a34a;display:inline-block;"></span>
                  Active
                </span>
              @else
                <span class="doctor-status-badge doctor-status-inactive">
                  <span style="width:7px;height:7px;border-radius:50%;background:#dc2626;display:inline-block;"></span>
                  Inactive
                </span>
              @endif
            </div>
            <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 10px;">
              @if ($doctor->department)
                <span class="doctor-dept-badge">{{ $doctor->department }}</span>
              @endif
              @if ($doctor->qualification)
                <span class="text-muted small font-weight-medium d-inline-flex align-items-center" style="gap: 5px;">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                  {{ $doctor->qualification }}
                </span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Details Grid --}}
  <div class="row">
    {{-- Left Column: Contact & Personal Info --}}
    <div class="col-lg-4 mb-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white border-bottom py-3 px-4">
          <h6 class="mb-0 font-weight-bold text-dark">Contact &amp; Details</h6>
        </div>
        <div class="card-body p-4">
          <div class="info-item pt-0">
            <div class="info-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div>
              <div class="small text-muted">Phone</div>
              <div class="font-weight-semibold text-dark">{{ $doctor->phone ?: '—' }}</div>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div class="text-break">
              <div class="small text-muted">Email</div>
              <div class="font-weight-semibold text-dark">{{ $doctor->email ?: '—' }}</div>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
            </div>
            <div>
              <div class="small text-muted">Blood Group</div>
              <div class="font-weight-semibold text-dark">{{ $doctor->blood_group ?: '—' }}</div>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <div class="small text-muted">Address</div>
              <div class="font-weight-semibold text-dark">{{ $doctor->address ?: '—' }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Right Column: Biography & Availability --}}
    <div class="col-lg-8 mb-4">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
          <h6 class="mb-0 font-weight-bold text-dark">About Doctor</h6>
        </div>
        <div class="card-body p-4">
          @if ($doctor->bio)
            <div class="doctor-bio">
              {!! $doctor->bio !!}
            </div>
          @else
            <p class="text-muted mb-0 font-italic">No biography has been added for this doctor yet.</p>
          @endif
        </div>
      </div>

      @if (!empty($doctor->availability) && is_array($doctor->availability))
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white border-bottom py-3 px-4">
            <h6 class="mb-0 font-weight-bold text-dark">Availability Schedule</h6>
          </div>
          <div class="card-body p-4">
            <div class="d-flex flex-wrap" style="gap: 8px;">
              @foreach ($doctor->availability as $slot)
                <span class="badge badge-light border px-3 py-2 text-dark font-weight-normal">
                  {{ is_array($slot) ? implode(' - ', array_filter($slot)) : $slot }}
                </span>
              @endforeach
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
