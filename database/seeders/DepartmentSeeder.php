<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Emergency',
            'ICU',
            'Neurosurgery',
            'Gastrosurgery',
            'Orthopedics',
            'Surgery',
            'Obs & Gynae (High risk pregnancy with Foetal medicine)',
            'Medicine',
            'Paediatrics',
            'Respiratory medicine',
            'Anaesthesia',
            'Pathology',
        ];

        foreach ($departments as $name) {
            Department::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $name . ' department at Max Cure Hospital.',
                    'is_active' => true,
                ]
            );
        }
    }
}
