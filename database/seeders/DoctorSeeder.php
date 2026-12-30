<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr Manisha Sachan', 'department' => 'Medicine', 'qualification' => 'Owner', 'photo' => 'images/team/2.jpg'],
            ['name' => 'Dr Ashok Bhateja', 'department' => 'Orthopedics', 'qualification' => 'Ortho Surgeon', 'photo' => 'images/team/1.jpg'],
            ['name' => 'Dr Maneesh Mohan', 'department' => 'Orthopedics', 'qualification' => 'Ortho Surgeon', 'photo' => 'images/team/3.jpg'],
            ['name' => 'Dr Vijayant Sachan', 'department' => 'Gastrosurgery', 'qualification' => 'Gastrosurgeon', 'photo' => 'images/team/4.jpg'],
            ['name' => 'Dr S G Verma', 'department' => 'Neurosurgery', 'qualification' => 'Neurosurgeon', 'photo' => 'images/team/1.jpg'],
            ['name' => 'Dr Jyoti Sachan', 'department' => 'Obs & Gynae (High risk pregnancy with Foetal medicine)', 'qualification' => 'Obs & Gynae', 'photo' => 'images/team/2.jpg'],
            ['name' => 'Dr Mridul Bhooshan', 'department' => 'Medicine', 'qualification' => 'MD Medicine', 'photo' => 'images/team/3.jpg'],
            ['name' => 'Dr B B Singh', 'department' => 'Paediatrics', 'qualification' => 'Paediatrician', 'photo' => 'images/team/4.jpg'],
            ['name' => 'Dr Abhishek Gaud', 'department' => 'Surgery', 'qualification' => 'Surgeon', 'photo' => 'images/team/1.jpg'],
            ['name' => 'Dr A K Singh', 'department' => 'Respiratory medicine', 'qualification' => 'CMS Max Cure Hospital, Chest Physician', 'photo' => 'images/team/3.jpg'],
            ['name' => 'Dr R S Verma', 'department' => 'Anaesthesia', 'qualification' => 'Anaesthesia', 'photo' => 'images/team/4.jpg'],
            ['name' => 'Dr R K Sachan', 'department' => 'Pathology', 'qualification' => 'Pathologist', 'photo' => 'images/team/1.jpg'],
            ['name' => 'Dr Amit Jain', 'department' => 'Emergency', 'qualification' => 'Medical Officer, MBBS', 'photo' => 'images/team/2.jpg'],
            ['name' => 'Dr Aman Sachan', 'department' => 'Emergency', 'qualification' => 'Medical Officer, MBBS', 'photo' => 'images/team/3.jpg'],
            ['name' => 'Dr Viswajeet', 'department' => 'Emergency', 'qualification' => 'Medical Officer, MBBS', 'photo' => 'images/team/4.jpg'],
        ];

        foreach ($doctors as $doc) {
            Doctor::firstOrCreate(
                ['name' => $doc['name']],
                [
                    'department' => $doc['department'],
                    'qualification' => $doc['qualification'],
                    'phone' => '9305196507',
                    'photo' => $doc['photo'],
                    'is_active' => true,
                ]
            );
        }
    }
}
