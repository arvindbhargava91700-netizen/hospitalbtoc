<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Doctor extends Authenticatable
{
    use LogsActivity, Notifiable;

    protected $fillable = [
        'name',
        'department',
        'qualification',
        'phone',
        'email',
        'password',
        'blood_group',
        'address',
        'availability',
        'photo',
        'bio',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'availability' => 'array',
            'password' => 'hashed',
        ];
    }
}
