<?php

namespace Database\Seeders;

use App\Models\DoseDuration;
use App\Models\DoseInterval;
use App\Models\MedicineCategory;
use App\Models\MedicineDosage;
use App\Models\MedicineSupplier;
use Illuminate\Database\Seeder;

class PharmacySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Syrup',
            'Capsule',
            'Injection',
            'Ointment',
            'Cream',
            'Surgical',
            'Drops',
            'Inhalers',
            'Implants / Patches',
            'Liquid',
            'Preparations',
            'Diaper',
            'Tablet',
        ];

        $categoryMap = [];
        foreach ($categories as $name) {
            $categoryMap[$name] = MedicineCategory::firstOrCreate(['name' => $name]);
        }

        $suppliers = [
            [
                'supplier_name' => 'SGS Pharmacy',
                'supplier_contact' => '7864251478',
                'contact_person_name' => 'Nitin Viraj',
                'contact_person_phone' => '7864251478',
                'drug_license_number' => 'RTD-74586',
                'address' => 'Civil lines',
            ],
            [
                'supplier_name' => 'Anant Pharmacy',
                'supplier_contact' => '9856478521',
                'contact_person_name' => 'Anant Singh',
                'contact_person_phone' => '9856478521',
                'drug_license_number' => 'SFR-96-HJNFV',
                'address' => null,
            ],
            [
                'supplier_name' => 'VKS Pharmacy',
                'supplier_contact' => '7546985214',
                'contact_person_name' => 'Vinay Shrivastava',
                'contact_person_phone' => '9754632587',
                'drug_license_number' => 'DFDR555--000',
                'address' => 'Andheri, Mumbai',
            ],
        ];

        foreach ($suppliers as $supplier) {
            MedicineSupplier::firstOrCreate(
                ['supplier_name' => $supplier['supplier_name']],
                $supplier
            );
        }

        $dosages = [
            ['category' => 'Syrup', 'dosage' => '1 (ML)'],
            ['category' => 'Capsule', 'dosage' => '1 MG'],
            ['category' => 'Cream', 'dosage' => '1 (ML)'],
            ['category' => 'Drops', 'dosage' => '1 Day'],
            ['category' => 'Tablet', 'dosage' => '1/2 Day'],
            ['category' => 'Tablet', 'dosage' => '1 Hour'],
            ['category' => 'Injection', 'dosage' => '0.5 (ML)'],
            ['category' => 'Injection', 'dosage' => '1 Day'],
        ];

        foreach ($dosages as $item) {
            if (isset($categoryMap[$item['category']])) {
                MedicineDosage::firstOrCreate([
                    'medicine_category_id' => $categoryMap[$item['category']]->id,
                    'dosage' => $item['dosage'],
                ]);
            }
        }

        $intervals = [
            '1 Month',
            'Afternoon',
            'Evening',
            'Night',
            'Morning',
            '1 Week',
        ];

        foreach ($intervals as $name) {
            DoseInterval::firstOrCreate(['name' => $name]);
        }

        $durations = [
            '4 times a day',
            'QID',
            'TID',
            'QD',
        ];

        foreach ($durations as $name) {
            DoseDuration::firstOrCreate(['name' => $name]);
        }
    }
}
