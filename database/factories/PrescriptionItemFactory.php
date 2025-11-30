<?php

namespace Database\Factories;

use App\Models\Prescription;
use App\Models\Drug;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PrescriptionItem>
 */
class PrescriptionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'prescription_id' => Prescription::factory(),
            'drug_id' => Drug::factory(),
            'quantity' => fake()->numberBetween(1, 50),
            'is_available' => false,
            'expected_date' => fake()->dateTimeBetween('now', '+30 days'),
        ];
    }
}