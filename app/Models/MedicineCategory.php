<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineCategory extends Model
{
    protected $fillable = ['name'];

    public function dosages(): HasMany
    {
        return $this->hasMany(MedicineDosage::class, 'medicine_category_id');
    }

    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class, 'medicine_category_id');
    }
}
