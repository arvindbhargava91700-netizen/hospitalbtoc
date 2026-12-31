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
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/google-review', [FrontendController::class, 'googleReview'])->name('google.review');

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/service', [FrontendController::class, 'service'])->name('service');
Route::get('/pharmacy', [FrontendController::class, 'pharmacy'])->name('pharmacy');
Route::get('/pharmacy/{token}', [FrontendController::class, 'pharmacyDetail'])->name('pharmacy.detail');
Route::get('/department', [FrontendController::class, 'department'])->name('department');
Route::get('/department-single/{token?}', [FrontendController::class, 'departmentSingle'])->name('department.single');
Route::get('/doctor', [FrontendController::class, 'doctor'])->name('doctor');
Route::get('/doctor-single/{token?}', [FrontendController::class, 'doctorSingle'])->name('doctor.single');
Route::get('/appointment', [FrontendController::class, 'appointment'])->name('appointment');
Route::post('/appointment', [FrontendController::class, 'storeAppointment'])->name('appointment.store');
Route::view('/blog-sidebar', 'blog-sidebar')->name('blog.sidebar');
Route::view('/blog-single', 'blog-single')->name('blog.single');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog');
Route::get('/blog/{token}', [FrontendController::class, 'blogDetail'])->name('blog.detail');

Route::post('/blog/{token}/comments', [BlogCommentController::class, 'store'])
    ->middleware('auth')
    ->name('blog.comments.store');

Route::get('/login', [FrontendAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [FrontendAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [FrontendAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [FrontendAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [FrontendAuthController::class, 'logout'])->name('logout');

Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [FrontendController::class, 'storeContact'])->name('contact.store');
Route::view('/confirmation', 'confirmation')->name('confirmation');
Route::view('/documentation', 'documentation')->name('documentation');

Route::get('/terms-and-conditions', [FrontendController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [FrontendController::class, 'privacy'])->name('privacy');
Route::get('/company-support', [FrontendController::class, 'companySupport'])->name('company.support');
Route::get('/faq', [FrontendController::class, 'faq'])->name('faq');
Route::get('/company-licence', [FrontendController::class, 'companyLicence'])->name('company.licence');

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
