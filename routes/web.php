<?php

use App\Http\Controllers\Backoffice\ActivityLogController as BackofficeActivityLogController;
use App\Http\Controllers\Backoffice\AppointmentController as BackofficeAppointmentController;
use App\Http\Controllers\Backoffice\AuthController as BackofficeAuthController;
use App\Http\Controllers\Backoffice\BlogController as BackofficeBlogController;
use App\Http\Controllers\Backoffice\ContactController as BackofficeContactController;
use App\Http\Controllers\Backoffice\DepartmentController as BackofficeDepartmentController;
use App\Http\Controllers\Backoffice\DoctorController as BackofficeDoctorController;
use App\Http\Controllers\Backoffice\MedicineController as BackofficeMedicineController;
use App\Http\Controllers\Backoffice\MedicinePurchaseController as BackofficeMedicinePurchaseController;
use App\Http\Controllers\Backoffice\PatientController as BackofficePatientController;
use App\Http\Controllers\Backoffice\PharmacyBillController as BackofficePharmacyBillController;
use App\Http\Controllers\Backoffice\PharmacyExportController as BackofficePharmacyExportController;
use App\Http\Controllers\Backoffice\PharmacySettingController as BackofficePharmacySettingController;
use App\Http\Controllers\Backoffice\ServiceController as BackofficeServiceController;
use App\Http\Controllers\Backoffice\SliderController as BackofficeSliderController;
use App\Http\Controllers\Backoffice\StaffPermissionController as BackofficeStaffPermissionController;
use App\Http\Controllers\Backoffice\TestimonialController as BackofficeTestimonialController;
use App\Http\Controllers\Backoffice\WebSettingController as BackofficeWebSettingController;
use App\Http\Controllers\BlogCommentController;
use App\Http\Controllers\DoctorPortal\AuthController as DoctorPortalAuthController;
use App\Http\Controllers\FrontendAuthController;
use App\Models\Appointment;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebSetting;
use App\Services\AppointmentNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;

Route::get('/google-review', function () {
    $setting = WebSetting::first();
    $target = $setting?->google_review_url ?: 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411';

    return redirect()->away($target);
})->name('google.review');

Route::get('/', function () {
    $sliders = Slider::where('is_active', true)->get();
    $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');
    $homeDepartments = Department::where('is_active', true)->get();
    $homeServices = Service::where('is_active', true)->get();
    $homeDoctors = Doctor::where('is_active', true)->take(6)->get();
    $doctors = Doctor::where('is_active', true)->orderBy('name')->pluck('name');
    $testimonials = Testimonial::where('is_active', true)->latest()->get();
    $homeBlogs = Blog::where('is_active', true)->withCount('comments')->latest()->take(3)->get();

    return view('home', compact('sliders', 'departments', 'homeDepartments', 'homeServices', 'homeDoctors', 'doctors', 'testimonials', 'homeBlogs'));
})->name('home');
Route::get('/about', function () {
    $doctors = Doctor::where('is_active', true)->take(4)->get();

    return view('about', compact('doctors'));
})->name('about');
Route::get('/service', function () {
    $services = Service::where('is_active', true)->get();

    return view('service', compact('services'));
})->name('service');
Route::get('/pharmacy', function (Request $request) {
    $search = trim((string) $request->query('search', ''));
    $categoryId = $request->query('category');

    $medicines = Medicine::with(['category', 'latestPurchaseItem'])
        ->where('available_qty', '>', 0)
        ->when($categoryId, fn ($q) => $q->where('medicine_category_id', $categoryId))
        ->when($search !== '', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%")
                    ->orWhere('group', 'like', "%{$search}%");
            });
        })
        ->orderBy('name')
        ->paginate(12)
        ->withQueryString();

    $categories = MedicineCategory::whereHas('medicines', fn ($q) => $q->where('available_qty', '>', 0))
        ->orderBy('name')
        ->get();

    return view('pharmacy', compact('medicines', 'categories', 'search', 'categoryId'));
})->name('pharmacy');
Route::get('/pharmacy/{token}', function (string $token) {
    try {
        $id = Crypt::decryptString($token);
        $medicine = Medicine::with(['category', 'latestPurchaseItem'])->findOrFail($id);
    } catch (\Throwable $e) {
        abort(404);
    }

    $relatedMedicines = Medicine::with(['category', 'latestPurchaseItem'])
        ->where('available_qty', '>', 0)
        ->where('id', '!=', $medicine->id)
        ->when($medicine->medicine_category_id, fn ($q) => $q->where('medicine_category_id', $medicine->medicine_category_id))
        ->latest()
        ->take(4)
        ->get();

    return view('pharmacy-detail', compact('medicine', 'relatedMedicines', 'token'));
})->name('pharmacy.detail');
Route::get('/department', function () {
    $departments = Department::where('is_active', true)->get();

    return view('department', compact('departments'));
})->name('department');
Route::get('/department-single/{token?}', function (?string $token = null) {
    $department = null;
    if ($token) {
        try {
            $id = Crypt::decryptString($token);
            $department = Department::find($id);
        } catch (\Throwable $e) {
            abort(404);
        }
    } else {
        $department = Department::where('is_active', true)->first();
    }

    return view('department-single', compact('department'));
})->name('department.single');
Route::get('/doctor', function () {
    $doctors = Doctor::where('is_active', true)->latest()->get();

    return view('doctor', compact('doctors'));
})->name('doctor');
Route::get('/doctor-single/{token?}', function (?string $token = null) {
    $doctor = null;
    if ($token) {
        try {
            $id = Crypt::decryptString($token);
            $doctor = Doctor::find($id);
        } catch (\Throwable $e) {
            abort(404);
        }
    } else {
        $doctor = Doctor::where('is_active', true)->first();
    }

    return view('doctor-single', compact('doctor'));
})->name('doctor.single');
Route::get('/appointment', function () {
    $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');
    $doctors = Doctor::where('is_active', true)->orderBy('name')->pluck('name');

    return view('appointment', compact('departments', 'doctors'));
})->name('appointment');

Route::post('/appointment', function (Request $request) {
    $data = $request->validate([
        'department' => ['required', 'string', 'max:255'],
        'doctor_name' => ['nullable', 'string', 'max:255'],
        'appointment_date' => ['required', 'string', 'max:50'],
        'time' => ['nullable', 'string', 'max:50'],
        'phone' => ['required', 'string', 'max:50'],
        'email' => ['nullable', 'email', 'max:255'],
        'patient_name' => ['required', 'string', 'max:255'],
        'message' => ['nullable', 'string'],
    ]);

    $data['status'] = 'Pending';
    $appointment = Appointment::create($data);

    User::syncPatientFromAppointment($appointment);
    AppointmentNotifier::sendBookingConfirmation($appointment);

    return redirect()->route('confirmation');
})->name('appointment.store');
Route::view('/blog-sidebar', 'blog-sidebar')->name('blog.sidebar');
Route::view('/blog-single', 'blog-single')->name('blog.single');
Route::get('/blog', function () {
    $blogs = Blog::where('is_active', true)->withCount('comments')->latest()->paginate(9);

    return view('blog', compact('blogs'));
})->name('blog');

Route::get('/blog/{token}', function (string $token) {
    try {
        $id = Crypt::decryptString($token);
        $blog = Blog::with('comments')->withCount('comments')->findOrFail($id);
        $blog->increment('views');
    } catch (\Throwable $e) {
        abort(404);
    }

    return view('blog-detail', compact('blog', 'token'));
})->name('blog.detail');

Route::post('/blog/{token}/comments', [BlogCommentController::class, 'store'])
    ->middleware('auth')
    ->name('blog.comments.store');

Route::get('/login', [FrontendAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [FrontendAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [FrontendAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [FrontendAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [FrontendAuthController::class, 'logout'])->name('logout');

Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'subject' => ['nullable', 'string', 'max:255'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    Contact::create($data);

    return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent.');
})->name('contact.store');
Route::view('/confirmation', 'confirmation')->name('confirmation');
Route::view('/documentation', 'documentation')->name('documentation');

Route::get('/terms-and-conditions', fn () => view('support-page', [
    'title' => 'Terms & Conditions',
    'subtitle' => 'Max Cure Hospital',
    'sections' => [
        ['heading' => 'Acceptance of Terms', 'body' => 'By accessing and using the Max Cure Hospital website and services, you agree to comply with these terms and conditions.'],
        ['heading' => 'Appointments & Consultations', 'body' => 'Online appointment requests are subject to doctor availability and confirmation from our hospital desk at 9305196507.'],
        ['heading' => 'Medical Disclaimer', 'body' => 'Information on this website is for general awareness and does not replace in-person medical diagnosis or emergency care.'],
    ],
]))->name('terms');

Route::get('/privacy-policy', fn () => view('support-page', [
    'title' => 'Privacy Policy',
    'subtitle' => 'Your Privacy Matters',
    'sections' => [
        ['heading' => 'Information We Collect', 'body' => 'We collect basic contact details such as your name, phone number, and appointment preferences solely to coordinate patient care.'],
        ['heading' => 'Data Protection', 'body' => 'Patient records and personal information are kept strictly confidential in accordance with healthcare privacy standards.'],
        ['heading' => 'Contact Us', 'body' => 'For any privacy-related queries, please reach out to support@maxcurehospital.com or call 9305196507.'],
    ],
]))->name('privacy');

Route::get('/company-support', fn () => view('support-page', [
    'title' => 'Company Support',
    'subtitle' => '24/7 Patient Assistance',
    'sections' => [
        ['heading' => 'Patient Helpdesk', 'body' => 'Our support desk is available Monday to Friday from 08:30 to 18:00, with 24/7 emergency assistance available on 9305196507.'],
        ['heading' => 'Location', 'body' => 'Visit us at HIG 7 Ravidaspuram Gujaini, Kanpur, UP 208022 for in-person assistance and enquiries.'],
    ],
]))->name('company.support');

Route::get('/faq', fn () => view('support-page', [
    'title' => 'Frequently Asked Questions',
    'subtitle' => 'FAQuestions',
    'sections' => [
        ['heading' => 'How do I book an appointment?', 'body' => 'You can book an appointment online through our Appointment page or by calling our helpline at 9305196507.'],
        ['heading' => 'Is emergency care available 24/7?', 'body' => 'Yes, Max Cure Hospital provides 24/7 emergency and ambulance services.'],
        ['heading' => 'What departments are available?', 'body' => 'We offer General Medicine, General Surgery, Anaesthesiology, Obstetrics & Gynaecology, Paediatrics, Orthopaedics, Neurosurgery, X-Ray, Laboratory Services, and an in-house Pharmacy.'],
    ],
]))->name('faq');

Route::get('/company-licence', fn () => view('support-page', [
    'title' => 'Company Licence & Accreditation',
    'subtitle' => 'NABH Certified',
    'sections' => [
        ['heading' => 'NABH Accreditation', 'body' => 'Max Cure Hospital is certified by the National Accreditation Board for Hospitals & Healthcare Providers (Entry Level - SHCO), Certificate No. PESHCO-2026-12760.'],
        ['heading' => 'Validity', 'body' => 'Accreditation valid from October 06, 2026 through October 05, 2028, covering Clinical, Diagnostic, Laboratory, Pharmacy, and Ambulance services.'],
    ],
]))->name('company.licence');

Route::prefix('backoffice')->name('backoffice.')->group(function () {
    Route::get('/login', [BackofficeAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [BackofficeAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {
        // Always accessible for any logged-in staff
        Route::get('/profile', [BackofficeAuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [BackofficeAuthController::class, 'updateProfile'])->name('profile.update');
        Route::post('/logout', [BackofficeAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [BackofficeAuthController::class, 'dashboard'])
            ->middleware('admin.permission:dashboard.view')
            ->name('dashboard');

        // Doctors
        Route::middleware('admin.permission:doctors.view|doctors.create|doctors.edit|doctors.delete')->group(function () {
            Route::resource('doctors', BackofficeDoctorController::class);
        });

        // Departments
        Route::middleware('admin.permission:departments.view|departments.manage')->group(function () {
            Route::resource('departments', BackofficeDepartmentController::class);
        });

        // Services
        Route::middleware('admin.permission:services.view|services.manage')->group(function () {
            Route::resource('services', BackofficeServiceController::class);
        });

        // Appointments
        Route::middleware('admin.permission:appointments.view|appointments.create|appointments.status|appointments.delete')->group(function () {
            Route::get('/appointments', [BackofficeAppointmentController::class, 'index'])->name('appointments.index');
            Route::get('/appointments/create', [BackofficeAppointmentController::class, 'create'])->name('appointments.create')->middleware('admin.permission:appointments.create');
            Route::post('/appointments', [BackofficeAppointmentController::class, 'store'])->name('appointments.store')->middleware('admin.permission:appointments.create');
            Route::patch('/appointments/{appointment}/status', [BackofficeAppointmentController::class, 'updateStatus'])->name('appointments.status')->middleware('admin.permission:appointments.status');
            Route::delete('/appointments/{appointment}', [BackofficeAppointmentController::class, 'destroy'])->name('appointments.destroy')->middleware('admin.permission:appointments.delete');
        });

        // Patients
        Route::middleware('admin.permission:patients.view|patients.manage')->group(function () {
            Route::get('/patients', [BackofficePatientController::class, 'index'])->name('patients.index');
            Route::post('/patients', [BackofficePatientController::class, 'store'])->name('patients.store')->middleware('admin.permission:patients.manage');
            Route::put('/patients/{patient}', [BackofficePatientController::class, 'update'])->name('patients.update')->middleware('admin.permission:patients.manage');
            Route::delete('/patients/{patient}', [BackofficePatientController::class, 'destroy'])->name('patients.destroy')->middleware('admin.permission:patients.manage');
        });

        // Contacts
        Route::middleware('admin.permission:contacts.view|contacts.delete')->group(function () {
            Route::get('/contacts', [BackofficeContactController::class, 'index'])->name('contacts.index');
            Route::delete('/contacts/{contact}', [BackofficeContactController::class, 'destroy'])->name('contacts.destroy')->middleware('admin.permission:contacts.delete');
        });

        // Pharmacy Bills
        Route::middleware('admin.permission:pharmacy.bills')->group(function () {
            Route::get('/pharmacy', [BackofficePharmacyBillController::class, 'index'])->name('pharmacy.index');
            Route::get('/pharmacy/bills/create', [BackofficePharmacyBillController::class, 'create'])->name('pharmacy.bills.create');
            Route::post('/pharmacy/bills', [BackofficePharmacyBillController::class, 'store'])->name('pharmacy.bills.store');
            Route::post('/pharmacy/bills/{bill}/pay-due', [BackofficePharmacyBillController::class, 'payDue'])->name('pharmacy.bills.pay-due');
            Route::get('/pharmacy/bills/{bill}/receipt', [BackofficePharmacyBillController::class, 'receipt'])->name('pharmacy.bills.receipt');
            Route::delete('/pharmacy/bills/{bill}', [BackofficePharmacyBillController::class, 'destroy'])->name('pharmacy.bills.destroy');
            Route::post('/pharmacy/patients', [BackofficePharmacyBillController::class, 'storePatient'])->name('pharmacy.patients.store');
            Route::get('/pharmacy/prescriptions/lookup', [BackofficePharmacyBillController::class, 'lookupPrescription'])->name('pharmacy.prescriptions.lookup');
        });

        // Medicines Stock
        Route::middleware('admin.permission:pharmacy.medicines')->group(function () {
            Route::get('/pharmacy/medicines', [BackofficeMedicineController::class, 'index'])->name('pharmacy.medicines');
            Route::post('/pharmacy/medicines', [BackofficeMedicineController::class, 'store'])->name('pharmacy.medicines.store');
            Route::put('/pharmacy/medicines/{medicine}', [BackofficeMedicineController::class, 'update'])->name('pharmacy.medicines.update');
            Route::delete('/pharmacy/medicines/{medicine}', [BackofficeMedicineController::class, 'destroy'])->name('pharmacy.medicines.destroy');
            Route::delete('/pharmacy/medicines-bulk-delete', [BackofficeMedicineController::class, 'bulkDestroy'])->name('pharmacy.medicines.bulk-destroy');
        });

        // Medicine Purchases
        Route::middleware('admin.permission:pharmacy.purchases')->group(function () {
            Route::get('/pharmacy/purchases', [BackofficeMedicinePurchaseController::class, 'index'])->name('pharmacy.purchases');
            Route::get('/pharmacy/purchases/create', [BackofficeMedicinePurchaseController::class, 'create'])->name('pharmacy.purchases.create');
            Route::post('/pharmacy/purchases', [BackofficeMedicinePurchaseController::class, 'store'])->name('pharmacy.purchases.store');
            Route::delete('/pharmacy/purchases/{purchase}', [BackofficeMedicinePurchaseController::class, 'destroy'])->name('pharmacy.purchases.destroy');
        });

        // Pharmacy Export
        Route::get('/pharmacy/export/{type}/{format}', [BackofficePharmacyExportController::class, 'export'])
            ->middleware('admin.permission:pharmacy.export|pharmacy.bills|pharmacy.medicines|pharmacy.purchases')
            ->name('pharmacy.export');

        // Settings
        Route::middleware('admin.permission:settings.web')->group(function () {
            Route::get('/settings/web', [BackofficeWebSettingController::class, 'edit'])->name('settings.web');
            Route::put('/settings/web', [BackofficeWebSettingController::class, 'update'])->name('settings.web.update');
        });
        Route::middleware('admin.permission:settings.color')->group(function () {
            Route::get('/settings/color', [BackofficeWebSettingController::class, 'colorEdit'])->name('settings.color');
            Route::put('/settings/color', [BackofficeWebSettingController::class, 'colorUpdate'])->name('settings.color.update');
        });
        Route::middleware('admin.permission:settings.seo')->group(function () {
            Route::get('/settings/seo', [BackofficeWebSettingController::class, 'seoEdit'])->name('settings.seo');
            Route::put('/settings/seo', [BackofficeWebSettingController::class, 'seoUpdate'])->name('settings.seo.update');
        });
        Route::middleware('admin.permission:settings.notifications')->group(function () {
            Route::get('/settings/email', [BackofficeWebSettingController::class, 'emailEdit'])->name('settings.email');
            Route::put('/settings/email', [BackofficeWebSettingController::class, 'emailUpdate'])->name('settings.email.update');
            Route::post('/settings/email/test', [BackofficeWebSettingController::class, 'sendTestEmail'])->name('settings.email.test');
            Route::put('/settings/whatsapp', [BackofficeWebSettingController::class, 'whatsappUpdate'])->name('settings.whatsapp.update');
            Route::post('/settings/whatsapp/test', [BackofficeWebSettingController::class, 'sendTestWhatsapp'])->name('settings.whatsapp.test');
        });
        Route::middleware('admin.permission:settings.pharmacy')->group(function () {
            Route::get('/settings/pharmacy', [BackofficePharmacySettingController::class, 'index'])->name('settings.pharmacy');
            Route::prefix('settings/pharmacy')->name('settings.pharmacy.')->group(function () {
                Route::post('/categories', [BackofficePharmacySettingController::class, 'storeCategory'])->name('categories.store');
                Route::put('/categories/{category}', [BackofficePharmacySettingController::class, 'updateCategory'])->name('categories.update');
                Route::delete('/categories/{category}', [BackofficePharmacySettingController::class, 'destroyCategory'])->name('categories.destroy');

                Route::post('/suppliers', [BackofficePharmacySettingController::class, 'storeSupplier'])->name('suppliers.store');
                Route::put('/suppliers/{supplier}', [BackofficePharmacySettingController::class, 'updateSupplier'])->name('suppliers.update');
                Route::delete('/suppliers/{supplier}', [BackofficePharmacySettingController::class, 'destroySupplier'])->name('suppliers.destroy');

                Route::post('/dosages', [BackofficePharmacySettingController::class, 'storeDosage'])->name('dosages.store');
                Route::put('/dosages/{dosage}', [BackofficePharmacySettingController::class, 'updateDosage'])->name('dosages.update');
                Route::delete('/dosages/{dosage}', [BackofficePharmacySettingController::class, 'destroyDosage'])->name('dosages.destroy');

                Route::post('/intervals', [BackofficePharmacySettingController::class, 'storeInterval'])->name('intervals.store');
                Route::put('/intervals/{interval}', [BackofficePharmacySettingController::class, 'updateInterval'])->name('intervals.update');
                Route::delete('/intervals/{interval}', [BackofficePharmacySettingController::class, 'destroyInterval'])->name('intervals.destroy');

                Route::post('/durations', [BackofficePharmacySettingController::class, 'storeDuration'])->name('durations.store');
                Route::put('/durations/{duration}', [BackofficePharmacySettingController::class, 'updateDuration'])->name('durations.update');
                Route::delete('/durations/{duration}', [BackofficePharmacySettingController::class, 'destroyDuration'])->name('durations.destroy');
            });
        });

        Route::middleware('admin.permission:settings.qr')->group(function () {
            Route::get('/settings/qr-codes', [BackofficeWebSettingController::class, 'qrEdit'])->name('settings.qr');
            Route::put('/settings/qr-codes', [BackofficeWebSettingController::class, 'qrUpdate'])->name('settings.qr.update');
            Route::get('/settings/qr-codes/print/{type}', [BackofficeWebSettingController::class, 'qrPrint'])->name('settings.qr.print');
        });

        // Activity Logs
        Route::middleware('admin.permission:activity_logs.view')->group(function () {
            Route::get('/activity-logs', [BackofficeActivityLogController::class, 'index'])->name('activity_logs.index');
            Route::delete('/activity-logs/clear-all', [BackofficeActivityLogController::class, 'clearAll'])->name('activity_logs.clear');
            Route::delete('/activity-logs/{activityLog}', [BackofficeActivityLogController::class, 'destroy'])->name('activity_logs.destroy');
        });

        // Role & Permission Management
        Route::middleware('admin.permission:staff.manage')->group(function () {
            Route::get('/staff-permissions', [BackofficeStaffPermissionController::class, 'index'])->name('staff.index');
            Route::get('/staff-permissions/create', [BackofficeStaffPermissionController::class, 'create'])->name('staff.create');
            Route::post('/staff-permissions', [BackofficeStaffPermissionController::class, 'store'])->name('staff.store');
            Route::get('/staff-permissions/{staff}/edit', [BackofficeStaffPermissionController::class, 'edit'])->name('staff.edit');
            Route::put('/staff-permissions/{staff}', [BackofficeStaffPermissionController::class, 'update'])->name('staff.update');
            Route::delete('/staff-permissions/{staff}', [BackofficeStaffPermissionController::class, 'destroy'])->name('staff.destroy');
        });

        // CMS Management
        Route::prefix('cms')->name('cms.')->group(function () {
            Route::middleware('admin.permission:cms.sliders')->group(function () {
                Route::resource('sliders', BackofficeSliderController::class)->except(['show']);
            });
            Route::middleware('admin.permission:cms.blogs')->group(function () {
                Route::resource('blogs', BackofficeBlogController::class)->except(['show']);
            });
            Route::middleware('admin.permission:cms.testimonials')->group(function () {
                Route::resource('testimonials', BackofficeTestimonialController::class)->except(['show']);
            });
            Route::middleware('admin.permission:cms.about')->group(function () {
                Route::get('/about', [BackofficeWebSettingController::class, 'aboutEdit'])->name('about');
                Route::put('/about', [BackofficeWebSettingController::class, 'aboutUpdate'])->name('about.update');
            });
            Route::middleware('admin.permission:cms.vision')->group(function () {
                Route::get('/vision-scope', [BackofficeWebSettingController::class, 'visionScopeEdit'])->name('vision_scope');
                Route::put('/vision-scope', [BackofficeWebSettingController::class, 'visionScopeUpdate'])->name('vision_scope.update');
            });
            Route::middleware('admin.permission:cms.social')->group(function () {
                Route::get('/social-media', [BackofficeWebSettingController::class, 'socialMediaEdit'])->name('social_media');
                Route::put('/social-media', [BackofficeWebSettingController::class, 'socialMediaUpdate'])->name('social_media.update');
            });
        });
    });
});

Route::prefix('doctor-portal')->name('doctor_portal.')->group(function () {
    Route::get('/login', [DoctorPortalAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [DoctorPortalAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:doctor')->group(function () {
        Route::get('/dashboard', [DoctorPortalAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [DoctorPortalAuthController::class, 'appointments'])->name('appointments');
        Route::get('/appointments/{appointment}', [DoctorPortalAuthController::class, 'showAppointment'])->name('appointments.show');
        Route::post('/appointments/{appointment}/visit-done', [DoctorPortalAuthController::class, 'markVisitDone'])->name('appointments.visit_done');
        Route::post('/appointments/{appointment}/prescription', [DoctorPortalAuthController::class, 'savePrescription'])->name('appointments.prescription');
        Route::get('/appointments/{appointment}/prescription/print', [DoctorPortalAuthController::class, 'printPrescription'])->name('appointments.prescription.print');
        Route::get('/appointments/{appointment}/prescription/download', [DoctorPortalAuthController::class, 'downloadPrescription'])->name('appointments.prescription.download');
        Route::get('/profile', [DoctorPortalAuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [DoctorPortalAuthController::class, 'updateProfile'])->name('profile.update');
        Route::post('/logout', [DoctorPortalAuthController::class, 'logout'])->name('logout');
    });
});
