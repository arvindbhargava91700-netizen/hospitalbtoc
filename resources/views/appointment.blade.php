@extends('layouts.app')

@section('title', 'Appointment - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Appointment</h5>
                        <h1 class="display-4">Make An Appointment For Your Family</h1>
                    </div>
                    <p class="mb-5">Book your consultation with our experienced doctors at Max Cure Hospital, Kanpur. For 24&times;7 emergency support, call us at <strong>{{ $webSetting?->phone ?: '9305196507' }}</strong>.</p>
                    <a class="btn btn-primary rounded-pill py-3 px-5 me-3" href="{{ route('doctor') }}">Find Doctor</a>
                    <a class="btn btn-outline-primary rounded-pill py-3 px-5" href="{{ route('contact') }}">Contact Us</a>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light text-center rounded p-5">
                        <h1 class="mb-4">Book An Appointment</h1>
                        <form method="POST" action="{{ route('appointment.store') }}" class="appoinment-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 text-start">
                                    <select name="department" id="appointment_department" class="form-select bg-white border-0 appointment-select2" style="height: 55px;" required>
                                        <option value="">Choose Department</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 text-start">
                                    <select name="doctor_name" id="appointment_doctor" class="form-select bg-white border-0 appointment-select2" style="height: 55px;">
                                        <option value="">Select Doctor</option>
                                        @foreach ($doctors as $doc)
                                            <option value="{{ $doc }}">{{ $doc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="patient_name" class="form-control bg-white border-0" placeholder="Your Name" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="phone" class="form-control bg-white border-0" placeholder="Phone Number" style="height: 55px;" required>
                                </div>
                                <div class="col-12">
                                    <input type="email" name="email" class="form-control bg-white border-0" placeholder="Email Address (for confirmation)" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="date" name="appointment_date" class="form-control bg-white border-0" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <select name="time" class="form-select bg-white border-0" style="height: 55px;">
                                        <option value="">Select slot...</option>
                                        <option value="Morning (09:00–11:00)">Morning (09:00–11:00)</option>
                                        <option value="Midday (11:30–13:30)">Midday (11:30–13:30)</option>
                                        <option value="Afternoon (15:00–17:30)">Afternoon (15:00–17:30)</option>
                                        <option value="Evening (17:30–19:30)">Evening (17:30–19:30)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control bg-white border-0" rows="3" placeholder="Your Message (Optional)"></textarea>
                                </div>
                                <div class="col-12">
                                    <button id="appointmentBtn" class="btn btn-primary w-100 py-3" type="submit">
                                        <span id="appointmentBtnText">Make An Appointment</span>
                                        <span id="appointmentBtnSpinner" class="d-none">
                                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            Booking...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        $('#appointment_department').select2({
            placeholder: 'Choose Department',
            allowClear: true,
            width: '100%'
        });

        $('#appointment_doctor').select2({
            placeholder: 'Select Doctor',
            allowClear: true,
            width: '100%'
        });
    });

    document.querySelector('.appoinment-form')?.addEventListener('submit', function () {
        var btn = document.getElementById('appointmentBtn');
        btn.disabled = true;
        document.getElementById('appointmentBtnText').classList.add('d-none');
        document.getElementById('appointmentBtnSpinner').classList.remove('d-none');
    });
</script>
@endpush
