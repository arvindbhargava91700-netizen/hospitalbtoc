<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Services\AppointmentNotifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('qualification', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($department = $request->input('department')) {
            $query->where('department', $department);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $perPage = (int) $request->input('per_page', 10);
        $doctors = $query->paginate(in_array($perPage, [10, 25, 50]) ? $perPage : 10)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');

        return view('backoffice.doctors.index', compact('doctors', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');

        return view('backoffice.doctors.form', [
            'doctor' => new Doctor(['is_active' => true]),
            'departments' => $departments,
        ]);
    }

    public function store(Request $request)
    {
        $plainPassword = (string) ($request->input('password') ?: 'password');
        $data = $this->validatedData($request);
        $data['password'] = $plainPassword;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/doctors'), $filename);
            $data['photo'] = 'uploads/doctors/' . $filename;
        }

        $doctor = Doctor::create($data);

        AppointmentNotifier::sendDoctorCredentials($doctor, $plainPassword);

        return redirect()->route('backoffice.doctors.index')->with('success', 'Doctor added successfully. Login credentials sent via Email/WhatsApp.');
    }

    public function show(Doctor $doctor)
    {
        return view('backoffice.doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');

        return view('backoffice.doctors.form', compact('doctor', 'departments'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $this->validatedData($request, $doctor);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/doctors'), $filename);
            $data['photo'] = 'uploads/doctors/' . $filename;
        }

        $doctor->update($data);

        return redirect()->route('backoffice.doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('backoffice.doctors.index')->with('success', 'Doctor deleted successfully.');
    }

    private function validatedData(Request $request, ?Doctor $doctor = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('doctors', 'name')->ignore($doctor?->id)],
            'department' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('doctors', 'email')->ignore($doctor?->id)],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'address' => ['nullable', 'string', 'max:255'],
            'availability' => ['nullable', 'array'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
