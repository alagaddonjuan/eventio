<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VendorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'submitted_by_freelancer_id',
        'vendor_category_id',
        'business_name',
        'description',
        'location',
        'contact_phone',
        'contact_email',
        'website_or_social',
        'base_price',
        'cover_image',
        'is_verified',
        'proof_code',
        'claim_token',
        'claimed_at',
        'onboarding_status',
        'rejection_reason',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'base_price' => 'decimal:2',
        'claimed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'submitted_by_freelancer_id');
    }

    public function category()
    {
        return $this->belongsTo(VendorCategory::class, 'vendor_category_id');
    }

    public function bookings()
    {
        return $this->hasMany(VendorBooking::class);
    }

    public function earnings()
    {
        return $this->hasMany(FreelancerEarning::class);
    }

    public function coverUrl(): ?string
    {
        if (!$this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://') || str_starts_with($this->cover_image, '/')) {
            return str_starts_with($this->cover_image, '/') ? url($this->cover_image) : $this->cover_image;
        }

        return url(Storage::url($this->cover_image));
    }
}
