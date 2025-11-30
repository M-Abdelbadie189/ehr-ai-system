<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class StorageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function doctor_can_upload_prescription_image()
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

        $prescription = Prescription::find($response->json('id'));
        $this->assertNotNull($prescription->image_path);
        Storage::disk('public')->assertExists($prescription->image_path);
    }

    /** @test */
    public function prescription_image_is_stored_in_correct_directory()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        // Create a fake image file without GD extension
        $image = UploadedFile::fake()->create('prescription.jpg', 100, 'image/jpeg');

        $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'image' => $image,
        ]);

        Storage::disk('public')->assertExists('prescriptions/' . $image->hashName());
    }

    /** @test */
    public function image_upload_is_optional()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'notes' => 'Prescription without image',
        ]);

        $response->assertStatus(201);

        $prescription = Prescription::find($response->json('id'));
        $this->assertNull($prescription->image_path);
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
    public function image_size_is_limited()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        // Create a fake image file larger than 2MB (max: 2048KB)
        $image = UploadedFile::fake()->create('large.jpg', 3000, 'image/jpeg'); // 3MB

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $patient->id,
            'image' => $image,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['image']);
    }

    /** @test */
    public function multiple_image_formats_are_accepted()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($doctor);

        $formats = [
            ['jpg', 'image/jpeg'],
            ['jpeg', 'image/jpeg'],
            ['png', 'image/png'],
            ['gif', 'image/gif'],
        ];

        foreach ($formats as $format) {
            $image = UploadedFile::fake()->create("prescription.{$format[0]}", 100, $format[1]);

            $response = $this->postJson('/api/prescriptions', [
                'patient_id' => $patient->id,
                'image' => $image,
            ]);

            $response->assertStatus(201);
        }
    }
}
