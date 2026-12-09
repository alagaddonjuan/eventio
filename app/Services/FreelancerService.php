<?php

namespace App\Services;

use App\Models\Event;
use App\Models\FreelancerEarning;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Support\Str;

class FreelancerService
{
    public const DEFAULT_VENDOR_BONUS = 300.00;
    public const DEFAULT_PAID_EVENT_BONUS = 500.00;
    public const DEFAULT_TICKET_COMMISSION_PERCENT = 1.50;
    public const DEFAULT_MIN_WITHDRAWAL = 2000.00;

    /**
     * Retrieve admin-configurable freelancer reward and payout settings.
     *
     * @return array{vendor_bonus: float, paid_event_bonus: float, ticket_commission_percent: float, min_withdrawal: float}
     */
    public function getSettings(): array
    {
        $keys = [
            'freelancer_vendor_bonus' => self::DEFAULT_VENDOR_BONUS,
            'freelancer_paid_event_bonus' => self::DEFAULT_PAID_EVENT_BONUS,
            'freelancer_ticket_commission_percent' => self::DEFAULT_TICKET_COMMISSION_PERCENT,
            'min_withdrawal_amount' => self::DEFAULT_MIN_WITHDRAWAL,
        ];

        $stored = Setting::whereIn('key', array_keys($keys))->pluck('value', 'key');

        return [
            'vendor_bonus' => (float) ($stored['freelancer_vendor_bonus'] ?? $keys['freelancer_vendor_bonus']),
            'paid_event_bonus' => (float) ($stored['freelancer_paid_event_bonus'] ?? $keys['freelancer_paid_event_bonus']),
            'ticket_commission_percent' => (float) ($stored['freelancer_ticket_commission_percent'] ?? $keys['freelancer_ticket_commission_percent']),
            'min_withdrawal' => max(100.0, (float) ($stored['min_withdrawal_amount'] ?? $keys['min_withdrawal_amount'])),
        ];
    }

    public function getMinWithdrawalAmount(): float
    {
        return $this->getSettings()['min_withdrawal'];
    }

    /**
     * Ensure the user has a unique Scout / Freelancer attribution code.
     */
    public function ensureScoutCode(User $user): string
    {
        if ($user->scout_code) {
            return $user->scout_code;
        }

        do {
            $code = 'EVT-' . strtoupper(Str::random(6));
        } while (User::where('scout_code', $code)->exists());

        $user->update(['scout_code' => $code]);

        return $code;
    }

    /**
     * Generate a unique proof code for freelancer submissions (used on Eventio & SocialRaba).
     */
    public function generateProofCode(string $type = 'GEN'): string
    {
        $prefix = 'PRF-' . strtoupper($type) . '-';

        do {
            $code = $prefix . strtoupper(Str::random(6));
        } while (
            VendorProfile::where('proof_code', $code)->exists() ||
            Event::where('proof_code', $code)->exists()
        );

        return $code;
    }

    /**
     * Resolve an active scout from the current session, excluding self-referral.
     */
    public function resolveScoutUser(?int $excludeUserId = null): ?User
    {
        $code = session('scout_code');
        if (!$code) {
            return null;
        }

        $scout = User::where('scout_code', $code)->first();
        if (!$scout || $scout->is_suspended) {
            return null;
        }

        if ($excludeUserId !== null && $scout->id === $excludeUserId) {
            return null;
        }

        return $scout;
    }

    /**
     * Credit freelancer ticket commission (from Eventio's platform fee) and unlock
     * the paid event milestone bonus once the event records real paid ticket sales.
     */
    public function recordPaidTicketRewards(Event $event, Payment $payment, string $buyerEmail = ''): void
    {
        if (!$event->submitted_by_freelancer_id || (float) $payment->amount <= 0 || $payment->status !== 'successful') {
            return;
        }

        $freelancer = User::find($event->submitted_by_freelancer_id);
        if (!$freelancer || $freelancer->is_suspended) {
            return;
        }

        $settings = $this->getSettings();

        // 1. Ticket commission (taken from Eventio's platform fee, never deducted from host payout)
        $commissionPct = max(0.0, $settings['ticket_commission_percent']);
        $rawCommission = round((float) $payment->amount * ($commissionPct / 100), 2);
        $commissionAmount = min($rawCommission, max(0.0, (float) $payment->platform_fee));

        $alreadyCommissioned = FreelancerEarning::where('payment_id', $payment->id)
            ->where('source_type', 'ticket_commission')
            ->exists();

        if ($commissionAmount > 0 && !$alreadyCommissioned) {
            $payment->update([
                'freelancer_id' => $freelancer->id,
                'freelancer_commission' => $commissionAmount,
            ]);

            FreelancerEarning::create([
                'freelancer_id' => $freelancer->id,
                'source_type' => 'ticket_commission',
                'event_id' => $event->id,
                'payment_id' => $payment->id,
                'amount' => $commissionAmount,
                'status' => 'approved',
                'description' => "Ticket commission ({$commissionPct}%) on {$event->title}",
            ]);
        }

        // 2. One-time Paid Event setup bonus (unlocks on first real paid sales >= bonus)
        $bonusAmount = max(0.0, $settings['paid_event_bonus']);
        $isSelfPurchase = $buyerEmail !== '' && strtolower(trim($buyerEmail)) === strtolower(trim((string) $freelancer->email));

        if ($bonusAmount > 0 && !$isSelfPurchase) {
            $bonusAlreadyAwarded = FreelancerEarning::where('event_id', $event->id)
                ->where('source_type', 'paid_event_bonus')
                ->exists();

            if (!$bonusAlreadyAwarded) {
                $totalPaidSales = (float) Payment::where('event_id', $event->id)
                    ->where('status', 'successful')
                    ->sum('amount');

                if ($totalPaidSales >= $bonusAmount) {
                    FreelancerEarning::create([
                        'freelancer_id' => $freelancer->id,
                        'source_type' => 'paid_event_bonus',
                        'event_id' => $event->id,
                        'payment_id' => $payment->id,
                        'amount' => $bonusAmount,
                        'status' => 'approved',
                        'description' => "Paid event milestone bonus for {$event->title}",
                    ]);
                }
            }
        }
    }

    /**
     * Award the one-time vendor verification bonus when Admin approves a freelancer-submitted vendor.
     */
    public function awardVendorBonus(VendorProfile $vendor): ?FreelancerEarning
    {
        if (!$vendor->submitted_by_freelancer_id) {
            return null;
        }

        $existing = FreelancerEarning::where('vendor_profile_id', $vendor->id)
            ->where('source_type', 'vendor_bonus')
            ->first();

        if ($existing) {
            return $existing;
        }

        $settings = $this->getSettings();
        $amount = max(0.0, $settings['vendor_bonus']);
        if ($amount <= 0) {
            return null;
        }

        return FreelancerEarning::create([
            'freelancer_id' => $vendor->submitted_by_freelancer_id,
            'source_type' => 'vendor_bonus',
            'vendor_profile_id' => $vendor->id,
            'amount' => $amount,
            'status' => 'approved',
            'description' => "Verified vendor onboarding bonus for {$vendor->business_name}",
        ]);
    }
}
