<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['patient_name' => 'Rahul Verma', 'department' => 'Medicine', 'doctor_name' => 'Dr Mridul Bhooshan', 'appointment_date' => '26/12/2026', 'phone' => '9876543210', 'status' => 'Confirmed'],
            ['patient_name' => 'Pooja Sharma', 'department' => 'Obs & Gynae (High risk pregnancy with Foetal medicine)', 'doctor_name' => 'Dr Jyoti Sachan', 'appointment_date' => '27/12/2026', 'phone' => '9876543211', 'status' => 'Confirmed'],
            ['patient_name' => 'Ankit Tiwari', 'department' => 'Orthopedics', 'doctor_name' => 'Dr Ashok Bhateja', 'appointment_date' => '27/12/2026', 'phone' => '9876543212', 'status' => 'Pending'],
            ['patient_name' => 'Meera Devi', 'department' => 'Paediatrics', 'doctor_name' => 'Dr B B Singh', 'appointment_date' => '28/12/2026', 'phone' => '9876543213', 'status' => 'Confirmed'],
            ['patient_name' => 'Sandeep Singh', 'department' => 'Surgery', 'doctor_name' => 'Dr Abhishek Gaud', 'appointment_date' => '29/12/2026', 'phone' => '9876543214', 'status' => 'Cancelled'],
        ];

        foreach ($rows as $row) {
            Appointment::firstOrCreate(
                ['patient_name' => $row['patient_name'], 'department' => $row['department']],
                $row
            );
        }
    }
}
