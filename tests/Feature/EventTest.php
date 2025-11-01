<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_events_list()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        Event::factory()->count(3)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/events');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'title', 'description', 'date', 'location', 'created_by'
                    ]
                ]
            ]);
    }

    public function test_organizer_can_create_event()
    {
        $user = User::factory()->create(['role' => 'organizer']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/events', [
            'title' => 'Test Event',
            'description' => 'Test Description',
            'date' => now()->addDays(10)->format('Y-m-d H:i:s'), // FUTURE DATE
            'location' => 'Test Location'
        ]);

        $response->assertStatus(201)
            ->assertJson(['title' => 'Test Event']);
    }

    public function test_customer_cannot_create_event()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/events', [
            'title' => 'Test Event'
        ]);

        $response->assertStatus(403);
    }
}