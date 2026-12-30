<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicinePurchase extends Model
{
    use LogsActivity;
    protected $fillable = [
        'purchase_no',
        'bill_no',
        'medicine_supplier_id',
        'purchase_date',
        'total_amount',
        'discount_percent',
        'discount_amount',
        'tax_amount',
        'net_amount',
        'payment_mode',
        'payment_amount',
        'payment_note',
        'note',
        'document',
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(MedicineSupplier::class, 'medicine_supplier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MedicinePurchaseItem::class, 'medicine_purchase_id');
    }
}
