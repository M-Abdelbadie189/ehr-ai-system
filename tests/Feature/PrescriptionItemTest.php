<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Prescription;
use App\Models\Drug;
use App\Models\PrescriptionItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class PrescriptionItemTest extends TestCase
{
    use RefreshDatabase;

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

        $drug1 = Drug::factory()->create(['stock' => 100, 'name' => 'Aspirin']);
        $drug2 = Drug::factory()->create(['stock' => 50, 'name' => 'Paracetamol']);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [
                [
                    'drug_id' => $drug1->id,
                    'quantity' => 10,
                ],
                [
                    'drug_id' => $drug2->id,
                    'quantity' => 5,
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
            'drug_id' => $drug1->id,
            'quantity' => 10,
            'is_available' => true,
        ]);

        $this->assertDatabaseHas('prescription_items', [
            'prescription_id' => $prescription->id,
            'drug_id' => $drug2->id,
            'quantity' => 5,
            'is_available' => true,
        ]);

        $prescription->refresh();
        $this->assertEquals('in_progress', $prescription->status);
    }

    /** @test */
    public function pharmacist_can_add_unavailable_items_with_expected_date()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 5]);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [
                [
                    'drug_id' => $drug->id,
                    'quantity' => 10,
                    'expected_date' => '2025-12-01',
                ],
            ],
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('prescription_items', [
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'quantity' => 10,
            'is_available' => false,
        ]);
        
        $item = \App\Models\PrescriptionItem::where('prescription_id', $prescription->id)
            ->where('drug_id', $drug->id)
            ->first();
        $this->assertNotNull($item);
        $this->assertEquals('2025-12-01', $item->expected_date->format('Y-m-d'));
    }

    /** @test */
    public function adding_unavailable_item_requires_expected_date()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 5]);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [
                [
                    'drug_id' => $drug->id,
                    'quantity' => 10,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'expected_date is required when drug is not available',
            ]);
    }

    /** @test */
    public function doctor_cannot_add_items_to_prescription()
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

    /** @test */
    public function adding_items_requires_items_array()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['items']);
    }

    /** @test */
    public function adding_items_validates_drug_id()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [
                [
                    'drug_id' => 99999,
                    'quantity' => 10,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['items.0.drug_id']);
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

        $drug = Drug::factory()->create(['stock' => 50, 'name' => 'Aspirin']);

        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'quantity' => 10,
            'is_available' => false,
        ]);

        Sanctum::actingAs($pharmacist);

        $response = $this->patchJson("/api/prescription-items/{$item->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'item',
                'drug_stock',
            ]);

        $item->refresh();
        $this->assertTrue($item->is_available);
        $this->assertNull($item->expected_date);

        $drug->refresh();
        $this->assertEquals(40, $drug->stock);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $patient->id,
            'title' => 'Your drug is now available',
        ]);
    }

    /** @test */
    public function marking_item_available_decreases_stock()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 100]);

        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'quantity' => 25,
            'is_available' => false,
        ]);

        Sanctum::actingAs($pharmacist);

        $this->patchJson("/api/prescription-items/{$item->id}");

        $drug->refresh();
        $this->assertEquals(75, $drug->stock);
    }

    /** @test */
    public function cannot_mark_item_available_if_insufficient_stock()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 5]);

        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'quantity' => 10,
            'is_available' => false,
        ]);

        Sanctum::actingAs($pharmacist);

        $response = $this->patchJson("/api/prescription-items/{$item->id}");

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Insufficient stock',
            ]);
    }

    /** @test */
    public function cannot_mark_already_available_item()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 100]);

        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'is_available' => true,
        ]);

        Sanctum::actingAs($pharmacist);

        $response = $this->patchJson("/api/prescription-items/{$item->id}");

        $response->assertStatus(422)
            ->assertJson(['message' => 'Item is already marked as available']);
    }

    /** @test */
    public function doctor_cannot_mark_item_available()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        $drug = Drug::factory()->create(['stock' => 100]);

        $item = PrescriptionItem::factory()->create([
            'prescription_id' => $prescription->id,
            'drug_id' => $drug->id,
            'is_available' => false,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->patchJson("/api/prescription-items/{$item->id}");

        $response->assertStatus(403);
    }
}
