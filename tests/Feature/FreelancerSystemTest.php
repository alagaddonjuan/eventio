<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Event;
use App\Models\FreelancerEarning;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use App\Models\VendorCategory;
use App\Models\VendorProfile;
use App\Services\RsvpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FreelancerSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_freelancer_room_generates_scout_code_and_tracks_referral_link(): void
    {
        $freelancer = User::factory()->create();

        $this->actingAs($freelancer)
            ->get('/freelancer')
            ->assertOk()
            ->assertSee('Freelancer & Scout Room');

        $freelancer->refresh();
        $this->assertNotNull($freelancer->scout_code);
        $this->assertStringStartsWith('EVT-', $freelancer->scout_code);

        // Guest visiting scout link gets redirected to register with scout_code in session
        auth()->logout();
        $this->get("/scout/{$freelancer->scout_code}")
            ->assertRedirect('/register')
            ->assertSessionHas('scout_code', $freelancer->scout_code);
    }

    public function test_freelancer_can_submit_vendor_and_admin_can_approve_for_bonus_and_owner_can_claim(): void
    {
        Storage::fake('public');

        $freelancer = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $realVendorOwner = User::factory()->create();
        $category = VendorCategory::create(['name' => 'Catering', 'slug' => 'catering', 'icon' => 'cake']);

        // Missing required fields should fail validation
        $this->actingAs($freelancer)
            ->post('/freelancer/vendors', [
                'business_name' => 'Incomplete Vendor',
            ])
            ->assertSessionHasErrors(['vendor_category_id', 'location', 'base_price', 'contact_phone', 'contact_email', 'website_or_social', 'description', 'cover_image']);

        // Submit full vendor details
        $this->actingAs($freelancer)
            ->post('/freelancer/vendors', [
                'business_name' => 'Royal Taste Catering',
                'vendor_category_id' => $category->id,
                'location' => 'Ikeja, Lagos',
                'base_price' => 50000,
                'contact_phone' => '+2348011112222',
                'contact_email' => 'contact@royaltaste.ng',
                'website_or_social' => 'https://instagram.com/royaltaste',
                'description' => 'Full-service corporate and wedding catering across Lagos with buffet and plated menus.',
                'cover_image' => UploadedFile::fake()->image('catering.jpg'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $vendor = VendorProfile::firstOrFail();
        $this->assertFalse($vendor->is_verified);
        $this->assertSame('pending_review', $vendor->onboarding_status);
        $this->assertSame($freelancer->id, $vendor->submitted_by_freelancer_id);
        $this->assertStringStartsWith('PRF-VND-', $vendor->proof_code);

        // Hidden from public marketplace until approved
        $this->actingAs($realVendorOwner)
            ->get('/marketplace')
            ->assertOk()
            ->assertDontSee('Royal Taste Catering');

        // Duplicate phone/email is blocked
        $this->actingAs($freelancer)
            ->post('/freelancer/vendors', [
                'business_name' => 'Duplicate Catering',
                'vendor_category_id' => $category->id,
                'location' => 'Lekki, Lagos',
                'base_price' => 30000,
                'contact_phone' => '+2348011112222',
                'contact_email' => 'other@royaltaste.ng',
                'website_or_social' => 'https://instagram.com/dup',
                'description' => 'Attempted duplicate submission with the same phone number for testing.',
                'cover_image' => UploadedFile::fake()->image('dup.jpg'),
            ])
            ->assertSessionHasErrors('contact_email');

        // Non-admin cannot approve
        $this->actingAs($freelancer)
            ->post("/admin/freelancers/vendors/{$vendor->id}/approve")
            ->assertForbidden();

        // Admin approves vendor -> becomes verified & credits default ₦300 bonus once
        $this->actingAs($admin)
            ->post("/admin/freelancers/vendors/{$vendor->id}/approve")
            ->assertRedirect();

        $this->actingAs($admin)
            ->post("/admin/freelancers/vendors/{$vendor->id}/approve")
            ->assertRedirect();

        $vendor->refresh();
        $this->assertTrue($vendor->is_verified);
        $this->assertSame('approved', $vendor->onboarding_status);
        $this->assertEquals(300.00, $freelancer->fresh()->availableBalance());
        $this->assertDatabaseCount('freelancer_earnings', 1);

        // Now visible on marketplace
        $this->actingAs($realVendorOwner)
            ->get('/marketplace')
            ->assertOk()
            ->assertSee('Royal Taste Catering');

        // Real business owner claims vendor -> ownership moves, freelancer attribution stays
        $this->actingAs($realVendorOwner)
            ->post("/claim/vendor/{$vendor->claim_token}")
            ->assertRedirect('/marketplace/vendor/profile');

        $vendor->refresh();
        $this->assertSame($realVendorOwner->id, $vendor->user_id);
        $this->assertSame($freelancer->id, $vendor->submitted_by_freelancer_id);
        $this->assertNotNull($vendor->claimed_at);
    }

    public function test_paid_event_unlocks_milestone_bonus_and_ticket_commission_without_reducing_host_payout(): void
    {
        Mail::fake();

        $freelancer = User::factory()->create(['email' => 'scout@eventio.website']);
        $realOrganizer = User::factory()->create(['email' => 'organizer@eventio.website']);

        // 1. Free Event -> ₦0 upfront
        $this->actingAs($freelancer)
            ->post('/freelancer/events', [
                'title' => 'Free Community Meetup',
                'category' => 'Networking',
                'description' => 'Open community gathering for founders and creators in Lagos.',
                'venue_name' => 'Yaba Hub',
                'latitude' => 6.5095,
                'longitude' => 3.3711,
                'event_date' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'ticket_mode' => 'free',
                'ticket_name' => 'Free Pass',
            ])
            ->assertRedirect();

        $this->assertEquals(0.0, $freelancer->fresh()->availableBalance());

        // 2. Paid Event -> ₦0 before first sale
        $this->actingAs($freelancer)
            ->post('/freelancer/events', [
                'title' => 'Lagos Concert Live',
                'category' => 'Music & Concerts',
                'description' => 'Live concert with top headliners, VIP tables, and stage production.',
                'venue_name' => 'Eko Hotel',
                'latitude' => 6.4253,
                'longitude' => 3.4106,
                'event_date' => now()->addDays(10)->format('Y-m-d\TH:i'),
                'organizer_email' => 'organizer@eventio.website',
                'ticket_mode' => 'paid',
                'ticket_name' => 'VIP Pass',
                'ticket_price' => 5000,
                'ticket_capacity' => 100,
            ])
            ->assertRedirect();

        $paidEvent = Event::where('title', 'Lagos Concert Live')->firstOrFail();
        $ticket = $paidEvent->tickets()->firstOrFail();
        $this->assertStringStartsWith('PRF-EVT-', $paidEvent->proof_code);
        $this->assertEquals(0.0, $freelancer->fresh()->availableBalance());

        // Real organizer claims event
        $this->actingAs($realOrganizer)
            ->post("/claim/event/{$paidEvent->claim_token}")
            ->assertRedirect("/events/{$paidEvent->id}/command-center");

        $paidEvent->refresh();
        $this->assertSame($realOrganizer->id, $paidEvent->user_id);
        $this->assertSame($freelancer->id, $paidEvent->submitted_by_freelancer_id);

        $rsvpService = app(RsvpService::class);

        // Anti-self-farm: freelancer buying with own email does NOT unlock setup bonus
        $rsvpService->processSuccessfulPayment('REF-SELF-1', [
            'ticket_id' => $ticket->id,
            'quantity' => 1,
            'names' => ['Scout Self'],
            'emails' => ['scout@eventio.website'],
            'rsvp_status' => 'attending',
        ], $paidEvent->tracking_access_token);

        $this->assertDatabaseMissing('freelancer_earnings', [
            'event_id' => $paidEvent->id,
            'source_type' => 'paid_event_bonus',
        ]);

        // Real attendee buys 1 ticket (₦5,000; 5% fee = ₦250; host_payout = ₦4,750)
        $rsvpService->processSuccessfulPayment('REF-REAL-1', [
            'ticket_id' => $ticket->id,
            'quantity' => 1,
            'names' => ['Real Attendee'],
            'emails' => ['buyer1@example.com'],
            'rsvp_status' => 'attending',
        ], $paidEvent->tracking_access_token);

        // Host payout on real sale is still ₦4,750 (not reduced by freelancer commission)
        $realPayment = Payment::where('reference', 'REF-REAL-1-0')->firstOrFail();
        $this->assertEquals(4750.00, (float) $realPayment->host_payout);
        $this->assertEquals(75.00, (float) $realPayment->freelancer_commission); // 1.5% of 5000

        // Total freelancer earnings: 75 (self ticket comm) + 75 (real ticket comm) + 500 (paid event bonus) = 650
        $this->assertEquals(650.00, $freelancer->fresh()->availableBalance());

        // Second real sale grants another ₦75 commission, no duplicate ₦500 bonus
        $rsvpService->processSuccessfulPayment('REF-REAL-2', [
            'ticket_id' => $ticket->id,
            'quantity' => 1,
            'names' => ['Real Attendee 2'],
            'emails' => ['buyer2@example.com'],
            'rsvp_status' => 'attending',
        ], $paidEvent->tracking_access_token);

        $this->assertEquals(1, FreelancerEarning::where('event_id', $paidEvent->id)->where('source_type', 'paid_event_bonus')->count());
        $this->assertEquals(725.00, $freelancer->fresh()->availableBalance());
    }

    public function test_admin_can_update_reward_settings_and_scout_session_attributes_normal_events(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $scout = User::factory()->create(['scout_code' => 'EVT-SCOUT1']);
        $organizer = User::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/freelancers/settings', [
                'freelancer_vendor_bonus' => 750,
                'freelancer_paid_event_bonus' => 1200,
                'freelancer_ticket_commission_percent' => 2.5,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('settings', ['key' => 'freelancer_vendor_bonus', 'value' => '750']);

        $this->actingAs($organizer)
            ->withSession(['scout_code' => 'EVT-SCOUT1'])
            ->post('/events', [
                'title' => 'Scout Referred Gala',
                'venue_name' => 'Grand Hall',
                'latitude' => 6.45,
                'longitude' => 3.39,
                'event_date' => now()->addDays(4)->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('events', [
            'title' => 'Scout Referred Gala',
            'submitted_by_freelancer_id' => $scout->id,
        ]);
    }

    public function test_withdrawals_enforce_minimum_accumulated_amount_and_cli_password_command_works(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $freelancer = User::factory()->create();

        BankAccount::create([
            'user_id' => $freelancer->id,
            'bank_name' => 'GTBank',
            'account_number' => '0123456789',
            'account_name' => 'Scout User',
        ]);

        FreelancerEarning::create([
            'freelancer_id' => $freelancer->id,
            'source_type' => 'vendor_bonus',
            'amount' => 300,
            'status' => 'approved',
            'description' => 'Initial bonus',
        ]);

        // Blocked below default ₦2,000 minimum threshold
        $this->actingAs($freelancer)
            ->get('/withdrawals')
            ->assertOk()
            ->assertSee('Minimum Withdrawal Threshold')
            ->assertSee('2,000.00');

        $this->actingAs($freelancer)
            ->post('/withdrawals', ['amount' => 300])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('withdrawals', 0);

        // Admin raises minimum withdrawal to ₦5,000
        $this->actingAs($admin)
            ->post('/admin/freelancers/settings', [
                'freelancer_vendor_bonus' => 300,
                'freelancer_paid_event_bonus' => 500,
                'freelancer_ticket_commission_percent' => 1.5,
                'min_withdrawal_amount' => 5000,
            ])
            ->assertRedirect();

        // Add enough earnings to reach ₦5,300
        FreelancerEarning::create([
            'freelancer_id' => $freelancer->id,
            'source_type' => 'paid_event_bonus',
            'amount' => 5000,
            'status' => 'approved',
            'description' => 'Accumulated earnings',
        ]);

        // Trying ₦4,000 below ₦5,000 fails validation
        $this->actingAs($freelancer)
            ->post('/withdrawals', ['amount' => 4000])
            ->assertSessionHasErrors('amount');

        // Requesting ₦5,000 succeeds and leaves ₦300 available
        $this->actingAs($freelancer)
            ->post('/withdrawals', ['amount' => 5000])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals(300.00, $freelancer->fresh()->availableBalance());

        // CLI password reset command updates password & promotes admin
        $target = User::factory()->create([
            'email' => 'michael.a@q4iltd.com',
            'is_admin' => false,
            'email_verified_at' => null,
        ]);

        $this->artisan('user:set-password', [
            'email' => 'michael.a@q4iltd.com',
            '--password' => 'NewSecret123!',
            '--admin' => true,
        ])->assertSuccessful();

        $target->refresh();
        $this->assertTrue((bool) $target->is_admin);
        $this->assertNotNull($target->email_verified_at);
        $this->assertTrue(Hash::check('NewSecret123!', $target->password));
    }
}
