<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The "booted" method of the model.
     * This prevents deletion of the default admin account.
     */
    protected static function booted(): void
    {
        // Prevent deletion of the default admin account
        static::deleting(function (User $user) {
            if ($user->email === 'admin@ehr-system.com' && $user->role === 'admin') {
                Log::warning('Attempt to delete default admin account prevented', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
                return false; // Prevent deletion
            }
        });

        // Auto-recreate admin if deleted (after deletion completes)
        static::deleted(function (User $user) {
            if ($user->email === 'admin@ehr-system.com') {
                // Recreate admin immediately
                static::create([
                    'name' => 'System Administrator',
                    'email' => 'admin@ehr-system.com',
                    'password' => Hash::make('admin123456'),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]);
                Log::info('Default admin account recreated automatically');
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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

    /**
     * Get all prescriptions where this user is the patient.
     */
    public function prescriptionsAsPatient()
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    /**
     * Get all prescriptions where this user is the doctor.
     */
    public function prescriptionsAsDoctor()
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    /**
     * Get all appointments where this user is the patient.
     */
    public function appointmentsAsPatient()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    /**
     * Get all appointments where this user is the doctor.
     */
    public function appointmentsAsDoctor()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    /**
     * Get all notifications for this user.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get all drug reservations for this user (as patient).
     */
    public function drugReservations()
    {
        return $this->hasMany(DrugReservation::class, 'patient_id');
    }

    /**
     * Get all schedules for this doctor.
     */
    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class, 'doctor_id');
    }
}
