<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerEarning extends Model
{
    protected $fillable = [
        'freelancer_id',
        'source_type',
        'vendor_profile_id',
        'event_id',
        'payment_id',
        'amount',
        'status',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
