<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['module' => 'Dashboard', 'slug' => 'dashboard.view', 'name' => 'View Dashboard'],

            // Doctors
            ['module' => 'Doctors', 'slug' => 'doctors.view', 'name' => 'View Doctors'],
            ['module' => 'Doctors', 'slug' => 'doctors.create', 'name' => 'Add Doctor'],
            ['module' => 'Doctors', 'slug' => 'doctors.edit', 'name' => 'Edit Doctor'],
            ['module' => 'Doctors', 'slug' => 'doctors.delete', 'name' => 'Delete Doctor'],

            // Departments
            ['module' => 'Departments', 'slug' => 'departments.view', 'name' => 'View Departments'],
            ['module' => 'Departments', 'slug' => 'departments.manage', 'name' => 'Create / Edit / Delete'],

            // Services
            ['module' => 'Services', 'slug' => 'services.view', 'name' => 'View Services'],
            ['module' => 'Services', 'slug' => 'services.manage', 'name' => 'Create / Edit / Delete'],

            // Appointments
            ['module' => 'Appointments', 'slug' => 'appointments.view', 'name' => 'View Appointments'],
            ['module' => 'Appointments', 'slug' => 'appointments.create', 'name' => 'Add Appointment'],
            ['module' => 'Appointments', 'slug' => 'appointments.status', 'name' => 'Confirm / Cancel Status'],
            ['module' => 'Appointments', 'slug' => 'appointments.delete', 'name' => 'Delete Appointment'],

            // Patients
            ['module' => 'Patients', 'slug' => 'patients.view', 'name' => 'View Patients'],
            ['module' => 'Patients', 'slug' => 'patients.manage', 'name' => 'Add / Edit / Delete'],

            // Contacts
            ['module' => 'Contacts', 'slug' => 'contacts.view', 'name' => 'View Contacts'],
            ['module' => 'Contacts', 'slug' => 'contacts.delete', 'name' => 'Delete Contacts'],

            // Pharmacy
            ['module' => 'Pharmacy', 'slug' => 'pharmacy.bills', 'name' => 'Pharmacy Bills'],
            ['module' => 'Pharmacy', 'slug' => 'pharmacy.medicines', 'name' => 'Medicines Stock'],
            ['module' => 'Pharmacy', 'slug' => 'pharmacy.purchases', 'name' => 'Medicine Purchases'],
            ['module' => 'Pharmacy', 'slug' => 'pharmacy.export', 'name' => 'Export Reports'],

            // CMS Management
            ['module' => 'CMS Management', 'slug' => 'cms.sliders', 'name' => 'Manage Sliders'],
            ['module' => 'CMS Management', 'slug' => 'cms.about', 'name' => 'Manage About'],
            ['module' => 'CMS Management', 'slug' => 'cms.blogs', 'name' => 'Manage Blogs'],
            ['module' => 'CMS Management', 'slug' => 'cms.vision', 'name' => 'Mission & Vision'],
            ['module' => 'CMS Management', 'slug' => 'cms.testimonials', 'name' => 'Testimonials'],
            ['module' => 'CMS Management', 'slug' => 'cms.social', 'name' => 'Social Media'],

            // Settings
            ['module' => 'Settings', 'slug' => 'settings.web', 'name' => 'Web Setting'],
            ['module' => 'Settings', 'slug' => 'settings.color', 'name' => 'Color Setting'],
            ['module' => 'Settings', 'slug' => 'settings.seo', 'name' => 'SEO Setting'],
            ['module' => 'Settings', 'slug' => 'settings.notifications', 'name' => 'Notification Setting'],
            ['module' => 'Settings', 'slug' => 'settings.pharmacy', 'name' => 'Pharmacy Setting'],
            ['module' => 'Settings', 'slug' => 'settings.qr', 'name' => 'QR Code Setting'],

            // System
            ['module' => 'System', 'slug' => 'activity_logs.view', 'name' => 'View Activity Logs'],
            ['module' => 'System', 'slug' => 'staff.manage', 'name' => 'Manage Roles & Permissions'],
        ];

        foreach ($permissions as $item) {
            Permission::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'module' => $item['module'],
                ]
            );
        }
    }
}
