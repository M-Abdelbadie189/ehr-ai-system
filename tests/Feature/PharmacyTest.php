<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Prescription;
use App\Models\Drug;
use App\Models\PrescriptionItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class PharmacyTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /** @test */
    public function pharmacist_can_add_items_to_prescription()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 100]);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [
                [
                    'drug_id' => $drug->id,
                    'quantity' => 10,
                ],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'items',
                'prescription',
            ]);

        $this->assertDatabaseHas('prescription_items', [
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'quantity' => 10,
            'is_available' => true,
        ]);

        $this->assertDatabaseHas('prescriptions', [
            'id' => $prescription->id,
            'status' => 'in_progress',
        ]);
    }

    /** @test */
    public function pharmacist_can_mark_item_as_available()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 50]);

        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'quantity' => 10,
            'is_available' => false,
        ]);

        Sanctum::actingAs($pharmacist);

        $response = $this->patchJson("/api/prescription-items/{$item->id}");

        $response->assertStatus(200);

        $this->assertDatabaseHas('prescription_items', [
            'id' => $item->id,
            'is_available' => true,
        ]);

        $drug->refresh();
        $this->assertEquals(40, $drug->stock);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $patient->id,
        ]);
    }

    /** @test */
    public function non_pharmacist_cannot_add_items()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [],
        ]);

        $response->assertStatus(403);
    }
}