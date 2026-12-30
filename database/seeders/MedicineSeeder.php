<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicines = [
            [
                'name' => 'Paracetamol 500mg',
                'category' => 'Tablet',
                'company' => 'Cipla',
                'composition' => 'Paracetamol IP 500mg',
                'group' => 'Analgesic / Antipyretic',
                'unit' => 'Strip',
                'min_level' => '20',
                'reorder_level' => '50',
                'tax' => 5.00,
                'unit_packing' => '10 Tabs / Strip',
                'vat_account' => 'VAT-05',
                'note' => 'Fever and mild pain relief',
                'available_qty' => 0,
            ],
            [
                'name' => 'Amoxicillin 500mg',
                'category' => 'Capsule',
                'company' => 'Sun Pharma',
                'composition' => 'Amoxicillin Trihydrate 500mg',
                'group' => 'Antibiotic',
                'unit' => 'Strip',
                'min_level' => '15',
                'reorder_level' => '40',
                'tax' => 12.00,
                'unit_packing' => '10 Caps / Strip',
                'vat_account' => 'VAT-12',
                'note' => 'Broad-spectrum bacterial infections',
                'available_qty' => 0,
            ],
            [
                'name' => 'Azithromycin 500mg',
                'category' => 'Tablet',
                'company' => 'Dr. Reddy\'s',
                'composition' => 'Azithromycin IP 500mg',
                'group' => 'Antibiotic',
                'unit' => 'Strip',
                'min_level' => '10',
                'reorder_level' => '30',
                'tax' => 12.00,
                'unit_packing' => '5 Tabs / Strip',
                'vat_account' => 'VAT-12',
                'note' => 'Respiratory tract infections',
                'available_qty' => 0,
            ],
            [
                'name' => 'Pantoprazole 40mg',
                'category' => 'Tablet',
                'company' => 'Alkem',
                'composition' => 'Pantoprazole Sodium 40mg',
                'group' => 'Antacid / PPI',
                'unit' => 'Strip',
                'min_level' => '20',
                'reorder_level' => '50',
                'tax' => 5.00,
                'unit_packing' => '10 Tabs / Strip',
                'vat_account' => 'VAT-05',
                'note' => 'Acidity and GERD management',
                'available_qty' => 0,
            ],
            [
                'name' => 'Benadryl Cough Syrup',
                'category' => 'Syrup',
                'company' => 'Johnson & Johnson',
                'composition' => 'Diphenhydramine + Ammonium Chloride',
                'group' => 'Cough & Cold',
                'unit' => 'Bottle',
                'min_level' => '10',
                'reorder_level' => '25',
                'tax' => 12.00,
                'unit_packing' => '100 ML Bottle',
                'vat_account' => 'VAT-12',
                'note' => 'Relief from cough and sore throat',
                'available_qty' => 0,
            ],
            [
                'name' => 'Ceftriaxone 1g IV',
                'category' => 'Injection',
                'company' => 'Lupin',
                'composition' => 'Ceftriaxone Sodium 1g',
                'group' => 'Antibiotic',
                'unit' => 'Vial',
                'min_level' => '15',
                'reorder_level' => '35',
                'tax' => 12.00,
                'unit_packing' => '1 Vial',
                'vat_account' => 'VAT-12',
                'note' => 'Injectable antibiotic for hospital use',
                'available_qty' => 0,
            ],
            [
                'name' => 'Betadine Ointment',
                'category' => 'Ointment',
                'company' => 'Win-Medicare',
                'composition' => 'Povidone-Iodine 5% w/w',
                'group' => 'Antiseptic',
                'unit' => 'Tube',
                'min_level' => '10',
                'reorder_level' => '25',
                'tax' => 12.00,
                'unit_packing' => '20g Tube',
                'vat_account' => 'VAT-12',
                'note' => 'Wound disinfection and care',
                'available_qty' => 0,
            ],
            [
                'name' => 'Refresh Tears Eye Drops',
                'category' => 'Drops',
                'company' => 'Allergan',
                'composition' => 'Carboxymethylcellulose Sodium 0.5%',
                'group' => 'Ophthalmic',
                'unit' => 'Bottle',
                'min_level' => '10',
                'reorder_level' => '20',
                'tax' => 12.00,
                'unit_packing' => '10 ML Dropper',
                'vat_account' => 'VAT-12',
                'note' => 'Lubricant eye drops for dry eyes',
                'available_qty' => 0,
            ],
            [
                'name' => 'Asthalin Inhaler',
                'category' => 'Inhalers',
                'company' => 'Cipla',
                'composition' => 'Salbutamol Sulphate 100mcg',
                'group' => 'Bronchodilator',
                'unit' => 'Piece',
                'min_level' => '8',
                'reorder_level' => '20',
                'tax' => 5.00,
                'unit_packing' => '200 MD Inhaler',
                'vat_account' => 'VAT-05',
                'note' => 'Asthma and breathing relief',
                'available_qty' => 0,
            ],
            [
                'name' => 'Clotrimazole Cream 1%',
                'category' => 'Cream',
                'company' => 'Glenmark',
                'composition' => 'Clotrimazole IP 1% w/w',
                'group' => 'Antifungal',
                'unit' => 'Tube',
                'min_level' => '10',
                'reorder_level' => '25',
                'tax' => 12.00,
                'unit_packing' => '15g Tube',
                'vat_account' => 'VAT-12',
                'note' => 'Topical antifungal treatment',
                'available_qty' => 0,
            ],
        ];

        foreach ($medicines as $data) {
            $category = MedicineCategory::firstOrCreate(['name' => $data['category']]);

            Medicine::firstOrCreate(
                ['name' => $data['name']],
                [
                    'medicine_category_id' => $category->id,
                    'company' => $data['company'],
                    'composition' => $data['composition'],
                    'group' => $data['group'],
                    'unit' => $data['unit'],
                    'min_level' => $data['min_level'],
                    'reorder_level' => $data['reorder_level'],
                    'tax' => $data['tax'],
                    'unit_packing' => $data['unit_packing'],
                    'vat_account' => $data['vat_account'],
                    'note' => $data['note'],
                    'available_qty' => $data['available_qty'],
                ]
            );
        }
    }
}
