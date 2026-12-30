<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicinePurchaseItem extends Model
{
    protected $fillable = [
        'medicine_purchase_id',
        'medicine_category_id',
        'medicine_id',
        'batch_no',
        'expiry_date',
        'mrp',
        'batch_amount',
        'sale_price',
        'packing_qty',
        'quantity',
        'purchase_price',
        'tax_percent',
        'amount',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(MedicinePurchase::class, 'medicine_purchase_id');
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
