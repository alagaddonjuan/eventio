<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\VendorCategory;
use App\Models\VendorProfile;
use App\Services\FreelancerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FreelancerController extends Controller
{
    public function __construct(protected FreelancerService $freelancerService)
    {
    }

    /**
     * Public scout referral link handler (/scout/{code}).
     */
    public function trackScout(string $code)
    {
        $scout = User::where('scout_code', $code)
            ->where('is_suspended', false)
            ->firstOrFail();

        session(['scout_code' => $scout->scout_code]);

        if (Auth::check()) {
            return redirect()->route('dashboard')
                ->with('success', "Scout referral ({$scout->scout_code}) linked to your session.");
        }

        return redirect()->route('register')
            ->with('status', "You're signing up via Eventio Scout {$scout->name}.");
    }

    /**
     * Display the Freelancer / Scout Room.
     */
    public function index()
    {
        $user = Auth::user();
        $scoutCode = $this->freelancerService->ensureScoutCode($user);
        $settings = $this->freelancerService->getSettings();

        $vendorCategories = VendorCategory::orderBy('name')->get();
        $vendors = $user->onboardedVendors()->with('category')->latest()->get();
        $events = $user->onboardedEvents()
            ->with(['tickets', 'freelancerEarnings'])
            ->withCount('guests')
            ->latest()
            ->get();
        $earnings = $user->freelancerEarnings()->latest()->take(25)->get();

        $totalEarned = (float) $user->freelancerEarnings()->where('status', 'approved')->sum('amount');
        $availableBalance = (float) $user->availableBalance();

        return view('freelancer.index', compact(
            'user',
            'scoutCode',
            'settings',
            'vendorCategories',
            'vendors',
            'events',
            'earnings',
            'totalEarned',
            'availableBalance'
        ));
    }

    /**
     * Submit a complete Vendor Profile into the Marketplace review queue.
     */
    public function storeVendor(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'vendor_category_id' => 'required|exists:vendor_categories,id',
            'location' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:100',
            'contact_phone' => 'required|string|max:40',
            'contact_email' => 'required|email|max:255',
            'website_or_social' => 'required|string|max:255',
            'description' => 'required|string|min:40|max:3000',
            'cover_image' => 'required|image|max:5120',
        ]);

        $email = strtolower(trim($validated['contact_email']));
        $phone = trim($validated['contact_phone']);

        $duplicate = VendorProfile::where('contact_email', $email)
            ->orWhere('contact_phone', $phone)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors(['contact_email' => 'A vendor with this contact email or phone number has already been submitted.'])
                ->withInput();
        }

        $coverPath = $request->file('cover_image')->store('vendors', 'public');
        $user = Auth::user();
        $proofCode = $this->freelancerService->generateProofCode('VND');

        VendorProfile::create([
            'user_id' => $user->id,
            'submitted_by_freelancer_id' => $user->id,
            'vendor_category_id' => $validated['vendor_category_id'],
            'business_name' => $validated['business_name'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'contact_phone' => $phone,
            'contact_email' => $email,
            'website_or_social' => $validated['website_or_social'],
            'base_price' => $validated['base_price'],
            'cover_image' => $coverPath,
            'is_verified' => false,
            'proof_code' => $proofCode,
            'claim_token' => Str::random(40),
            'onboarding_status' => 'pending_review',
        ]);

        return back()->with('success', "Vendor submitted for verification! Proof Code: {$proofCode}");
    }

    /**
     * Onboard an Event (Free or Paid) with optional initial ticket tier and organizer claim link.
     */
    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string|min:20|max:5000',
            'venue_name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'event_date' => 'required|date|after:now',
            'timezone' => 'nullable|timezone|max:64',
            'currency' => 'nullable|string|max:10',
            'theme_color' => 'nullable|string|max:7',
            'manual_directions' => 'nullable|string|max:2000',
            'banner_image' => 'nullable|image|max:5120',
            'organizer_email' => 'nullable|email|max:255',
            'ticket_mode' => 'required|in:free,paid',
            'ticket_name' => 'required_if:ticket_mode,paid|nullable|string|max:255',
            'ticket_price' => 'required_if:ticket_mode,paid|nullable|numeric|min:100',
            'ticket_capacity' => 'nullable|integer|min:1',
        ]);

        $bannerPath = $request->hasFile('banner_image')
            ? $request->file('banner_image')->store('banners', 'public')
            : null;

        $user = Auth::user();
        $proofCode = $this->freelancerService->generateProofCode('EVT');

        $event = Event::create([
            'user_id' => $user->id,
            'submitted_by_freelancer_id' => $user->id,
            'organizer_email' => $validated['organizer_email'] ?? null,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'venue_name' => $validated['venue_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'event_date' => $validated['event_date'],
            'timezone' => $validated['timezone'] ?? 'Africa/Lagos',
            'theme_color' => $validated['theme_color'] ?? '#0ea5e9',
            'payment_status' => 'paid',
            'currency' => strtoupper($validated['currency'] ?? 'NGN'),
            'tracking_access_token' => Str::random(60),
            'proof_code' => $proofCode,
            'claim_token' => Str::random(40),
            'manual_directions' => $validated['manual_directions'] ?? null,
            'banner_image' => $bannerPath,
        ]);

        if ($validated['ticket_mode'] === 'paid') {
            $event->tickets()->create([
                'name' => $validated['ticket_name'] ?: 'Standard Ticket',
                'type' => 'paid',
                'price' => $validated['ticket_price'],
                'capacity' => $validated['ticket_capacity'] ?? null,
            ]);
        } elseif (!empty($validated['ticket_name'])) {
            $event->tickets()->create([
                'name' => $validated['ticket_name'],
                'type' => 'free',
                'price' => 0,
                'capacity' => $validated['ticket_capacity'] ?? null,
            ]);
        }

        app(\App\Services\AdminNotificationService::class)->notify(
            "Freelancer Event Published: {$event->title}",
            'New Freelancer Event Published',
            Auth::user()->name . ' published an event via the Freelancer Room.',
            [
                'Event' => $event->title,
                'Proof Code' => $proofCode,
                'Submitted By' => Auth::user()->name . ' (' . Auth::user()->email . ')',
                'Organizer Email' => $event->organizer_email ?: 'N/A',
                'Ticket Mode' => ucfirst($validated['ticket_mode']),
            ],
            route('admin.freelancers.index'),
            'Review Freelancer Submissions'
        );

        return back()->with('success', "Event published! Proof Code: {$proofCode}");
    }

    /**
     * Show claim page for a freelancer-onboarded Vendor Profile.
     */
    public function showClaimVendor(string $token)
    {
        $vendor = VendorProfile::with(['category', 'freelancer'])->where('claim_token', $token)->firstOrFail();

        return view('freelancer.claim', [
            'type' => 'vendor',
            'record' => $vendor,
            'token' => $token,
        ]);
    }

    /**
     * Claim ownership of a Vendor Profile while keeping freelancer attribution locked.
     */
    public function claimVendor(string $token)
    {
        $vendor = VendorProfile::where('claim_token', $token)->firstOrFail();

        if ($vendor->claimed_at) {
            return back()->with('error', 'This vendor profile has already been claimed.');
        }

        if ($vendor->submitted_by_freelancer_id === Auth::id()) {
            return back()->with('error', 'The actual business owner must claim this listing from their own account.');
        }

        $vendor->update([
            'user_id' => Auth::id(),
            'claimed_at' => now(),
        ]);

        return redirect()->route('marketplace.profile')
            ->with('success', "You now own the vendor profile '{$vendor->business_name}'!");
    }

    /**
     * Show claim page for a freelancer-onboarded Event.
     */
    public function showClaimEvent(string $token)
    {
        $event = Event::with(['tickets', 'freelancer'])->where('claim_token', $token)->firstOrFail();

        return view('freelancer.claim', [
            'type' => 'event',
            'record' => $event,
            'token' => $token,
        ]);
    }

    /**
     * Claim ownership of an Event while keeping freelancer attribution locked for rewards.
     */
    public function claimEvent(string $token)
    {
        $event = Event::where('claim_token', $token)->firstOrFail();

        if ($event->claimed_at) {
            return back()->with('error', 'This event has already been claimed.');
        }

        if ($event->submitted_by_freelancer_id === Auth::id()) {
            return back()->with('error', 'The actual event organizer must claim this event from their own account.');
        }

        $event->update([
            'user_id' => Auth::id(),
            'claimed_at' => now(),
        ]);

        return redirect()->route('events.command-center', $event)
            ->with('success', "You now own '{$event->title}' and can manage tickets, guests, and payouts!");
    }
}
