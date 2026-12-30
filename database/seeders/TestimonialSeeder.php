<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'patient_name' => 'Rahul Verma',
                'profession' => 'Business Owner, Kanpur',
                'message' => 'Max Cure Hospital provided prompt emergency care and attentive doctors. The ICU and nursing staff took great care of my father throughout his recovery.',
                'image' => 'img/testimonial-1.jpg',
            ],
            [
                'patient_name' => 'Pooja Sharma',
                'profession' => 'School Teacher',
                'message' => 'We had a very smooth experience with Dr Jyoti Sachan in Obs & Gynae. The hospital is clean, well-equipped, and the staff is very supportive.',
                'image' => 'img/testimonial-2.jpg',
            ],
            [
                'patient_name' => 'Ankit Tiwari',
                'profession' => 'Software Engineer',
                'message' => 'From 24x7 X-Ray to the inbuilt lab and pharmacy, everything is available under one roof. Truly reliable healthcare in Gujaini, Kanpur.',
                'image' => 'img/testimonial-3.jpg',
            ],
        ];

        foreach ($rows as $row) {
            Testimonial::firstOrCreate(
                ['patient_name' => $row['patient_name']],
                [
                    'profession' => $row['profession'],
                    'message' => $row['message'],
                    'image' => $row['image'],
                    'is_active' => true,
                ]
            );
        }
    }
}
