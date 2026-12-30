<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\LogsActivity;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, LogsActivity, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'age',
        'gender',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Ensure an appointment's patient exists in the users table with role = 'patient'
     * and link the appointment via user_id without duplicating or overwriting existing names.
     */
    public static function syncPatientFromAppointment(Appointment $appointment): ?self
    {
        $phone = trim((string) ($appointment->phone ?? '')) ?: null;
        $email = trim((string) ($appointment->email ?? '')) ?: null;

        if (! $phone && ! $email) {
            return null;
        }

        $user = self::query()
            ->where(function ($q) use ($phone, $email) {
                if ($phone) {
                    $q->where('phone', $phone);
                }
                if ($email) {
                    $phone ? $q->orWhere('email', $email) : $q->where('email', $email);
                }
            })
            ->first();

        if ($user) {
            $updates = [];
            if (! $user->phone && $phone && ! self::where('phone', $phone)->exists()) {
                $updates['phone'] = $phone;
            }
            if (! $user->email && $email && ! self::where('email', $email)->exists()) {
                $updates['email'] = $email;
            }
            if (! empty($updates)) {
                $user->update($updates);
            }
        } else {
            $user = self::create([
                'name' => $appointment->patient_name,
                'phone' => $phone,
                'email' => $email,
                'role' => 'patient',
                'password' => Str::random(16),
            ]);
        }

        if ($appointment->user_id !== $user->id) {
            $appointment->update(['user_id' => $user->id]);
        }

        return $user;
    }
}
