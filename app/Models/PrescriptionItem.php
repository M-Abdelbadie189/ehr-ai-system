<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescriptionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'drug_id',
        'quantity',
        'is_available',
        'expected_date',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'expected_date' => 'date',
    ];

    /**
     * Get the prescription that owns this item.
     */
    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Get the drug for this prescription item.
     */
    public function drug()
    {
        return $this->belongsTo(Drug::class);
    }
}
