@extends('backoffice.layouts.app')

@section('title', 'Dashboard - Max Cure Hospital Backoffice')

@push('styles')
<style>
  .kpi-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e6eef2;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
    padding: 26px 18px;
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(13, 148, 136, 0.1);
  }
  .kpi-icon {
    font-size: 2.4rem;
    color: #0d9488;
    line-height: 1;
    margin-bottom: 12px;
  }
  .kpi-label {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 6px;
  }
  .kpi-value {
    font-size: 2rem;
    font-weight: 700;
    color: #0d9488;
    line-height: 1.1;
  }
</style>
@endpush

@section('content')
  @php
    $hasAnyKpi = $canDoctors || $canDepartments || $canServices || $canAppointments
      || $canPatients || $canContacts || $canPharmacyMedicines || $canPharmacyBills || $canPharmacyPurchases;
    $showChart = $canDoctors || $canPatients || $canContacts || $canAppointments;
  @endphp

  @if ($hasAnyKpi)
    <!-- Dynamic KPI Cards (filtered by logged-in staff permissions) -->
    <div class="row g-3 mb-4">
      @if ($canDoctors)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.doctors.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-stethoscope-line"></i></div>
              <div class="kpi-label">Total Doctors</div>
              <div class="kpi-value">{{ $totalDoctors }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canDepartments)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.departments.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-building-2-line"></i></div>
              <div class="kpi-label">Departments</div>
              <div class="kpi-value">{{ $totalDepartments }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canServices)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.services.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-heart-pulse-line"></i></div>
              <div class="kpi-label">Services</div>
              <div class="kpi-value">{{ $totalServices }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canAppointments)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.appointments.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-calendar-check-line"></i></div>
              <div class="kpi-label">Appointments</div>
              <div class="kpi-value">{{ $totalAppointments }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canPatients)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.patients.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-user-heart-line"></i></div>
              <div class="kpi-label">Total Patients</div>
              <div class="kpi-value">{{ $totalPatients }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canContacts)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.contacts.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-mail-unread-line"></i></div>
              <div class="kpi-label">Contacts</div>
              <div class="kpi-value">{{ $totalContacts }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canPharmacyMedicines)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.pharmacy.medicines') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-capsule-line"></i></div>
              <div class="kpi-label">Medicines Stock</div>
              <div class="kpi-value">{{ $totalStockQty }}</div>
              <div class="small text-muted mt-1">{{ $totalMedicines }} medicines</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canPharmacyBills)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.pharmacy.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon"><i class="ri-file-list-3-line"></i></div>
              <div class="kpi-label">Pharmacy Bills</div>
              <div class="kpi-value">{{ $totalPharmacyBills }}</div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.pharmacy.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon text-success"><i class="ri-money-rupee-circle-line"></i></div>
              <div class="kpi-label">Total Earnings</div>
              <div class="kpi-value text-success">₹{{ number_format($totalEarnings, 2) }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canPharmacyPurchases)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.pharmacy.purchases') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon text-primary"><i class="ri-shopping-cart-2-line"></i></div>
              <div class="kpi-label">Total Purchase</div>
              <div class="kpi-value text-primary">₹{{ number_format($totalPurchases, 2) }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canPharmacyBills)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.pharmacy.index') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon text-danger"><i class="ri-error-warning-line"></i></div>
              <div class="kpi-label">Due Amount</div>
              <div class="kpi-value text-danger">₹{{ number_format($totalDueAmount, 2) }}</div>
            </div>
          </a>
        </div>
      @endif

      @if ($canPharmacyMedicines)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ route('backoffice.pharmacy.medicines') }}" class="text-decoration-none">
            <div class="kpi-card h-100">
              <div class="kpi-icon text-warning"><i class="ri-alert-line"></i></div>
              <div class="kpi-label">Low Stock (&le; 10)</div>
              <div class="kpi-value text-warning">{{ $lowStockCount }}</div>
            </div>
          </a>
        </div>
      @endif
    </div>
  @else
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body text-center py-5">
        <div class="kpi-icon mb-3"><i class="ri-shield-user-line"></i></div>
        <h5 class="fw-bold text-dark mb-1">Welcome, {{ $admin->name }}</h5>
        <p class="text-muted mb-0">Use the sidebar menu to access your assigned modules.</p>
      </div>
    </div>
  @endif

  <!-- Chart & Latest Appointments -->
  @if ($showChart || $canAppointments)
    <div class="row g-3">
      @if ($showChart)
        <div class="{{ $canAppointments ? 'col-lg-7' : 'col-12' }}">
          <div class="card h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0 fw-bold">Monthly Overview</h5>
              <span class="badge bg-light text-muted border">{{ date('Y') }}</span>
            </div>
            <div class="card-body">
              <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="patientVisitsChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      @endif

      @if ($canAppointments)
        <div class="{{ $showChart ? 'col-lg-5' : 'col-12' }}">
          <div class="card h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0 fw-bold">Latest Appointments</h5>
              <a href="{{ route('backoffice.appointments.index') }}" class="small fw-semibold text-decoration-none" style="color: #0d9488;">View All &rarr;</a>
            </div>
            <div class="card-body p-0 mt-2">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                  <thead class="table-light">
                    <tr>
                      <th class="ps-4">Patient</th>
                      <th>Department</th>
                      <th class="pe-4">Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($recentAppointments as $appointment)
                      <tr>
                        <td class="ps-4 fw-semibold text-dark">{{ $appointment->patient_name }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($appointment->department, 24) }}</td>
                        <td class="pe-4">
                          @if ($appointment->status === 'Confirmed')
                            <span class="badge bg-success rounded-pill px-2 py-1">Confirmed</span>
                          @elseif ($appointment->status === 'Cancelled')
                            <span class="badge bg-danger rounded-pill px-2 py-1">Cancelled</span>
                          @else
                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1">{{ $appointment->status }}</span>
                          @endif
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="3" class="text-center text-muted py-4">No appointments yet.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  @endif
@endsection

@push('scripts')
@if ($showChart)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  const ctx = document.getElementById('patientVisitsChart');
  if (ctx) {
    const datasets = [];
    @if ($canDoctors)
      datasets.push({
        label: 'Doctor',
        data: @json($monthlyDoctors),
        borderColor: '#3b82f6',
        backgroundColor: 'rgba(59, 130, 246, 0.14)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointRadius: 2,
        pointHoverRadius: 5,
        pointBackgroundColor: '#3b82f6'
      });
    @endif
    @if ($canPatients)
      datasets.push({
        label: 'Patient',
        data: @json($monthlyPatients),
        borderColor: '#16a34a',
        backgroundColor: 'rgba(22, 163, 74, 0.14)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointRadius: 2,
        pointHoverRadius: 5,
        pointBackgroundColor: '#16a34a'
      });
    @endif
    @if ($canContacts)
      datasets.push({
        label: 'Contact Us',
        data: @json($monthlyContacts),
        borderColor: '#f59e0b',
        backgroundColor: 'rgba(245, 158, 11, 0.14)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointRadius: 2,
        pointHoverRadius: 5,
        pointBackgroundColor: '#f59e0b'
      });
    @endif
    @if ($canAppointments)
      datasets.push({
        label: 'Appointment',
        data: @json($monthlyData),
        borderColor: '#0d9488',
        backgroundColor: 'rgba(13, 148, 136, 0.2)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointRadius: 2,
        pointHoverRadius: 5,
        pointBackgroundColor: '#0d9488'
      });
    @endif

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: datasets
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: {
            display: true,
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'rectRounded',
              padding: 16,
              font: { size: 12, weight: '600' }
            }
          }
        },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(0,0,0,0.05)' } }
        }
      }
    });
  }
</script>
@endif
@endpush
