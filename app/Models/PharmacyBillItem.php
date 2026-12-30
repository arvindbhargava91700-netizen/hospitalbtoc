<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyBillItem extends Model
{
    protected $fillable = [
        'pharmacy_bill_id',
        'medicine_category_id',
        'medicine_id',
        'batch_no',
        'expiry_date',
        'quantity',
        'sale_price',
        'tax_percent',
        'amount',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function bill(): BelongsTo
    {
        return $this->belongsTo(PharmacyBill::class, 'pharmacy_bill_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MedicineCategory::class, 'medicine_category_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }
}
