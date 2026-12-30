<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $gender = trim((string) $request->query('gender', ''));
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $patients = User::where('role', 'patient')
            ->withCount('appointments')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($gender !== '', fn ($q) => $q->where('gender', $gender))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('backoffice.patients.index', compact('patients', 'search', 'gender', 'perPage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'phone' => ['nullable', 'string', 'max:50', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
        ]);

        User::create([
            'name' => $validated['name'],
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'] ?: null,
            'email' => $validated['email'] ?: null,
            'role' => 'patient',
            'password' => Str::random(16),
        ]);

        return redirect()->route('backoffice.patients.index')
            ->with('success', 'Patient added successfully.');
    }

    public function update(Request $request, User $patient): RedirectResponse
    {
        abort_unless($patient->role === 'patient', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'phone' => ['nullable', 'string', 'max:50', Rule::unique('users', 'phone')->ignore($patient->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($patient->id)],
        ]);

        $patient->update([
            'name' => $validated['name'],
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'] ?: null,
            'email' => $validated['email'] ?: null,
        ]);

        return redirect()->route('backoffice.patients.index')
            ->with('success', 'Patient updated successfully.');
    }

    public function destroy(User $patient): RedirectResponse
    {
        abort_unless($patient->role === 'patient', 404);
        $patient->delete();

        return redirect()->route('backoffice.patients.index')
            ->with('success', 'Patient deleted successfully.');
    }
}
