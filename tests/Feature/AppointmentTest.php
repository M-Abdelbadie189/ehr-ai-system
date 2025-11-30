<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function patient_can_book_appointment()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($patient);

        $datetime = now()->addDays(1)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => $doctor->id,
            'datetime' => $datetime,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'appointment' => [
                    'id',
                    'doctor_id',
                    'patient_id',
                    'datetime',
                    'status',
                ],
            ]);

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'status' => 'booked',
        ]);
    }

    /** @test */
    public function booking_appointment_creates_notifications()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($patient);

        $datetime = now()->addDays(1)->format('Y-m-d H:i:s');

        $this->postJson('/api/appointments', [
            'doctor_id' => $doctor->id,
            'datetime' => $datetime,
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $patient->id,
            'title' => 'Appointment Booked',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $doctor->id,
            'title' => 'New Appointment',
        ]);
    }

    /** @test */
    public function doctor_cannot_book_appointment()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $anotherDoctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $datetime = now()->addDays(1)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => $anotherDoctor->id,
            'datetime' => $datetime,
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function booking_requires_doctor_id()
    {
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/appointments', [
            'datetime' => now()->addDays(1)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['doctor_id']);
    }

    /** @test */
    public function booking_requires_datetime()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => $doctor->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['datetime']);
    }

    /** @test */
    public function booking_validates_doctor_exists()
    {
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => 99999,
            'datetime' => now()->addDays(1)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['doctor_id']);
    }

    /** @test */
    public function booking_validates_doctor_role()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => $pharmacist->id,
            'datetime' => now()->addDays(1)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Invalid doctor. User must have doctor role']);
    }

    /** @test */
    public function booking_validates_datetime_is_in_future()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => $doctor->id,
            'datetime' => now()->subDays(1)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['datetime']);
    }

    /** @test */
    public function patient_can_view_their_appointments()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = User::factory()->create(['role' => 'doctor']);

        Appointment::factory()->count(3)->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($patient);

        $response = $this->getJson('/api/appointments/my');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    /** @test */
    public function patient_can_only_view_their_own_appointments()
    {
        $patient1 = User::factory()->create(['role' => 'patient']);
        $patient2 = User::factory()->create(['role' => 'patient']);
        $doctor = User::factory()->create(['role' => 'doctor']);

        Appointment::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient1->id,
        ]);

        Appointment::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient2->id,
        ]);

        Sanctum::actingAs($patient1);

        $response = $this->getJson('/api/appointments/my');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    /** @test */
    public function doctor_can_view_their_appointments()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        Appointment::factory()->count(2)->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->getJson('/api/appointments/doctor');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    /** @test */
    public function non_doctor_cannot_view_doctor_appointments()
    {
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($patient);

        $response = $this->getJson('/api/appointments/doctor');

        $response->assertStatus(403);
    }

    /** @test */
    public function appointments_are_ordered_by_datetime_desc()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $oldAppointment = Appointment::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'datetime' => now()->addDays(1),
        ]);

        $newAppointment = Appointment::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'datetime' => now()->addDays(3),
        ]);

        Sanctum::actingAs($doctor);

        $response = $this->getJson('/api/appointments/doctor');

        $appointments = $response->json();
        $this->assertEquals($newAppointment->id, $appointments[0]['id']);
    }
}