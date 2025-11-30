<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function all_api_routes_require_authentication()
    {
        $routes = [
            'GET' => ['/api/prescriptions', '/api/notifications', '/api/appointments/my'],
            'POST' => ['/api/prescriptions', '/api/appointments'],
        ];

        foreach ($routes as $method => $paths) {
            foreach ($paths as $path) {
                $response = $this->json($method, $path);
                $response->assertStatus(401);
            }
        }
    }

    /** @test */
    public function doctor_routes_require_doctor_role()
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $anotherPatient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($patient);

        $response = $this->postJson('/api/prescriptions', [
            'patient_id' => $anotherPatient->id,
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function pharmacist_routes_require_pharmacist_role()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $prescription = \App\Models\Prescription::factory()->create();

        Sanctum::actingAs($doctor);

        $response = $this->postJson("/api/prescriptions/{$prescription->id}/items", [
            'items' => [],
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function patient_routes_require_patient_role()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $anotherDoctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $response = $this->postJson('/api/appointments', [
            'doctor_id' => $anotherDoctor->id,
            'datetime' => now()->addDays(1)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_routes_require_admin_role()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $response = $this->getJson('/api/admin/users');

        $response->assertStatus(403);
    }

    /** @test */
    public function users_cannot_access_other_users_resources()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $notification = \App\Models\Notification::factory()->create([
            'user_id' => $user1->id,
        ]);

        Sanctum::actingAs($user2);

        $response = $this->patchJson("/api/notifications/{$notification->id}/read");

        $response->assertStatus(403);
    }

    /** @test */
    public function doctors_cannot_modify_other_doctors_prescriptions()
    {
        $doctor1 = User::factory()->create(['role' => 'doctor']);
        $doctor2 = User::factory()->create(['role' => 'doctor']);
        $patient = User::factory()->create(['role' => 'patient']);

        $prescription = \App\Models\Prescription::factory()->create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient->id,
        ]);

        Sanctum::actingAs($doctor2);

        $response = $this->putJson("/api/prescriptions/{$prescription->id}", [
            'status' => 'completed',
        ]);

        $response->assertStatus(403);
    }
}
