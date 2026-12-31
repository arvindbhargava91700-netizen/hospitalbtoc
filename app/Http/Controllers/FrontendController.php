<?php

namespace App\Http\Controllers;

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

class FrontendController extends Controller
{
    public function googleReview()
    {
        $setting = WebSetting::first();
        $target = $setting?->google_review_url ?: 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411';

        return redirect()->away($target);
    }

    public function home()
    {
        $sliders = Slider::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');
        $homeDepartments = Department::where('is_active', true)->get();
        $homeServices = Service::where('is_active', true)->get();
        $homeDoctors = Doctor::where('is_active', true)->take(6)->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->pluck('name');
        $testimonials = Testimonial::where('is_active', true)->latest()->get();
        $homeBlogs = Blog::where('is_active', true)->withCount('comments')->latest()->take(3)->get();

        return view('home', compact('sliders', 'departments', 'homeDepartments', 'homeServices', 'homeDoctors', 'doctors', 'testimonials', 'homeBlogs'));
    }

    public function about()
    {
        $doctors = Doctor::where('is_active', true)->take(4)->get();

        return view('about', compact('doctors'));
    }

    public function service()
    {
        $services = Service::where('is_active', true)->get();

        return view('service', compact('services'));
    }

    public function pharmacy(Request $request)
    {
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
    }

    public function pharmacyDetail(string $token)
    {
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
    }

    public function department()
    {
        $departments = Department::where('is_active', true)->get();

        return view('department', compact('departments'));
    }

    public function departmentSingle(?string $token = null)
    {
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
    }

    public function doctor()
    {
        $doctors = Doctor::where('is_active', true)->latest()->get();

        return view('doctor', compact('doctors'));
    }

    public function doctorSingle(?string $token = null)
    {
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
    }

    public function appointment()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->pluck('name');
        $doctors = Doctor::where('is_active', true)->orderBy('name')->pluck('name');

        return view('appointment', compact('departments', 'doctors'));
    }

    public function storeAppointment(Request $request)
    {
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
    }

    public function blog()
    {
        $blogs = Blog::where('is_active', true)->withCount('comments')->latest()->paginate(9);

        return view('blog', compact('blogs'));
    }

    public function blogDetail(string $token)
    {
        try {
            $id = Crypt::decryptString($token);
            $blog = Blog::with('comments')->withCount('comments')->findOrFail($id);
            $blog->increment('views');
        } catch (\Throwable $e) {
            abort(404);
        }

        return view('blog-detail', compact('blog', 'token'));
    }

    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Contact::create($data);

        return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent.');
    }

    public function terms()
    {
        return view('support-page', [
            'title' => 'Terms & Conditions',
            'subtitle' => 'Max Cure Hospital',
            'sections' => [
                ['heading' => 'Acceptance of Terms', 'body' => 'By accessing and using the Max Cure Hospital website and services, you agree to comply with these terms and conditions.'],
                ['heading' => 'Appointments & Consultations', 'body' => 'Online appointment requests are subject to doctor availability and confirmation from our hospital desk at 9305196507.'],
                ['heading' => 'Medical Disclaimer', 'body' => 'Information on this website is for general awareness and does not replace in-person medical diagnosis or emergency care.'],
            ],
        ]);
    }

    public function privacy()
    {
        return view('support-page', [
            'title' => 'Privacy Policy',
            'subtitle' => 'Your Privacy Matters',
            'sections' => [
                ['heading' => 'Information We Collect', 'body' => 'We collect basic contact details such as your name, phone number, and appointment preferences solely to coordinate patient care.'],
                ['heading' => 'Data Protection', 'body' => 'Patient records and personal information are kept strictly confidential in accordance with healthcare privacy standards.'],
                ['heading' => 'Contact Us', 'body' => 'For any privacy-related queries, please reach out to support@maxcurehospital.com or call 9305196507.'],
            ],
        ]);
    }

    public function companySupport()
    {
        return view('support-page', [
            'title' => 'Company Support',
            'subtitle' => '24/7 Patient Assistance',
            'sections' => [
                ['heading' => 'Patient Helpdesk', 'body' => 'Our support desk is available Monday to Friday from 08:30 to 18:00, with 24/7 emergency assistance available on 9305196507.'],
                ['heading' => 'Location', 'body' => 'Visit us at HIG 7 Ravidaspuram Gujaini, Kanpur, UP 208022 for in-person assistance and enquiries.'],
            ],
        ]);
    }

    public function faq()
    {
        return view('support-page', [
            'title' => 'Frequently Asked Questions',
            'subtitle' => 'FAQuestions',
            'sections' => [
                ['heading' => 'How do I book an appointment?', 'body' => 'You can book an appointment online through our Appointment page or by calling our helpline at 9305196507.'],
                ['heading' => 'Is emergency care available 24/7?', 'body' => 'Yes, Max Cure Hospital provides 24/7 emergency and ambulance services.'],
                ['heading' => 'What departments are available?', 'body' => 'We offer General Medicine, General Surgery, Anaesthesiology, Obstetrics & Gynaecology, Paediatrics, Orthopaedics, Neurosurgery, X-Ray, Laboratory Services, and an in-house Pharmacy.'],
            ],
        ]);
    }

    public function companyLicence()
    {
        return view('support-page', [
            'title' => 'Company Licence & Accreditation',
            'subtitle' => 'NABH Certified',
            'sections' => [
                ['heading' => 'NABH Accreditation', 'body' => 'Max Cure Hospital is certified by the National Accreditation Board for Hospitals & Healthcare Providers (Entry Level - SHCO), Certificate No. PESHCO-2026-12760.'],
                ['heading' => 'Validity', 'body' => 'Accreditation valid from October 06, 2026 through October 05, 2028, covering Clinical, Diagnostic, Laboratory, Pharmacy, and Ambulance services.'],
            ],
        ]);
    }
}
