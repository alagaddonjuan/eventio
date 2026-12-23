<?php

namespace App\Models;

use App\Notifications\VerifyEmailWithCode;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'scout_code',
        'is_suspended',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_code_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Generate a 6-digit verification code and send the verification email immediately.
     */
    public function sendEmailVerificationNotification(): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->forceFill([
            'email_verification_code' => hash('sha256', $code),
            'email_verification_code_expires_at' => now()->addMinutes(15),
        ])->save();

        $this->notify(new VerifyEmailWithCode($code));
    }

    /**
     * Get the events for the user (host).
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function bankAccount()
    {
        return $this->hasOne(BankAccount::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function availableBalance()
    {
        $totalEarned = \App\Models\Payment::whereHas('event', function($query) {
            $query->where('user_id', $this->id);
        })->where('status', 'successful')->sum('host_payout');

        $freelancerEarned = \App\Models\FreelancerEarning::where('freelancer_id', $this->id)
            ->where('status', 'approved')
            ->sum('amount');

        $totalWithdrawnOrPending = $this->withdrawals()
            ->whereIn('status', ['pending', 'approved', 'processing', 'paid'])
            ->sum('amount');

        return max(0, ($totalEarned + $freelancerEarned) - $totalWithdrawnOrPending);
    }

    public function freelancerEarnings()
    {
        return $this->hasMany(FreelancerEarning::class, 'freelancer_id');
    }

    public function onboardedVendors()
    {
        return $this->hasMany(VendorProfile::class, 'submitted_by_freelancer_id');
    }

    public function onboardedEvents()
    {
        return $this->hasMany(Event::class, 'submitted_by_freelancer_id');
    }

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class);
    }

    public function promoterLinks()
    {
        return $this->hasMany(PromoterLink::class);
    }

    public function cohostedEvents()
    {
        return $this->hasMany(EventCohost::class);
    }
}
