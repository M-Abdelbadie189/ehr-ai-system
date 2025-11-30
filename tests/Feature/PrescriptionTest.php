<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class PrescriptionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function doctor_can_create_prescription()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'notes' => 'Take medicine twice daily',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'prescription' => [
                    'id',
                    'patient_id',
                    'doctor_id',
                    'status',
                    'notes',
                ],
            ]);

        $this->assertDatabaseHas('prescriptions', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'new',
        ]);
    }

    /** @test */
    public function doctor_can_create_prescription_with_image()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        // Create a fake image file without GD extension
        $image = UploadedFile::fake()->create('prescription.jpg', 100, 'image/jpeg');

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'image' => $image,
            'notes' => 'Prescription with image',
        ]);

        $response->assertStatus(201);

        $prescription = Prescription::find($response->json('prescription.id'));
        $this->assertNotNull($prescription->image_path);
        Storage::disk('public')->assertExists($prescription->image_path);
    }

    /** @test */
    public function patient_cannot_create_prescription()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $anotherPatient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $anotherPatient->id,
            'notes' => 'Test notes',
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function pharmacist_cannot_create_prescription()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($pharmacist);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'notes' => 'Test notes',
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function creating_prescription_requires_patient_id()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $response = $this->postJson('/api/prescriptions', [
            'notes' => 'Test notes',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['patient_id']);
    }

    /** @test */
    public function creating_prescription_validates_patient_exists()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => 99999,
            'notes' => 'Test notes',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['patient_id']);
    }

    /** @test */
    public function creating_prescription_validates_patient_role()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $anotherDoctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $anotherDoctor->id,
            'notes' => 'Test notes',
        ]);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Invalid patient. User must have patient role']);
    }

    /** @test */
    public function image_must_be_valid_image_file()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'image' => $file,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['image']);
    }

    /** @test */
    public function doctor_can_view_their_prescriptions()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Prescription::factory()->count(3)->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->getJson('/api/prescriptions');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    /** @test */
    public function patient_can_view_their_prescriptions()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Prescription::factory()->count(2)->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($patient);

        $response = $this->getJson('/api/prescriptions');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    /** @test */
    public function user_can_only_view_their_own_prescriptions()
    {
        $doctor1 = User::factory()->create(['role' => 'doctor']);
        $doctor2 = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Prescription::factory()->create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient->id,
        ]);

        Prescription::factory()->create([
            'doctor_id' => $doctor2->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor1);

        $response = $this->getJson('/api/prescriptions');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    /** @test */
    public function doctor_can_view_specific_prescription()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->getJson("/api/prescriptions/{$prescription->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $prescription->id,
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
            ]);
    }

    /** @test */
    public function patient_can_view_their_prescription()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($patient);

        $response = $this->getJson("/api/prescriptions/{$prescription->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $prescription->id,
            ]);
    }

    /** @test */
    public function user_cannot_view_other_users_prescription()
    {
        $doctor1 = User::factory()->create(['role' => 'doctor']);
        $doctor2 = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor2);

        $response = $this->getJson("/api/prescriptions/{$prescription->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function doctor_can_update_their_prescription()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'status' => 'new',
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->putJson("/api/prescriptions/{$prescription->id}", [
            'status' => 'in_progress',
            'notes' => 'Updated notes',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('prescriptions', [
            'id' => $prescription->id,
            'status' => 'in_progress',
            'notes' => 'Updated notes',
        ]);
    }

    /** @test */
    public function doctor_cannot_update_other_doctors_prescription()
    {
        $doctor1 = User::factory()->create(['role' => 'doctor']);
        $doctor2 = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor2);

        $response = $this->putJson("/api/prescriptions/{$prescription->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function updating_prescription_validates_status()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->putJson("/api/prescriptions/{$prescription->id}", [
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    /** @test */
    public function doctor_can_delete_their_prescription()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->deleteJson("/api/prescriptions/{$prescription->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('prescriptions', [
            'id' => $prescription->id,
        ]);
    }

    /** @test */
    public function doctor_cannot_delete_other_doctors_prescription()
    {
        $doctor1 = User::factory()->create(['role' => 'doctor']);
        $doctor2 = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = Prescription::factory()->create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor2);

        $response = $this->deleteJson("/api/prescriptions/{$prescription->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_prescriptions()
    {
        $response = $this->getJson('/api/prescriptions');

        $response->assertStatus(401);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_prescription()
    {
        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => 1,
        ]);

        $response->assertStatus(401);
    }
}