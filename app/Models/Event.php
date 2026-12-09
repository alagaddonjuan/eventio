<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    public const TRENDING_VIEW_THRESHOLD = 50;

    public const CATEGORIES = [
        'Conference',
        'Music & Concerts',
        'Wedding',
        'Tech & Startups',
        'Networking',
        'Party & Nightlife',
        'Workshop & Training',
        'Arts & Culture',
        'Sports & Fitness',
        'Other',
    ];

    public const CURRENCIES = [
        'NGN' => '₦',
        'USD' => '$',
        'GBP' => '£',
        'EUR' => '€',
    ];

    protected $fillable = [
        'user_id',
        'submitted_by_freelancer_id',
        'organizer_email',
        'title',
        'category',
        'description',
        'venue_name',
        'latitude',
        'longitude',
        'event_date',
        'timezone',
        'theme_color',
        'payment_status',
        'currency',
        'tracking_access_token',
        'proof_code',
        'claim_token',
        'claimed_at',
        'manual_directions',
        'stream_status',
        'mux_stream_id',
        'mux_playback_id',
        'simulcast_targets',
        'banner_image',
        'is_suspended',
        'is_featured',
        'page_views',
        'allow_waitlist',
        'auto_approve_waitlist',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'claimed_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'simulcast_targets' => 'array',
        'is_suspended' => 'boolean',
        'is_featured' => 'boolean',
        'allow_waitlist' => 'boolean',
        'auto_approve_waitlist' => 'boolean',
        'page_views' => 'integer',
    ];

    /**
     * Get the user that owns the event.
     */
    public function host()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the guests for the event.
     */
    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function eventMedia()
    {
        return $this->hasMany(EventMedia::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promoCodes()
    {
        return $this->hasMany(PromoCode::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function vendorBookings()
    {
        return $this->hasMany(VendorBooking::class);
    }

    public function affiliateProgram()
    {
        return $this->hasOne(AffiliateProgram::class);
    }

    public function promoterLinks()
    {
        return $this->hasMany(PromoterLink::class);
    }

    public function waitlists()
    {
        return $this->hasMany(Waitlist::class);
    }

    public function customQuestions()
    {
        return $this->hasMany(CustomQuestion::class);
    }

    public function cohosts()
    {
        return $this->hasMany(EventCohost::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'submitted_by_freelancer_id');
    }

    public function freelancerEarnings()
    {
        return $this->hasMany(FreelancerEarning::class);
    }

    public function canBeManagedBy($user_id)
    {
        if ($this->user_id === $user_id) {
            return true;
        }

        return $this->cohosts()->where('user_id', $user_id)->exists();
    }

    /**
     * Resolve the currency symbol for this event.
     */
    public function currencySymbol(): string
    {
        $code = strtoupper((string) ($this->currency ?: 'NGN'));

        return self::CURRENCIES[$code] ?? $code . ' ';
    }

    /**
     * Resolve the public absolute URL for the event banner image.
     */
    public function bannerUrl(): ?string
    {
        if (!$this->banner_image) {
            return null;
        }

        if (str_starts_with($this->banner_image, 'http://') || str_starts_with($this->banner_image, 'https://')) {
            return $this->banner_image;
        }

        if (str_starts_with($this->banner_image, '/')) {
            return url($this->banner_image);
        }

        return url(Storage::url($this->banner_image));
    }

    /**
     * Return event_date interpreted in the event's configured timezone.
     */
    public function zonedEventDate(): ?Carbon
    {
        if (!$this->event_date) {
            return null;
        }

        $timezone = $this->timezone ?: config('app.timezone', 'UTC');

        try {
            return Carbon::createFromFormat('Y-m-d H:i:s', $this->event_date->format('Y-m-d H:i:s'), $timezone);
        } catch (\Throwable) {
            return $this->event_date->copy();
        }
    }
}
