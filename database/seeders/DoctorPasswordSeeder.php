<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorPasswordSeeder extends Seeder
{
    public function run(): void
    {
        $hashed = Hash::make('password');
        Doctor::whereNull('password')->update(['password' => $hashed]);
    }
}
