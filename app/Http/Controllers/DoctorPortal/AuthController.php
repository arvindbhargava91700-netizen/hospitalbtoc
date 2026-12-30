<?php

namespace App\Http\Controllers\DoctorPortal;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\DoseDuration;
use App\Models\DoseInterval;
use App\Models\Medicine;
use App\Models\MedicineDosage;
use App\Models\Prescription;
use App\Models\User;
use App\Models\WebSetting;
use App\Services\ActivityLogger;
use App\Services\AppointmentNotifier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('doctor')->check()) {
            return redirect()->route('doctor_portal.dashboard');
        }

        return view('doctor-portal.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('doctor')->attempt($credentials, $remember)) {
            $doctor = Auth::guard('doctor')->user();
            if (! $doctor->is_active) {
                Auth::guard('doctor')->logout();

                return back()->withErrors(['email' => 'Your doctor account is currently inactive. Please contact admin.'])->onlyInput('email');
            }

            $request->session()->regenerate();
            ActivityLogger::log('login', 'Auth', $doctor->id, "Doctor {$doctor->name} logged in", null, null, 'doctor', $doctor->id, $doctor->name, $doctor->email);

            return redirect()->route('doctor_portal.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function dashboard(): View
    {
        $doctor = Auth::guard('doctor')->user();
        $baseQuery = Appointment::where('doctor_name', $doctor->name);

        $totalAppointments = (clone $baseQuery)->count();
        $pendingCount = (clone $baseQuery)->where('status', 'Pending')->count();
        $confirmedCount = (clone $baseQuery)->where('status', 'Confirmed')->count();
        $cancelledCount = (clone $baseQuery)->where('status', 'Cancelled')->count();

        $latestAppointments = (clone $baseQuery)->latest()->take(7)->get();

        // Database-agnostic monthly grouping for Chart.js
        $year = now()->year;
        $monthlyCounts = array_fill(0, 12, 0);
        $yearAppointments = (clone $baseQuery)
            ->whereYear('created_at', $year)
            ->get(['created_at']);

        foreach ($yearAppointments as $appt) {
            if ($appt->created_at) {
                $monthIndex = (int) $appt->created_at->format('n') - 1;
                $monthlyCounts[$monthIndex]++;
            }
        }

        return view('doctor-portal.dashboard', compact(
            'doctor',
            'totalAppointments',
            'pendingCount',
            'confirmedCount',
            'cancelledCount',
            'latestAppointments',
            'monthlyCounts',
            'year'
        ));
    }

    public function appointments(Request $request): View
    {
        $doctor = Auth::guard('doctor')->user();
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $appointments = Appointment::with('prescription')
            ->where('doctor_name', $doctor->name)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('patient_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('doctor-portal.appointments', compact('doctor', 'appointments', 'search', 'status', 'perPage'));
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $doctor = Auth::guard('doctor')->user();
        abort_unless($appointment->doctor_name === $doctor->name, 403);

        $data = $request->validate([
            'status' => ['required', 'in:Pending,Confirmed,Cancelled'],
        ]);

        $oldStatus = $appointment->status;
        $appointment->update(['status' => $data['status']]);

        if ($oldStatus !== $data['status'] && in_array($data['status'], ['Confirmed', 'Cancelled'], true)) {
            AppointmentNotifier::sendStatusUpdate($appointment);
        }

        return redirect()->route('doctor_portal.appointments')
            ->with('success', 'Appointment status updated.');
    }

    public function showAppointment(Appointment $appointment): View
    {
        $doctor = Auth::guard('doctor')->user();
        abort_unless($appointment->doctor_name === $doctor->name, 403);

        $appointment->load('prescription.items');
        $medicines = Medicine::orderBy('name')->get(['id', 'name', 'unit', 'unit_packing']);
        $dosages = MedicineDosage::orderBy('dosage')->pluck('dosage')->unique()->values();
        $intervals = DoseInterval::orderBy('name')->pluck('name');
        $durations = DoseDuration::orderBy('name')->pluck('name');

        return view('doctor-portal.appointment-show', compact(
            'doctor',
            'appointment',
            'medicines',
            'dosages',
            'intervals',
            'durations'
        ));
    }

    public function markVisitDone(Appointment $appointment): RedirectResponse
    {
        $doctor = Auth::guard('doctor')->user();
        abort_unless($appointment->doctor_name === $doctor->name, 403);

        $appointment->update([
            'visit_status' => 'Visited',
            'visited_at' => now(),
        ]);

        return redirect()->route('doctor_portal.appointments.show', $appointment)
            ->with('success', 'Patient visit marked as Done. You can now add the prescription.');
    }

    public function savePrescription(Request $request, Appointment $appointment): RedirectResponse
    {
        $doctor = Auth::guard('doctor')->user();
        abort_unless($appointment->doctor_name === $doctor->name, 403);

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:5000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['nullable', 'exists:medicines,id'],
            'items.*.medicine_name' => ['required', 'string', 'max:255'],
            'items.*.dosage' => ['nullable', 'string', 'max:100'],
            'items.*.dose_interval' => ['nullable', 'string', 'max:100'],
            'items.*.dose_duration' => ['nullable', 'string', 'max:100'],
            'items.*.instruction' => ['nullable', 'string', 'max:500'],
        ]);

        $prescription = DB::transaction(function () use ($appointment, $doctor, $validated) {
            if ($appointment->visit_status !== 'Visited') {
                $appointment->update([
                    'visit_status' => 'Visited',
                    'visited_at' => now(),
                ]);
            }

            $prescription = Prescription::firstOrNew(['appointment_id' => $appointment->id]);
            $prescription->doctor_id = $doctor->id;
            $prescription->notes = $validated['notes'] ?? null;
            if (! $prescription->prescription_no) {
                $nextId = (Prescription::max('id') ?? 0) + 1;
                $prescription->prescription_no = 'RX-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
            }
            $prescription->save();

            $prescription->items()->delete();

            foreach ($validated['items'] as $item) {
                $prescription->items()->create([
                    'medicine_id' => $item['medicine_id'] ?: null,
                    'medicine_name' => $item['medicine_name'],
                    'dosage' => $item['dosage'] ?? null,
                    'dose_interval' => $item['dose_interval'] ?? null,
                    'dose_duration' => $item['dose_duration'] ?? null,
                    'instruction' => $item['instruction'] ?? null,
                ]);
            }

            return $prescription;
        });

        AppointmentNotifier::sendPrescription($prescription);

        return redirect()->route('doctor_portal.appointments.show', $appointment)
            ->with('success', 'Prescription saved (' . $prescription->prescription_no . ') and sent to patient (Email / WhatsApp).');
    }

    public function printPrescription(Appointment $appointment): View
    {
        $doctor = Auth::guard('doctor')->user();
        abort_unless($appointment->doctor_name === $doctor->name, 403);

        $appointment->load(['prescription.items', 'user']);
        abort_unless($appointment->prescription, 404, 'No prescription found for this appointment.');

        $patient = $appointment->user ?: User::where('role', 'patient')
            ->where('name', $appointment->patient_name)
            ->first();
        $webSetting = WebSetting::first();
        $prescription = $appointment->prescription;
        $isPdf = false;

        return view('doctor-portal.prescription-print', compact('appointment', 'prescription', 'doctor', 'patient', 'webSetting', 'isPdf'));
    }

    public function downloadPrescription(Appointment $appointment): Response
    {
        $doctor = Auth::guard('doctor')->user();
        abort_unless($appointment->doctor_name === $doctor->name, 403);

        $appointment->load(['prescription.items', 'user']);
        abort_unless($appointment->prescription, 404, 'No prescription found for this appointment.');

        $patient = $appointment->user ?: User::where('role', 'patient')
            ->where('name', $appointment->patient_name)
            ->first();
        $webSetting = WebSetting::first();
        $prescription = $appointment->prescription;
        $isPdf = true;

        $pdf = Pdf::loadView('doctor-portal.prescription-print', compact('appointment', 'prescription', 'doctor', 'patient', 'webSetting', 'isPdf'))
            ->setPaper('a4', 'portrait');

        $filename = ($prescription->prescription_no ?: ('RX-' . str_pad((string) $prescription->id, 4, '0', STR_PAD_LEFT))) . '.pdf';

        return $pdf->download($filename);
    }

    public function profile(): View
    {
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');

        return view('doctor-portal.profile', [
            'doctor' => Auth::guard('doctor')->user(),
            'departments' => $departments,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $doctor = Auth::guard('doctor')->user();
        $oldName = $doctor->name;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('doctors', 'name')->ignore($doctor->id)],
            'department' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('doctors', 'email')->ignore($doctor->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'address' => ['nullable', 'string', 'max:255'],
            'availability' => ['nullable', 'array'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (! empty($data['password'])) {
            if (! Hash::check($data['current_password'], $doctor->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
            }
            $doctor->password = $data['password'];
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/doctors'), $filename);
            $doctor->photo = 'uploads/doctors/' . $filename;
        }

        $doctor->name = $data['name'];
        $doctor->department = $data['department'];
        $doctor->email = $data['email'];
        $doctor->phone = $data['phone'] ?? null;
        $doctor->qualification = $data['qualification'] ?? null;
        $doctor->blood_group = $data['blood_group'] ?? null;
        $doctor->address = $data['address'] ?? null;
        $doctor->availability = $data['availability'] ?? null;
        $doctor->bio = $data['bio'] ?? null;
        $doctor->save();

        // Keep appointment links intact if doctor changed display name
        if ($oldName !== $doctor->name) {
            Appointment::where('doctor_name', $oldName)->update(['doctor_name' => $doctor->name]);
        }

        return redirect()->route('doctor_portal.profile')->with('success', 'Profile updated successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $doctor = Auth::guard('doctor')->user();
        if ($doctor) {
            ActivityLogger::log('logout', 'Auth', $doctor->id, "Doctor {$doctor->name} logged out", null, null, 'doctor', $doctor->id, $doctor->name, $doctor->email);
        }
        Auth::guard('doctor')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('doctor_portal.login');
    }
}
