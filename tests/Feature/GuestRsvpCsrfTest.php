<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class GuestRsvpCsrfTest extends TestCase
{
    use RefreshDatabase;

    public function test_rsvp_and_waitlist_routes_are_exempt_from_csrf_mismatch(): void
    {
        $middleware = $this->app->make(ValidateCsrfToken::class);
        $this->assertContains('rsvp/*', $middleware->getExcludedPaths());
        $this->assertContains('waitlist/*', $middleware->getExcludedPaths());

        $reflection = new \ReflectionMethod($middleware, 'inExceptArray');
        $reflection->setAccessible(true);

        $this->assertTrue($reflection->invoke($middleware, Request::create('/rsvp/sample-token', 'POST')));
        $this->assertTrue($reflection->invoke($middleware, Request::create('/waitlist/sample-token', 'POST')));
        $this->assertFalse($reflection->invoke($middleware, Request::create('/login', 'POST')));

        $host = User::factory()->create();
        $event = Event::create([
            'user_id' => $host->id,
            'title' => 'Freedom Conference',
            'venue_name' => 'Main Auditorium',
            'latitude' => 8.4811,
            'longitude' => 4.6130,
            'event_date' => now()->addDay(),
            'payment_status' => 'paid',
            'tracking_access_token' => Str::random(32),
        ]);

        config(['services.recaptcha.site_key' => null]);

        $response = $this->post("/rsvp/{$event->tracking_access_token}", [
            'quantity' => 1,
            'names' => ['Grace Attendee'],
            'emails' => ['grace@example.com'],
            'rsvp_status' => 'attending',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('guests', [
            'event_id' => $event->id,
            'email' => 'grace@example.com',
            'rsvp_status' => 'attending',
        ]);
    }

    public function test_expired_csrf_token_redirects_back_with_friendly_message_for_web_requests(): void
    {
        Route::middleware('web')->post('/_test-419', function () {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $webResponse = $this->from('/login')->post('/_test-419', [
            'email' => 'host@example.com',
            'password' => 'secret123',
        ]);

        $webResponse->assertRedirect('/login')
            ->assertSessionHas('error')
            ->assertSessionHasInput('email', 'host@example.com')
            ->assertSessionMissing('_old_input.password');

        $jsonResponse = $this->postJson('/_test-419', ['email' => 'host@example.com']);
        $jsonResponse->assertStatus(419);
    }
}
