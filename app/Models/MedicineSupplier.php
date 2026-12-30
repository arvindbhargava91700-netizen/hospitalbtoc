<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineSupplier extends Model
{
    protected $fillable = [
        'supplier_name',
        'supplier_contact',
        'contact_person_name',
        'contact_person_phone',
        'drug_license_number',
        'address',
    ];
}
