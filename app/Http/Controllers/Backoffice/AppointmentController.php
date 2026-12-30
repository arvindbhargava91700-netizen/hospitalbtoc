<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use App\Services\AppointmentNotifier;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('doctor_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($department = $request->input('department')) {
            $query->where('department', $department);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $perPage = (int) $request->input('per_page', 10);
        $appointments = $query->paginate(in_array($perPage, [10, 25, 50]) ? $perPage : 10)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');

        return view('backoffice.appointments.index', compact('appointments', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');
        $doctors = Doctor::where('is_active', true)->orderBy('name')->pluck('name');

        return view('backoffice.appointments.create', compact('departments', 'doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'appointment_date' => ['required', 'string', 'max:50'],
            'time' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:Pending,Confirmed,Cancelled'],
            'message' => ['nullable', 'string'],
        ]);

        $appointment = Appointment::create($data);

        User::syncPatientFromAppointment($appointment);
        AppointmentNotifier::sendBookingConfirmation($appointment);

        return redirect()->route('backoffice.appointments.index')->with('success', 'Appointment created successfully.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Pending,Confirmed,Cancelled'],
        ]);

        $oldStatus = $appointment->status;
        $appointment->update(['status' => $data['status']]);

        if ($oldStatus !== $data['status'] && in_array($data['status'], ['Confirmed', 'Cancelled'], true)) {
            AppointmentNotifier::sendStatusUpdate($appointment);
        }

        return redirect()->route('backoffice.appointments.index')->with('success', 'Appointment status updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('backoffice.appointments.index')->with('success', 'Appointment deleted.');
    }
}
