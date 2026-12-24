<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Guest;
use App\Models\GuestAnswer;
use App\Models\Payment;
use App\Models\PromoCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\GuestRsvpConfirmationEmail;
use App\Mail\HostBatchRsvpNotificationEmail;
use Illuminate\Support\Facades\Log;

class RsvpService
{
    protected FreelancerService $freelancerService;

    public function __construct(?FreelancerService $freelancerService = null)
    {
        $this->freelancerService = $freelancerService ?? app(FreelancerService::class);
    }

    public function processSuccessfulPayment($reference, $pendingRsvp, $eventToken, $promoCodeId = null)
    {
        if (!$pendingRsvp || !$eventToken) {
            Log::error('RSVP Processing failed: Missing pending RSVP or Event Token in session.');
            return null;
        }

        $event = Event::where('tracking_access_token', $eventToken)->first();
        if (!$event) {
            Log::error("RSVP Processing failed: Event not found for token $eventToken");
            return null;
        }

        $ticket = Ticket::find($pendingRsvp['ticket_id']);
        if (!$ticket) {
            Log::error("RSVP Processing failed: Ticket not found {$pendingRsvp['ticket_id']}");
            return null;
        }

        $qty = $pendingRsvp['quantity'] ?? 1;
        $totalAmount = $ticket->price * $qty;
        $promo = null;
        
        if ($promoCodeId) {
            $promo = PromoCode::find($promoCodeId);
            if ($promo && $promo->discount_type === 'percentage') {
                $totalAmount = $totalAmount - ($totalAmount * ($promo->discount_amount / 100));
            } else if ($promo) {
                $totalAmount = $totalAmount - $promo->discount_amount;
            }
            if ($totalAmount < 0) $totalAmount = 0;
        }
        
        $amountPerGuest = $totalAmount / $qty;
        $setting = \App\Models\Setting::where('key', 'platform_fee_percent')->first();
        $platformFeePercent = $setting ? floatval($setting->value) : 5;
        $platformFeePerGuest = $amountPerGuest * ($platformFeePercent / 100);
        $hostPayoutPerGuest = $amountPerGuest - $platformFeePerGuest;
        
        $primaryGuestToken = null;
        
        \DB::transaction(function() use ($qty, &$primaryGuestToken, $event, $pendingRsvp, $ticket, $reference, $amountPerGuest, $platformFeePerGuest, $hostPayoutPerGuest, $promo) {
            for ($i = 0; $i < $qty; $i++) {
                $uniqueToken = Str::random(40);
                if ($i === 0) $primaryGuestToken = $uniqueToken;
                
                $guest = $event->guests()->create([
                    'name' => $pendingRsvp['names'][$i],
                    'email' => $pendingRsvp['emails'][$i],
                    'phone' => $pendingRsvp['phones'][$i] ?? null,
                    'rsvp_status' => $pendingRsvp['rsvp_status'],
                    'unique_token' => $uniqueToken,
                    'check_in_status' => 'pending',
                    'ticket_id' => $pendingRsvp['ticket_id'],
                    'barcode_data' => $uniqueToken,
                ]);

                if (isset($pendingRsvp['answers'][$i]) && is_array($pendingRsvp['answers'][$i])) {
                    foreach ($pendingRsvp['answers'][$i] as $questionId => $answerText) {
                        if (!empty($answerText)) {
                            GuestAnswer::create([
                                'guest_id' => $guest->id,
                                'custom_question_id' => $questionId,
                                'answer_text' => is_array($answerText) ? json_encode($answerText) : $answerText,
                            ]);
                        }
                    }
                }
                
                $payment = Payment::create([
                    'event_id' => $event->id,
                    'guest_id' => $guest->id,
                    'ticket_id' => $ticket->id,
                    'reference' => $reference . '-' . $i,
                    'amount' => $amountPerGuest,
                    'platform_fee' => $platformFeePerGuest,
                    'host_payout' => $hostPayoutPerGuest,
                    'status' => 'successful',
                ]);
                
                // Promoter tracking
                $promoterCode = session('promoter_code');
                if ($promoterCode && $event->affiliateProgram && $event->affiliateProgram->is_active) {
                    $promoterLink = \App\Models\PromoterLink::where('unique_code', $promoterCode)
                        ->where('event_id', $event->id)
                        ->first();
                        
                    if ($promoterLink) {
                        $commissionAmount = $amountPerGuest * ($event->affiliateProgram->commission_percentage / 100);
                        
                        // Deduct commission from host payout
                        $payment->update([
                            'promoter_link_id' => $promoterLink->id,
                            'promoter_commission' => $commissionAmount,
                            'host_payout' => $hostPayoutPerGuest - $commissionAmount,
                        ]);
                        
                        $promoterLink->increment('sales_count');
                        $promoterLink->increment('earnings', $commissionAmount);
                    }
                }

                $this->freelancerService->recordPaidTicketRewards(
                    $event,
                    $payment,
                    $pendingRsvp['emails'][$i] ?? ''
                );

                try {
                    Mail::to($guest->email)->send(new GuestRsvpConfirmationEmail($guest));
                } catch (\Throwable $e) {
                    Log::error('Failed to send GuestRsvpConfirmationEmail.', [
                        'guest_id' => $guest->id,
                        'email' => $guest->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
            
            if ($promo) {
                $promo->increment('times_used');
            }
        });
        
        $totalGuests = $event->guests()->count();
        try {
            if ($event->user && $event->user->email) {
                Mail::to($event->user->email)->send(new HostBatchRsvpNotificationEmail($event, $totalGuests));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send HostBatchRsvpNotificationEmail.', [
                'event_id' => $event->id,
                'error' => $e->getMessage(),
            ]);
        }

        app(AdminNotificationService::class)->notify(
            "Paid Ticket Sale: {$event->title}",
            'New Paid Ticket Purchase',
            "A paid ticket order was completed for {$event->title}.",
            [
                'Event' => $event->title,
                'Ticket' => $ticket->name,
                'Quantity' => (string) $qty,
                'Total Paid' => $event->currencySymbol() . number_format($totalAmount, 2),
                'Reference' => (string) $reference,
                'Primary Guest' => ($pendingRsvp['names'][0] ?? 'Guest') . ' (' . ($pendingRsvp['emails'][0] ?? 'N/A') . ')',
            ],
            route('admin.dashboard'),
            'View Admin Dashboard'
        );

        Log::info("RSVP processed successfully for reference $reference");

        return $primaryGuestToken;
    }
}
