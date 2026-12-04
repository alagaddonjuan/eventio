<?php

namespace Tests\Feature;

use App\Models\CustomQuestion;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\StagingEventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent(User $user, array $overrides = []): Event
    {
        return Event::create(array_merge([
            'user_id' => $user->id,
            'title' => 'Tech Summit Lagos',
            'category' => 'Tech & Startups',
            'description' => 'Annual technology gathering.',
            'venue_name' => 'Landmark Centre',
            'latitude' => 6.4281,
            'longitude' => 3.4219,
            'event_date' => now()->addDays(10)->setTime(18, 0, 0),
            'timezone' => 'Africa/Lagos',
            'theme_color' => '#0ea5e9',
            'payment_status' => 'paid',
            'currency' => 'NGN',
            'tracking_access_token' => Str::random(32),
            'manual_directions' => 'Gate 2 entrance',
            'banner_image' => 'banners/sample.jpg',
            'is_suspended' => false,
            'is_featured' => false,
            'allow_waitlist' => true,
        ], $overrides));
    }

    public function test_events_index_returns_expected_schema_and_excludes_suspended_and_past_events(): void
    {
        $host = User::factory()->create(['name' => 'Ada Host']);

        $active = $this->makeEvent($host, [
            'title' => 'Featured Concert',
            'category' => 'Music & Concerts',
            'is_featured' => true,
            'page_views' => 75,
        ]);

        Ticket::create([
            'event_id' => $active->id,
            'name' => 'Early Bird',
            'type' => 'paid',
            'price' => 5000,
            'capacity' => 100,
        ]);

        Ticket::create([
            'event_id' => $active->id,
            'name' => 'VIP',
            'type' => 'paid',
            'price' => 25000,
            'capacity' => 20,
        ]);

        // Suspended event should be excluded
        $this->makeEvent($host, [
            'title' => 'Suspended Event',
            'is_suspended' => true,
        ]);

        // Past event should be excluded by default
        $this->makeEvent($host, [
            'title' => 'Past Event',
            'event_date' => now()->subDays(2),
        ]);

        $response = $this->getJson('/api/events');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $active->id)
            ->assertJsonPath('data.0.title', 'Featured Concert')
            ->assertJsonPath('data.0.category', 'Music & Concerts')
            ->assertJsonPath('data.0.timezone', 'Africa/Lagos')
            ->assertJsonPath('data.0.venue', 'Landmark Centre')
            ->assertJsonPath('data.0.location.venue', 'Landmark Centre')
            ->assertJsonPath('data.0.location.directions', 'Gate 2 entrance')
            ->assertJsonPath('data.0.description', 'Annual technology gathering.')
            ->assertJsonPath('data.0.lowest_ticket_price', 5000)
            ->assertJsonPath('data.0.currency', 'NGN')
            ->assertJsonPath('data.0.currency_symbol', '₦')
            ->assertJsonPath('data.0.ticket_name', 'Early Bird')
            ->assertJsonPath('data.0.ticket_type', 'paid')
            ->assertJsonPath('data.0.status', 'available')
            ->assertJsonPath('data.0.availability.total_capacity', 120)
            ->assertJsonPath('data.0.availability.remaining', 120)
            ->assertJsonPath('data.0.availability.is_sold_out', false)
            ->assertJsonPath('data.0.rsvp_url', route('guest.rsvp', $active->tracking_access_token))
            ->assertJsonPath('data.0.is_featured', true)
            ->assertJsonPath('data.0.is_trending', true)
            ->assertJsonPath('data.0.host.name', 'Ada Host');

        $payload = $response->json('data.0');
        $this->assertStringContainsString('+01:00', $payload['event_date']);
        $this->assertStringContainsString('/storage/banners/sample.jpg', $payload['banner_url']);
    }

    public function test_events_index_computes_selling_fast_and_sold_out_and_lowest_available_price(): void
    {
        $host = User::factory()->create();

        $event = $this->makeEvent($host, ['title' => 'Limited Gala']);

        $regular = Ticket::create([
            'event_id' => $event->id,
            'name' => 'Regular',
            'type' => 'paid',
            'price' => 3000,
            'capacity' => 2,
        ]);

        $vip = Ticket::create([
            'event_id' => $event->id,
            'name' => 'VIP',
            'type' => 'paid',
            'price' => 10000,
            'capacity' => 8,
        ]);

        // Fill Regular (2/2) and 7/8 VIP -> 9/10 sold (10% remaining -> selling_fast, lowest available = VIP 10000)
        for ($i = 0; $i < 2; $i++) {
            Guest::create([
                'event_id' => $event->id,
                'ticket_id' => $regular->id,
                'name' => "Reg {$i}",
                'email' => "reg{$i}@example.com",
                'rsvp_status' => 'attending',
                'unique_token' => Str::random(40),
                'check_in_status' => 'pending',
            ]);
        }

        for ($i = 0; $i < 7; $i++) {
            Guest::create([
                'event_id' => $event->id,
                'ticket_id' => $vip->id,
                'name' => "VIP {$i}",
                'email' => "vip{$i}@example.com",
                'rsvp_status' => 'attending',
                'unique_token' => Str::random(40),
                'check_in_status' => 'pending',
            ]);
        }

        $sellingFastResponse = $this->getJson('/api/events');
        $sellingFastResponse->assertOk()
            ->assertJsonPath('data.0.status', 'selling_fast')
            ->assertJsonPath('data.0.availability.remaining', 1)
            ->assertJsonPath('data.0.lowest_ticket_price', 10000)
            ->assertJsonPath('data.0.ticket_name', 'VIP');

        // Sell last VIP ticket -> completely sold out
        Guest::create([
            'event_id' => $event->id,
            'ticket_id' => $vip->id,
            'name' => 'VIP Last',
            'email' => 'viplast@example.com',
            'rsvp_status' => 'attending',
            'unique_token' => Str::random(40),
            'check_in_status' => 'pending',
        ]);

        $soldOutResponse = $this->getJson('/api/events');
        $soldOutResponse->assertOk()
            ->assertJsonPath('data.0.status', 'sold_out')
            ->assertJsonPath('data.0.availability.is_sold_out', true)
            ->assertJsonPath('data.0.availability.remaining', 0)
            ->assertJsonPath('data.0.lowest_ticket_price', null)
            ->assertJsonPath('data.0.starting_price', 3000);
    }

    public function test_events_index_supports_filters_and_categories_endpoint(): void
    {
        $host = User::factory()->create();

        $conf = $this->makeEvent($host, [
            'title' => 'DevConf',
            'category' => 'Conference',
            'is_featured' => true,
        ]);
        Ticket::create([
            'event_id' => $conf->id,
            'name' => 'Free Pass',
            'type' => 'free',
            'price' => 0,
        ]);

        $party = $this->makeEvent($host, [
            'title' => 'Rooftop Mixer',
            'category' => 'Party & Nightlife',
            'is_featured' => false,
        ]);
        Ticket::create([
            'event_id' => $party->id,
            'name' => 'Entry',
            'type' => 'paid',
            'price' => 15000,
        ]);

        $this->getJson('/api/events?category=Conference')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'DevConf');

        $this->getJson('/api/events?featured=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'DevConf');

        $this->getJson('/api/events?type=paid')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Rooftop Mixer');

        $this->getJson('/api/events?search=Rooftop')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Rooftop Mixer');

        $this->getJson('/api/events/categories')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.active', ['Conference', 'Party & Nightlife']);
    }

    public function test_event_detail_endpoint_by_token_and_id_tracks_views_and_returns_404_when_suspended(): void
    {
        $host = User::factory()->create();

        $event = $this->makeEvent($host, [
            'title' => 'Detail Event',
            'page_views' => 5,
        ]);

        CustomQuestion::create([
            'event_id' => $event->id,
            'question_text' => 'T-Shirt Size',
            'question_type' => 'select',
            'options' => ['S', 'M', 'L'],
            'is_required' => true,
        ]);

        $this->getJson("/api/events/{$event->tracking_access_token}")
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.title', 'Detail Event')
            ->assertJsonPath('data.page_views', 6)
            ->assertJsonPath('data.custom_questions.0.question_text', 'T-Shirt Size');

        // Lookup by numeric ID with no_track=1
        $this->getJson("/api/events/{$event->id}?no_track=1")
            ->assertOk()
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.page_views', 6);

        $suspended = $this->makeEvent($host, ['is_suspended' => true]);
        $this->getJson("/api/events/{$suspended->tracking_access_token}")
            ->assertNotFound();
    }

    public function test_admin_can_toggle_featured_status_on_event(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $host = User::factory()->create(['is_admin' => false]);
        $event = $this->makeEvent($host, ['is_featured' => false]);

        $this->actingAs($host)
            ->post("/admin/events/{$event->id}/feature")
            ->assertForbidden();

        $this->actingAs($admin)
            ->post("/admin/events/{$event->id}/feature")
            ->assertRedirect();

        $this->assertTrue($event->fresh()->is_featured);
    }

    public function test_uncategorized_events_fallback_to_other_and_match_other_filter(): void
    {
        $host = User::factory()->create();

        $uncategorized = $this->makeEvent($host, [
            'title' => 'Uncategorized Gathering',
            'category' => null,
        ]);

        $explicitOther = $this->makeEvent($host, [
            'title' => 'Explicit Other Event',
            'category' => 'Other',
        ]);

        $this->getJson('/api/events/categories')
            ->assertOk()
            ->assertJsonPath('data.active', ['Other']);

        $this->getJson('/api/events?category=Other')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.category', 'Other')
            ->assertJsonPath('data.1.category', 'Other');
    }

    public function test_staging_event_seeder_is_idempotent_and_populates_trending_featured_and_categories(): void
    {
        $this->seed(StagingEventSeeder::class);
        $this->seed(StagingEventSeeder::class);

        $this->assertDatabaseCount('events', 10);

        $this->getJson('/api/events?trending=1&per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data');

        $this->getJson('/api/events?featured=1')
            ->assertOk()
            ->assertJsonPath('meta.total', 5);

        $categoriesResponse = $this->getJson('/api/events/categories')->assertOk();
        $this->assertCount(count(Event::CATEGORIES), $categoriesResponse->json('data.active'));

        $techResponse = $this->getJson('/api/events?category=Tech+%26+Startups')->assertOk();
        $this->assertStringContainsString('/images/staging/tech.svg', $techResponse->json('data.0.banner_url'));
    }
}
