<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Permission;
use App\Services\AppointmentNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffPermissionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $staffList = Admin::with('permissions')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $totalPermissions = Permission::count();
        $totalStaff = Admin::count();
        $totalSuperAdmins = Admin::where('role', 'super_admin')->orWhere('designation', 'Super Admin')->count();
        $totalSubAdmins = max(0, $totalStaff - $totalSuperAdmins);

        return view('backoffice.staff-permissions.index', compact(
            'staffList',
            'search',
            'totalPermissions',
            'totalStaff',
            'totalSuperAdmins',
            'totalSubAdmins'
        ));
    }

    public function create(): View
    {
        $groupedPermissions = Permission::orderBy('id')->get()->groupBy('module');

        return view('backoffice.staff-permissions.form', [
            'staff' => new Admin(['role' => 'sub_admin', 'designation' => 'Staff']),
            'groupedPermissions' => $groupedPermissions,
            'assignedIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'string', 'max:60'],
            'designation' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'staff_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/admins'), $filename);
            $data['photo'] = 'uploads/admins/' . $filename;
        }

        $plainPassword = $data['password'];

        $staff = Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'role' => $data['role'],
            'designation' => $data['designation'],
            'password' => $plainPassword,
            'photo' => $data['photo'] ?? null,
        ]);

        $staff->permissions()->sync($data['permissions'] ?? []);

        AppointmentNotifier::sendStaffCredentials($staff, $plainPassword);

        return redirect()->route('backoffice.staff.index')
            ->with('success', "Staff account '{$staff->name}' registered and login credentials sent (Email / WhatsApp).");
    }

    public function edit(Admin $staff): View
    {
        $groupedPermissions = Permission::orderBy('id')->get()->groupBy('module');
        $assignedIds = $staff->permissions()->pluck('permissions.id')->all();

        return view('backoffice.staff-permissions.form', compact('staff', 'groupedPermissions', 'assignedIds'));
    }

    public function update(Request $request, Admin $staff): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($staff->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'string', 'max:60'],
            'designation' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'role' => $data['role'],
            'designation' => $data['designation'],
        ];

        if (! empty($data['password'])) {
            $updateData['password'] = $data['password'];
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'staff_' . $staff->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/admins'), $filename);
            $updateData['photo'] = 'uploads/admins/' . $filename;
        }

        $staff->update($updateData);
        $staff->permissions()->sync($data['permissions'] ?? []);

        return redirect()->route('backoffice.staff.index')
            ->with('success', "Staff '{$staff->name}' & permissions updated successfully.");
    }

    public function destroy(Admin $staff): RedirectResponse
    {
        if (Auth::guard('admin')->id() === $staff->id) {
            return redirect()->route('backoffice.staff.index')
                ->withErrors(['delete' => 'You cannot delete your own logged-in account.']);
        }

        if ($staff->isSuperAdmin()) {
            return redirect()->route('backoffice.staff.index')
                ->withErrors(['delete' => 'Super Admin account cannot be deleted.']);
        }

        $staff->delete();

        return redirect()->route('backoffice.staff.index')
            ->with('success', 'Staff account deleted successfully.');
    }
}
