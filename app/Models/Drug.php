<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drug extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'stock',
        'description',
    ];

    /**
     * Get all prescription items for this drug.
     */
    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * Get all reservations for this drug.
     */
    public function reservations()
    {
        return $this->hasMany(DrugReservation::class);
    }
}
