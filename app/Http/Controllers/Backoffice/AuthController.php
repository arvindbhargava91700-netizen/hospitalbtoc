<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\MedicinePurchase;
use App\Models\PharmacyBill;
use App\Models\Service;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('backoffice.dashboard');
        }

        return view('backoffice.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $admin = Auth::guard('admin')->user();
            ActivityLogger::log('login', 'Auth', $admin->id, "Admin {$admin->name} logged in", null, null, 'admin', $admin->id, $admin->name, $admin->email);

            $redirectMap = [
                'dashboard.view' => 'backoffice.dashboard',
                'doctors.view' => 'backoffice.doctors.index',
                'departments.view' => 'backoffice.departments.index',
                'services.view' => 'backoffice.services.index',
                'appointments.view' => 'backoffice.appointments.index',
                'patients.view' => 'backoffice.patients.index',
                'contacts.view' => 'backoffice.contacts.index',
                'pharmacy.bills' => 'backoffice.pharmacy.index',
                'pharmacy.medicines' => 'backoffice.pharmacy.medicines',
                'pharmacy.purchases' => 'backoffice.pharmacy.purchases',
                'cms.sliders' => 'backoffice.cms.sliders.index',
                'cms.blogs' => 'backoffice.cms.blogs.index',
                'cms.about' => 'backoffice.cms.about',
                'cms.vision' => 'backoffice.cms.vision_scope',
                'cms.testimonials' => 'backoffice.cms.testimonials.index',
                'cms.social' => 'backoffice.cms.social_media',
                'settings.web' => 'backoffice.settings.web',
                'settings.color' => 'backoffice.settings.color',
                'settings.seo' => 'backoffice.settings.seo',
                'settings.notifications' => 'backoffice.settings.email',
                'settings.pharmacy' => 'backoffice.settings.pharmacy',
                'settings.qr' => 'backoffice.settings.qr',
                'activity_logs.view' => 'backoffice.activity_logs.index',
                'staff.manage' => 'backoffice.staff.index',
            ];

            foreach ($redirectMap as $slug => $routeName) {
                if ($admin->hasPermission($slug)) {
                    return redirect()->route($routeName);
                }
            }

            return redirect()->route('backoffice.profile');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();

        $canDoctors = $admin->hasAnyPermission(['doctors.view', 'doctors.create', 'doctors.edit', 'doctors.delete']);
        $canDepartments = $admin->hasAnyPermission(['departments.view', 'departments.manage']);
        $canServices = $admin->hasAnyPermission(['services.view', 'services.manage']);
        $canAppointments = $admin->hasAnyPermission(['appointments.view', 'appointments.create', 'appointments.status', 'appointments.delete']);
        $canPatients = $admin->hasAnyPermission(['patients.view', 'patients.manage']);
        $canContacts = $admin->hasAnyPermission(['contacts.view', 'contacts.delete']);
        $canPharmacyMedicines = $admin->hasPermission('pharmacy.medicines');
        $canPharmacyBills = $admin->hasPermission('pharmacy.bills');
        $canPharmacyPurchases = $admin->hasPermission('pharmacy.purchases');

        $totalDoctors = $canDoctors ? Doctor::count() : 0;
        $activeDoctors = $canDoctors ? Doctor::where('is_active', true)->count() : 0;

        $totalDepartments = $canDepartments ? Department::count() : 0;
        $activeDepartments = $canDepartments ? Department::where('is_active', true)->count() : 0;

        $totalServices = $canServices ? Service::count() : 0;
        $activeServices = $canServices ? Service::where('is_active', true)->count() : 0;

        $totalAppointments = $canAppointments ? Appointment::count() : 0;
        $pendingAppointments = $canAppointments ? Appointment::where('status', 'Pending')->count() : 0;

        $totalPatients = $canPatients ? User::where('role', 'patient')->count() : 0;
        $totalContacts = $canContacts ? Contact::count() : 0;

        $totalMedicines = $canPharmacyMedicines ? Medicine::count() : 0;
        $totalStockQty = $canPharmacyMedicines ? (int) Medicine::sum('available_qty') : 0;
        $lowStockCount = $canPharmacyMedicines ? Medicine::where('available_qty', '<=', 10)->count() : 0;

        $totalPharmacyBills = $canPharmacyBills ? PharmacyBill::count() : 0;
        $totalEarnings = $canPharmacyBills ? (float) PharmacyBill::sum('paid_amount') : 0.0;
        $totalDueAmount = $canPharmacyBills ? (float) PharmacyBill::sum('balance_amount') : 0.0;
        $totalPurchases = $canPharmacyPurchases ? (float) MedicinePurchase::sum('net_amount') : 0.0;

        $recentAppointments = $canAppointments ? Appointment::latest()->take(7)->get() : collect();

        $year = now()->year;
        $monthlyCounts = array_fill(1, 12, 0);
        if ($canAppointments) {
            Appointment::whereYear('created_at', $year)
                ->get(['created_at'])
                ->each(function ($row) use (&$monthlyCounts) {
                    $monthlyCounts[(int) $row->created_at->format('n')]++;
                });
        }

        $monthlyDoctors = array_fill(1, 12, 0);
        if ($canDoctors) {
            Doctor::whereYear('created_at', $year)
                ->get(['created_at'])
                ->each(function ($row) use (&$monthlyDoctors) {
                    $monthlyDoctors[(int) $row->created_at->format('n')]++;
                });
        }

        $monthlyPatients = array_fill(1, 12, 0);
        if ($canPatients) {
            User::where('role', 'patient')
                ->whereYear('created_at', $year)
                ->get(['created_at'])
                ->each(function ($row) use (&$monthlyPatients) {
                    $monthlyPatients[(int) $row->created_at->format('n')]++;
                });
        }

        $monthlyContacts = array_fill(1, 12, 0);
        if ($canContacts) {
            Contact::whereYear('created_at', $year)
                ->get(['created_at'])
                ->each(function ($row) use (&$monthlyContacts) {
                    $monthlyContacts[(int) $row->created_at->format('n')]++;
                });
        }

        return view('backoffice.dashboard', [
            'admin' => $admin,
            'canDoctors' => $canDoctors,
            'canDepartments' => $canDepartments,
            'canServices' => $canServices,
            'canAppointments' => $canAppointments,
            'canPatients' => $canPatients,
            'canContacts' => $canContacts,
            'canPharmacyMedicines' => $canPharmacyMedicines,
            'canPharmacyBills' => $canPharmacyBills,
            'canPharmacyPurchases' => $canPharmacyPurchases,
            'totalDoctors' => $totalDoctors,
            'activeDoctors' => $activeDoctors,
            'totalDepartments' => $totalDepartments,
            'activeDepartments' => $activeDepartments,
            'totalServices' => $totalServices,
            'activeServices' => $activeServices,
            'totalAppointments' => $totalAppointments,
            'pendingAppointments' => $pendingAppointments,
            'totalPatients' => $totalPatients,
            'totalContacts' => $totalContacts,
            'totalMedicines' => $totalMedicines,
            'totalStockQty' => $totalStockQty,
            'lowStockCount' => $lowStockCount,
            'totalPharmacyBills' => $totalPharmacyBills,
            'totalEarnings' => $totalEarnings,
            'totalDueAmount' => $totalDueAmount,
            'totalPurchases' => $totalPurchases,
            'recentAppointments' => $recentAppointments,
            'monthlyData' => array_values($monthlyCounts),
            'monthlyDoctors' => array_values($monthlyDoctors),
            'monthlyPatients' => array_values($monthlyPatients),
            'monthlyContacts' => array_values($monthlyContacts),
        ]);
    }

    public function profile()
    {
        return view('backoffice.profile', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($admin->id)],
            'photo' => ['nullable', 'image', 'max:2048'],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (! empty($data['password'])) {
            if (! Hash::check($data['current_password'], $admin->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
            }
            $admin->password = $data['password'];
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'admin_' . $admin->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/admins'), $filename);
            $admin->photo = 'uploads/admins/' . $filename;
        }

        $admin->name = $data['name'];
        $admin->email = $data['email'];
        $admin->save();

        return redirect()->route('backoffice.profile')->with('success', 'Profile updated successfully.');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('backoffice.login');
    }
}
