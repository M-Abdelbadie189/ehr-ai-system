<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_view_their_notifications()
    {
        $user = User::factory()->create();

        Notification::factory()->count(5)->create(['user_id' => $user->id, 'read_at' => null]);
        Notification::factory()->count(3)->create(['user_id' => User::factory()->create()->id, 'read_at' => null]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/notifications');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'notifications',
                'unread_count'
            ])
            ->assertJsonCount(5, 'notifications')
            ->assertJson(['unread_count' => 5]);
    }

    /** @test */
    public function notifications_are_ordered_by_created_at_desc()
    {
        $user = User::factory()->create();

        $oldNotification = Notification::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDays(2),
            'read_at' => null,
        ]);

        $newNotification = Notification::factory()->create([
            'user_id' => $user->id,
            'created_at' => now(),
            'read_at' => null,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/notifications');

        $response->assertStatus(200);
        $data = $response->json();
        $notifications = $data['notifications'];
        $this->assertEquals($newNotification->id, $notifications[0]['id']);
    }

    /** @test */
    public function user_can_view_unread_notifications_only()
    {
        $user = User::factory()->create();

        $unreadNotification = Notification::factory()->create([
            'user_id' => $user->id,
            'read_at' => null,
        ]);

        $readNotification = Notification::factory()->create([
            'user_id' => $user->id,
            'read_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/notifications');

        $response->assertStatus(200);
        $data = $response->json();
        $notifications = $data['notifications'];
        $this->assertCount(1, $notifications);
        $this->assertEquals($unreadNotification->id, $notifications[0]['id']);
    }

    /** @test */
    public function user_can_only_see_their_own_notifications()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Notification::factory()->create([
            'user_id' => $user1->id,
            'read_at' => null,
        ]);

        Notification::factory()->create([
            'user_id' => $user2->id,
            'read_at' => null,
        ]);

        Sanctum::actingAs($user1);

        $response = $this->getJson('/api/notifications');

        $response->assertStatus(200);
        $data = $response->json();
        $notifications = $data['notifications'];
        $this->assertCount(1, $notifications);
        $this->assertEquals($user1->id, $notifications[0]['id'] === 1 ? $user1->id : $user2->id);
    }

    /** @test */
    public function unauthenticated_user_cannot_view_notifications()
    {
        $response = $this->getJson('/api/notifications');

        $response->assertStatus(401);
    }

    /** @test */
    public function notification_structure_is_correct()
    {
        $user = User::factory()->create();

        Notification::factory()->create([
            'user_id' => $user->id,
            'title' => 'Test Title',
            'message' => 'Test Message',
            'type' => 'announcement',
            'read_at' => null,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/notifications');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'notifications' => [
                    '*' => [
                        'id',
                        'title',
                        'message',
                        'icon',
                        'created_at',
                    ],
                ],
                'unread_count',
            ]);
    }
}
