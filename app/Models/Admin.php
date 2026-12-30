<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use LogsActivity, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
        'role',
        'designation',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'admin_permission')->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        $role = strtolower((string) $this->role);

        return in_array($role, ['super_admin', 'superadmin', 'super admin'], true)
            || strtolower((string) $this->designation) === 'super admin';
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $this->loadMissing('permissions');

        return $this->permissions->contains('slug', $slug);
    }

    public function hasAnyPermission(array $slugs): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $this->loadMissing('permissions');

        foreach ($slugs as $slug) {
            if ($this->permissions->contains('slug', $slug)) {
                return true;
            }
        }

        return false;
    }
}
