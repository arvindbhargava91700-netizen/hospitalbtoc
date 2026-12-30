<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title' => '5 Warning Signs You Should Never Ignore for Heart Health',
                'category' => 'General Medicine',
                'author' => 'Dr Mridul Bhooshan',
                'image' => 'img/blog-1.jpg',
                'content' => '<p>Recognizing early symptoms such as chest discomfort, shortness of breath, unusual fatigue, or dizziness can save lives. Visit Max Cure Hospital for timely cardiac evaluation and 24x7 emergency care.</p>',
            ],
            [
                'title' => 'Importance of Regular Health Checkups for Your Family',
                'category' => 'Preventive Care',
                'author' => 'Dr Manisha Sachan',
                'image' => 'img/blog-2.jpg',
                'content' => '<p>Routine blood tests, CBC, electrolyte panels, and preventive screenings help detect health issues early. Our inbuilt laboratory provides fast and accurate diagnostic reports.</p>',
            ],
            [
                'title' => 'High-Risk Pregnancy Care: What Every Mother Should Know',
                'category' => 'Obs & Gynae',
                'author' => 'Dr Jyoti Sachan',
                'image' => 'img/blog-3.jpg',
                'content' => '<p>With specialized foetal medicine, regular monitoring, and dedicated operation theatres, Max Cure Hospital ensures safe maternity care for high-risk pregnancies.</p>',
            ],
            [
                'title' => 'Managing Joint Pain and Arthritis in Everyday Life',
                'category' => 'Orthopedics',
                'author' => 'Dr Ashok Bhateja',
                'image' => 'img/blog-1.jpg',
                'content' => '<p>Early orthopaedic consultation, physiotherapy, and modern surgical options with C-Arm support can restore mobility and reduce chronic joint pain.</p>',
            ],
            [
                'title' => 'Childhood Vaccinations: A Complete Guide for Parents',
                'category' => 'Paediatrics',
                'author' => 'Dr B B Singh',
                'image' => 'img/blog-2.jpg',
                'content' => '<p>Timely immunization protects infants and children from preventable diseases. Consult our paediatrics department for a complete vaccination schedule.</p>',
            ],
            [
                'title' => '24x7 Emergency & ICU Care: When Every Second Counts',
                'category' => 'Emergency & ICU',
                'author' => 'Dr Amit Jain',
                'image' => 'img/blog-3.jpg',
                'content' => '<p>Max Cure Hospital offers 24x7 emergency trauma care, ambulance with oxygen support, and an ICU equipped with central oxygen, suction, ventilator, BiPAP, and CPAP.</p>',
            ],
        ];

        foreach ($blogs as $b) {
            Blog::firstOrCreate(
                ['title' => $b['title']],
                [
                    'category' => $b['category'],
                    'author' => $b['author'],
                    'image' => $b['image'],
                    'content' => $b['content'],
                    'is_active' => true,
                ]
            );
        }
    }
}
