<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmacyBill extends Model
{
    use LogsActivity;
    protected $fillable = [
        'bill_no',
        'case_id',
        'prescription_no',
        'patient_name',
        'doctor_id',
        'doctor_name',
        'bill_date',
        'total_amount',
        'discount_percent',
        'discount_amount',
        'tax_amount',
        'net_amount',
        'payment_mode',
        'paid_amount',
        'balance_amount',
        'note',
    ];

    protected $casts = [
        'bill_date' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PharmacyBillItem::class, 'pharmacy_bill_id');
    }
}
