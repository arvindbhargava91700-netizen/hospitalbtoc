<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Medicine extends Model
{
    use LogsActivity;
    protected $fillable = [
        'name',
        'medicine_category_id',
        'company',
        'composition',
        'group',
        'unit',
        'min_level',
        'reorder_level',
        'tax',
        'unit_packing',
        'vat_account',
        'note',
        'photo',
        'available_qty',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MedicineCategory::class, 'medicine_category_id');
    }

    public function latestPurchaseItem(): HasOne
    {
        return $this->hasOne(MedicinePurchaseItem::class, 'medicine_id')->latestOfMany();
    }
}
