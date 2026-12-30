<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['title' => '24 × 7 Emergency', 'category' => 'Emergency Care', 'image' => 'images/service/service-1.jpg', 'description' => 'Round-the-clock 24 × 7 emergency and trauma care with dedicated medical officers.'],
            ['title' => '50 Bedded Hospital', 'category' => 'Inpatient Facility', 'image' => 'images/service/service-2.jpg', 'description' => 'Well-equipped 50-bedded inpatient facility with general wards, private rooms, and nursing care.'],
            ['title' => 'ICU with Central Oxygen & Suction', 'category' => 'Critical Care', 'image' => 'images/service/service-3.jpg', 'description' => 'Equipped with Ventilator, BiPAP, CPAP, and Oxygen Concentrator for critical patients.'],
            ['title' => '2 Operation Theatres (OT)', 'category' => 'Surgical Facility', 'image' => 'images/service/service-4.jpg', 'description' => '1. Surgery, Obs & Gynae OT  |  2. Super Speciality OT (Ortho OT with C-Arm).'],
            ['title' => 'Inbuilt Lab', 'category' => 'Laboratory Services', 'image' => 'images/service/service-6.jpg', 'description' => 'Fully equipped inbuilt lab with Analyser, CBC, Electrolyte, PT INR, and ABG testing.'],
            ['title' => '24 × 7 X-Ray Facility', 'category' => 'Diagnostic Services', 'image' => 'images/service/service-8.jpg', 'description' => 'Round-the-clock 24 × 7 digital X-Ray imaging for fast and accurate diagnosis.'],
            ['title' => 'Pharmacy', 'category' => 'In-House Pharmacy', 'image' => 'images/service/service-1.jpg', 'description' => 'Pharmacy present with all essential medicines and surgical items.'],
            ['title' => 'Ambulance with Oxygen Support', 'category' => 'Emergency Transport', 'image' => 'images/service/service-2.jpg', 'description' => '24/7 ambulance service equipped with oxygen support for safe patient transport.'],
        ];

        foreach ($services as $s) {
            Service::firstOrCreate(
                ['title' => $s['title']],
                [
                    'category' => $s['category'],
                    'image' => $s['image'],
                    'description' => $s['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
