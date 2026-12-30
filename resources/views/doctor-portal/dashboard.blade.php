@extends('doctor-portal.layout')

@section('title', 'Doctor Dashboard - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))
@section('breadcrumb', 'Dashboard')

@section('content')
  <!-- KPI Cards Row (Same Clinix Design) -->
  <div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body text-center py-4">
          <div class="text-primary mb-2" style="font-size: 2rem;">
            <i class="ri-calendar-check-line"></i>
          </div>
          <p class="mb-1 text-muted small">Total Appointments</p>
          <h2 class="fw-bold text-primary mb-0">{{ $totalAppointments }}</h2>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body text-center py-4">
          <div class="text-warning mb-2" style="font-size: 2rem;">
            <i class="ri-time-line"></i>
          </div>
          <p class="mb-1 text-muted small">Pending</p>
          <h2 class="fw-bold text-warning mb-0">{{ $pendingCount }}</h2>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body text-center py-4">
          <div class="text-success mb-2" style="font-size: 2rem;">
            <i class="ri-checkbox-circle-line"></i>
          </div>
          <p class="mb-1 text-muted small">Confirmed</p>
          <h2 class="fw-bold text-success mb-0">{{ $confirmedCount }}</h2>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body text-center py-4">
          <div class="text-danger mb-2" style="font-size: 2rem;">
            <i class="ri-close-circle-line"></i>
          </div>
          <p class="mb-1 text-muted small">Cancelled</p>
          <h2 class="fw-bold text-danger mb-0">{{ $cancelledCount }}</h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart & Latest Appointments Row -->
  <div class="row g-3">
    <div class="col-xl-7">
      <div class="card h-100">
        <div class="card-header bg-white border-0 pt-3 px-4 pb-0 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Monthly Appointments</h5>
          <span class="small text-muted">{{ $year }}</span>
        </div>
        <div class="card-body">
          <div style="position: relative; height: 260px;">
            <canvas id="doctorMonthlyChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-5">
      <div class="card h-100">
        <div class="card-header bg-white border-0 pt-3 px-4 pb-2 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Latest Appointments</h5>
          <a href="{{ route('doctor_portal.appointments') }}" class="small text-primary text-decoration-none fw-semibold">View All &rarr;</a>
        </div>
        <div class="card-body pt-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
              <thead>
                <tr>
                  <th>Patient</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($latestAppointments as $appt)
                  <tr>
                    <td class="fw-semibold text-dark">{{ $appt->patient_name }}</td>
                    <td>{{ $appt->appointment_date ?: '—' }}</td>
                    <td>
                      @if ($appt->status === 'Confirmed')
                        <span class="badge bg-success rounded-pill px-2 py-1">Confirmed</span>
                      @elseif ($appt->status === 'Cancelled')
                        <span class="badge bg-danger rounded-pill px-2 py-1">Cancelled</span>
                      @else
                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1">Pending</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="3" class="text-center text-muted py-4">No appointments assigned yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('doctorMonthlyChart');
    if (!ctx) return;

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Appointments',
          data: @json($monthlyCounts),
          borderColor: '#0f766e',
          backgroundColor: 'rgba(15, 118, 110, 0.2)',
          fill: true,
          tension: 0.35,
          pointRadius: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision: 0 }
          }
        }
      }
    });
  });
</script>
@endpush
