<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Event;

class EventControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_user_can_view_event_dashboard()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    public function test_user_can_create_event()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/events', [
            'title' => 'Test Event',
            'category' => 'Conference',
            'description' => 'An awesome conference.',
            'event_date' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'timezone' => 'Africa/Lagos',
            'currency' => 'USD',
            'venue_name' => 'Test Venue',
            'latitude' => '10.0',
            'longitude' => '20.0',
            'payment_status' => 'free',
            'privacy_type' => 'public',
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'title' => 'Test Event',
            'category' => 'Conference',
            'description' => 'An awesome conference.',
            'timezone' => 'Africa/Lagos',
            'currency' => 'USD',
            'venue_name' => 'Test Venue',
        ]);
    }

    public function test_user_can_update_event_and_public_views_render()
    {
        $user = User::factory()->create();

        $event = Event::create([
            'user_id' => $user->id,
            'title' => 'Initial Event',
            'category' => 'Conference',
            'description' => 'Initial description',
            'venue_name' => 'Main Hall',
            'latitude' => 6.5,
            'longitude' => 3.3,
            'event_date' => now()->addDays(5),
            'timezone' => 'Africa/Lagos',
            'currency' => 'NGN',
            'tracking_access_token' => \Illuminate\Support\Str::random(32),
            'payment_status' => 'paid',
        ]);

        $this->actingAs($user)->get("/events/{$event->id}/edit")->assertOk();

        $this->actingAs($user)->put("/events/{$event->id}", [
            'title' => 'Updated Event',
            'category' => 'Tech & Startups',
            'description' => 'Updated description',
            'venue_name' => 'Main Hall',
            'latitude' => '6.5',
            'longitude' => '3.3',
            'event_date' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'timezone' => 'UTC',
            'currency' => 'GBP',
        ])->assertRedirect();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Event',
            'category' => 'Tech & Startups',
            'timezone' => 'UTC',
            'currency' => 'GBP',
        ]);

        $this->get('/')->assertOk()->assertSee('Updated Event');
        $this->get('/discover?category=Tech+%26+Startups')->assertOk()->assertSee('Updated Event');
        $this->get("/rsvp/{$event->tracking_access_token}")->assertOk()->assertSee('Updated Event');
    }
}
