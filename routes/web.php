<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\RealtimeAuthController;
use App\Http\Controllers\ProfileController;

Route::get('/discover', [\App\Http\Controllers\EventDiscoveryController::class, 'index'])->name('discovery.index');

Route::get('/', function () {
    $upcomingEvents = \App\Models\Event::with(['tickets', 'guests'])
        ->where('is_suspended', false)
        ->where('tracking_access_token', 'not like', 'stg-%')
        ->where('event_date', '>=', now())
        ->orderBy('event_date', 'asc')
        ->take(6) // Show top 6 upcoming events
        ->get();

    $platformFeeSetting = \App\Models\Setting::where('key', 'platform_fee_percent')->first();
    $platformFeePercent = $platformFeeSetting ? (float) $platformFeeSetting->value : 5.0;

    return view('welcome', compact('upcomingEvents', 'platformFeePercent'));
})->name('home');

Route::get('/dashboard', [EventController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Legal Routes
Route::get('/terms', function () {
    return view('legal.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('legal.privacy');
})->name('privacy');

Route::get('/changelog', [\App\Http\Controllers\ChangelogController::class, 'index'])->name('changelog');

// Google Socialite Routes
Route::get('/auth/google', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

// Node.js authentication endpoint (needs CSRF exception)
Route::post('/api/realtime/verify', [RealtimeAuthController::class, 'verify']);

// Host dashboard routes (requires login and verified email)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::get('/events/{event}/command-center', [EventController::class, 'commandCenter'])->name('events.command-center');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::put('/events/{event}/registration', [App\Http\Controllers\EventRegistrationController::class, 'update'])->name('events.registration.update');
    Route::post('/events/{event}/team', [App\Http\Controllers\EventTeamController::class, 'invite'])->name('events.team.invite');
    Route::delete('/events/{event}/team/{cohost}', [App\Http\Controllers\EventTeamController::class, 'remove'])->name('events.team.remove');

    // Livestream Routes
    Route::post('/events/{event}/start-stream', [EventController::class, 'startStream'])->name('events.start-stream');
    Route::post('/events/{event}/end-stream', [EventController::class, 'endStream'])->name('events.end-stream');
    Route::post('/events/{event}/blast', [EventController::class, 'sendBlast'])->name('events.blast');

    // Ticket Routes
    Route::get('/events/{event}/tickets', [\App\Http\Controllers\TicketController::class, 'index'])->name('tickets.index');
    Route::post('/events/{event}/tickets', [\App\Http\Controllers\TicketController::class, 'store'])->name('tickets.store');
    Route::delete('/events/{event}/tickets/{ticket}', [\App\Http\Controllers\TicketController::class, 'destroy'])->name('tickets.destroy');

    // Promo Code Routes
    Route::post('/events/{event}/promo-codes', [\App\Http\Controllers\PromoCodeController::class, 'store'])->name('promo-codes.store');
    Route::delete('/events/{event}/promo-codes/{promoCode}', [\App\Http\Controllers\PromoCodeController::class, 'destroy'])->name('promo-codes.destroy');

    // Support Ticket Routes (Host)
    Route::get('/events/{event}/support', [\App\Http\Controllers\SupportController::class, 'hostIndex'])->name('support.index');
    Route::post('/events/support/{ticketId}/reply', [\App\Http\Controllers\SupportController::class, 'storeMessage'])->name('support.reply');
    Route::post('/events/support/{ticketId}/close', [\App\Http\Controllers\SupportController::class, 'closeTicket'])->name('support.close');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/bank', [ProfileController::class, 'updateBank'])->name('profile.bank');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Host Withdrawals
    Route::get('/withdrawals', [\App\Http\Controllers\WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals', [\App\Http\Controllers\WithdrawalController::class, 'store'])->name('withdrawals.store');

    // Marketplace
    Route::get('/marketplace', [\App\Http\Controllers\MarketplaceController::class, 'index'])->name('marketplace.index');
    Route::get('/marketplace/{vendorProfile}', [\App\Http\Controllers\MarketplaceController::class, 'show'])->name('marketplace.show');
    Route::post('/marketplace/{vendorProfile}/book', [\App\Http\Controllers\MarketplaceController::class, 'book'])->name('marketplace.book');
    Route::get('/marketplace/vendor/profile', [\App\Http\Controllers\MarketplaceController::class, 'myProfile'])->name('marketplace.profile');
    Route::post('/marketplace/vendor/profile', [\App\Http\Controllers\MarketplaceController::class, 'updateProfile'])->name('marketplace.update-profile');
    // Affiliate Program (Host)
    Route::get('/events/{event}/affiliate', [\App\Http\Controllers\AffiliateController::class, 'manage'])->name('affiliates.manage');
    Route::post('/events/{event}/affiliate', [\App\Http\Controllers\AffiliateController::class, 'update'])->name('affiliates.update');

    // Promoter Dashboard
    Route::get('/promoter', [\App\Http\Controllers\PromoterController::class, 'index'])->name('promoter.dashboard');
    Route::post('/promoter/join/{event}', [\App\Http\Controllers\PromoterController::class, 'join'])->name('promoter.join');

    // Freelancer / Scout Room & Ownership Claim
    Route::get('/freelancer', [\App\Http\Controllers\FreelancerController::class, 'index'])->name('freelancer.index');
    Route::post('/freelancer/vendors', [\App\Http\Controllers\FreelancerController::class, 'storeVendor'])->name('freelancer.vendors.store');
    Route::post('/freelancer/events', [\App\Http\Controllers\FreelancerController::class, 'storeEvent'])->name('freelancer.events.store');
    Route::get('/claim/vendor/{token}', [\App\Http\Controllers\FreelancerController::class, 'showClaimVendor'])->name('claim.vendor.show');
    Route::post('/claim/vendor/{token}', [\App\Http\Controllers\FreelancerController::class, 'claimVendor'])->name('claim.vendor.store');
    Route::get('/claim/event/{token}', [\App\Http\Controllers\FreelancerController::class, 'showClaimEvent'])->name('claim.event.show');
    Route::post('/claim/event/{token}', [\App\Http\Controllers\FreelancerController::class, 'claimEvent'])->name('claim.event.store');
});

// Public Scout & Promoter Tracking Routes
Route::get('/scout/{code}', [\App\Http\Controllers\FreelancerController::class, 'trackScout'])->name('scout.track');
Route::get('/ref/{code}', [\App\Http\Controllers\PromoterController::class, 'track'])->name('promoter.track');
// Master Admin Routes
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/toggle-premium', [\App\Http\Controllers\AdminController::class, 'togglePremium'])->name('toggle-premium');
    Route::post('/update-fee', [\App\Http\Controllers\AdminController::class, 'updatePlatformFee'])->name('update-fee');
    
    // User management
    Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::post('/users/{user}/suspend', [\App\Http\Controllers\AdminController::class, 'suspendUser'])->name('users.suspend');
    Route::post('/users/{user}/impersonate', [\App\Http\Controllers\AdminController::class, 'impersonateUser'])->name('users.impersonate');
    
    // Event management
    Route::get('/events', [\App\Http\Controllers\AdminController::class, 'events'])->name('events');
    Route::delete('/events/{event}', [\App\Http\Controllers\AdminController::class, 'destroyEvent'])->name('events.destroy');
    Route::post('/events/{event}/suspend', [\App\Http\Controllers\AdminController::class, 'suspendEvent'])->name('events.suspend');
    Route::post('/events/{event}/feature', [\App\Http\Controllers\AdminController::class, 'toggleFeatured'])->name('events.feature');

    // Withdrawals
    Route::get('/withdrawals', [\App\Http\Controllers\WithdrawalController::class, 'adminIndex'])->name('withdrawals.index');
    Route::post('/withdrawals/{withdrawal}/status', [\App\Http\Controllers\WithdrawalController::class, 'updateStatus'])->name('withdrawals.update-status');

    // Transactions
    Route::get('/transactions', [\App\Http\Controllers\AdminController::class, 'transactions'])->name('transactions');

    // Freelancer / Scout Verification & Rewards
    Route::get('/freelancers', [\App\Http\Controllers\AdminController::class, 'freelancers'])->name('freelancers');
    Route::post('/freelancers/settings', [\App\Http\Controllers\AdminController::class, 'updateFreelancerSettings'])->name('freelancers.settings');
    Route::post('/freelancers/vendors/{vendorProfile}/approve', [\App\Http\Controllers\AdminController::class, 'approveVendor'])->name('freelancers.vendors.approve');
    Route::post('/freelancers/vendors/{vendorProfile}/reject', [\App\Http\Controllers\AdminController::class, 'rejectVendor'])->name('freelancers.vendors.reject');
});

// Guest portal (no login required)
Route::get('/rsvp/{event_token}', [GuestController::class, 'rsvp'])->name('guest.rsvp');
Route::post('/rsvp/{event_token}', [GuestController::class, 'storeGuest'])->name('guest.store');
Route::post('/waitlist/{event_token}', [\App\Http\Controllers\WaitlistController::class, 'store'])->name('guest.waitlist');
Route::get('/portal/{token}', [GuestController::class, 'portal'])->name('guest.portal');
Route::get('/portal/{token}/ics', [GuestController::class, 'downloadIcs'])->name('guest.ics');
Route::get('/portal/{token}/wallet', [GuestController::class, 'downloadAppleWallet'])->name('guest.wallet');
Route::get('/portal/{token}/google-wallet', [GuestController::class, 'downloadGoogleWallet'])->name('guest.google-wallet');

// Guest Support Routes
Route::get('/portal/{token}/support', [\App\Http\Controllers\SupportController::class, 'guestIndex'])->name('guest.support');
Route::post('/portal/{token}/support', [\App\Http\Controllers\SupportController::class, 'guestStoreTicket'])->name('guest.support.store');
Route::post('/portal/support/{ticketId}/reply', [\App\Http\Controllers\SupportController::class, 'storeMessage'])->name('guest.support.reply');

// Guest ticket payment flow
Route::get('/guest/payment', [\App\Http\Controllers\PaymentController::class, 'showPaymentForm'])->name('guest.payment.form');
Route::post('/guest/payment/initiate', [\App\Http\Controllers\PaymentController::class, 'initiateCharge'])->name('guest.payment.initiate');
Route::get('/guest/payment/status', [\App\Http\Controllers\PaymentController::class, 'checkStatus'])->name('guest.payment.status');
Route::get('/guest/payment/callback', [\App\Http\Controllers\PaymentController::class, 'handleCallback'])->name('guest.payment.callback');

Route::post('/api/guest/{token}/check-in', [GuestController::class, 'checkIn'])->name('guest.checkin');

// Photo Gallery API routes
Route::get('/api/events/{token}/gallery', [\App\Http\Controllers\EventMediaController::class, 'index']);
Route::post('/api/events/{token}/gallery', [\App\Http\Controllers\EventMediaController::class, 'store']);

require __DIR__.'/auth.php';
Route::get('/verify/{token}', [GuestController::class, 'verifyTicket'])->name('guest.verify');
Route::post('/verify/{token}/check-in', [GuestController::class, 'hostCheckIn'])->middleware('auth')->name('guest.verify.checkin');
