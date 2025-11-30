<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'date',
        'max_appointments',
        'start_time',
        'end_time',
        'appointment_duration',
        'is_available',
    ];

    protected $casts = [
        'date' => 'date',
        'max_appointments' => 'integer',
        'appointment_duration' => 'integer',
        'is_available' => 'boolean',
    ];

    /**
     * Get the doctor for this schedule.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the number of booked appointments for this schedule.
     */
    public function getBookedCountAttribute()
    {
        return Appointment::where('doctor_id', $this->doctor_id)
            ->whereDate('datetime', $this->date)
            ->where('status', '!=', 'cancelled')
            ->count();
    }

    /**
     * Get available slots count.
     */
    public function getAvailableSlotsAttribute()
    {
        return max(0, $this->max_appointments - $this->booked_count);
    }
}
