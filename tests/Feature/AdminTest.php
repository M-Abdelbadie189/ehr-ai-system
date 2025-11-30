<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_view_all_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(5)->create();

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/admin/users');

        $response->assertStatus(200)
            ->assertJsonCount(6); // admin + 5 users
    }

    /** @test */
    public function admin_can_view_user_details()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($admin);

        $response = $this->getJson("/api/admin/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'name',
                'email',
                'role',
                'created_at',
                'prescriptions_as_patient',
                'prescriptions_as_doctor',
                'appointments_as_patient',
                'appointments_as_doctor',
            ]);
    }

    /** @test */
    public function admin_can_make_user_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/users/{$user->id}/make-admin");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'User has been granted admin access',
            ]);

        $user->refresh();
        $this->assertEquals('admin', $user->role);
    }

    /** @test */
    public function admin_cannot_make_themselves_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/users/{$admin->id}/make-admin");

        $response->assertStatus(422)
            ->assertJson(['message' => 'You are already an admin']);
    }

    /** @test */
    public function admin_cannot_make_already_admin_user_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anotherAdmin = User::factory()->create(['role' => 'admin']);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/users/{$anotherAdmin->id}/make-admin");

        $response->assertStatus(422)
            ->assertJson(['message' => 'User is already an admin']);
    }

    /** @test */
    public function admin_can_remove_admin_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anotherAdmin = User::factory()->create(['role' => 'admin']);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/users/{$anotherAdmin->id}/remove-admin");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Admin role has been removed from user',
            ]);

        $anotherAdmin->refresh();
        $this->assertEquals('patient', $anotherAdmin->role);
    }

    /** @test */
    public function admin_cannot_remove_admin_from_themselves()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/users/{$admin->id}/remove-admin");

        $response->assertStatus(422)
            ->assertJson(['message' => 'You cannot remove admin role from yourself']);
    }

    /** @test */
    public function admin_cannot_remove_admin_from_non_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/users/{$patient->id}/remove-admin");

        $response->assertStatus(422)
            ->assertJson(['message' => 'User is not an admin']);
    }

    /** @test */
    public function non_admin_cannot_access_admin_routes()
    {
        $doctor = User::factory()->create(['role' => 'doctor']);

        Sanctum::actingAs($doctor);

        $response = $this->getJson('/api/admin/users');

        $response->assertStatus(403);
    }

    /** @test */
    public function patient_cannot_access_admin_routes()
    {
        $patient = User::factory()->create(['role' => 'patient']);

        Sanctum::actingAs($patient);

        $response = $this->getJson('/api/admin/users');

        $response->assertStatus(403);
    }

    /** @test */
    public function pharmacist_cannot_access_admin_routes()
    {
        $pharmacist = User::factory()->create(['role' => 'pharmacist']);

        Sanctum::actingAs($pharmacist);

        $response = $this->getJson('/api/admin/users');

        $response->assertStatus(403);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_admin_routes()
    {
        $response = $this->getJson('/api/admin/users');

        $response->assertStatus(401);
    }
}