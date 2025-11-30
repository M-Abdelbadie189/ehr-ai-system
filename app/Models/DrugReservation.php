<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DrugReservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'drug_id',
        'quantity',
        'status',
        'priority',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'priority' => 'integer',
    ];

    /**
     * Get the patient that made this reservation.
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the drug for this reservation.
     */
    public function drug()
    {
        return $this->belongsTo(Drug::class);
    }
}
