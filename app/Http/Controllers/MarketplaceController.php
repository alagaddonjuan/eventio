<?php

namespace App\Http\Controllers;

use App\Models\VendorBooking;
use App\Models\VendorCategory;
use App\Models\VendorProfile;
use App\Services\FreelancerService;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $categories = VendorCategory::all();
        $query = VendorProfile::with('category')->where('is_verified', true);

        if ($request->has('category_id') && $request->category_id) {
            $query->where('vendor_category_id', $request->category_id);
        }

        $vendors = $query->latest()->paginate(12);

        return view('marketplace.index', compact('categories', 'vendors'));
    }

    public function show(VendorProfile $vendorProfile)
    {
        $vendorProfile->load('category', 'bookings');
        $events = auth()->user()->events()->where('event_date', '>=', now())->get();
        return view('marketplace.show', compact('vendorProfile', 'events'));
    }

    public function book(Request $request, VendorProfile $vendorProfile)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'message' => 'required|string',
        ]);

        $event = auth()->user()->events()->findOrFail($request->event_id);

        VendorBooking::create([
            'event_id' => $event->id,
            'vendor_profile_id' => $vendorProfile->id,
            'status' => 'pending',
            'message' => $request->message,
        ]);

        return back()->with('success', 'Booking request sent to vendor!');
    }

    public function myProfile()
    {
        $categories = VendorCategory::all();
        $profile = VendorProfile::where('user_id', auth()->id())->first();
        $bookings = [];
        if ($profile) {
            $bookings = VendorBooking::with('event')->where('vendor_profile_id', $profile->id)->latest()->get();
        }

        return view('marketplace.profile', compact('categories', 'profile', 'bookings'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'vendor_category_id' => 'required|exists:vendor_categories,id',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:40',
            'contact_email' => 'nullable|email|max:255',
            'website_or_social' => 'nullable|string|max:255',
            'base_price' => 'nullable|numeric|min:0',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        $existing = VendorProfile::where('user_id', auth()->id())->first();
        $freelancerService = app(FreelancerService::class);
        $scout = !$existing ? $freelancerService->resolveScoutUser(auth()->id()) : null;

        $attributes = [
            'vendor_category_id' => $request->vendor_category_id,
            'business_name' => $request->business_name,
            'description' => $request->description,
            'location' => $request->location,
            'contact_phone' => $request->contact_phone,
            'contact_email' => $request->contact_email,
            'website_or_social' => $request->website_or_social,
            'base_price' => $request->base_price,
            'is_verified' => $existing ? $existing->is_verified : true,
        ];

        if ($request->hasFile('cover_image')) {
            $attributes['cover_image'] = $request->file('cover_image')->store('vendors', 'public');
        }

        if ($scout) {
            $attributes['submitted_by_freelancer_id'] = $scout->id;
            $attributes['proof_code'] = $freelancerService->generateProofCode('VND');
            $attributes['onboarding_status'] = 'pending_review';
            $attributes['is_verified'] = false;
        }

        $profile = VendorProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $attributes
        );

        return back()->with('success', 'Vendor profile updated successfully!');
    }
}
