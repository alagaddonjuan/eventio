<?php

namespace App\Http\Resources;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the event resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $tickets = $this->tickets ?? collect();
        $hasTickets = $tickets->isNotEmpty();

        $formattedTickets = $tickets->map(function ($ticket) {
            $soldCount = isset($ticket->guests_count)
                ? (int) $ticket->guests_count
                : $ticket->guests()->count();
            $capacity = $ticket->capacity !== null ? (int) $ticket->capacity : null;
            $remaining = $capacity !== null ? max(0, $capacity - $soldCount) : null;
            $isSoldOut = $capacity !== null && $remaining === 0;

            return [
                'id' => $ticket->id,
                'name' => $ticket->name,
                'type' => $ticket->type ?: ((float) $ticket->price > 0 ? 'paid' : 'free'),
                'price' => (float) $ticket->price,
                'capacity' => $capacity,
                'sold_count' => $soldCount,
                'remaining' => $remaining,
                'is_sold_out' => $isSoldOut,
            ];
        })->values();

        $availableTickets = $formattedTickets->where('is_sold_out', false)->values();
        $hasCapacityConfigured = $formattedTickets->contains(fn ($t) => $t['capacity'] !== null);
        $hasUnlimitedTicket = $formattedTickets->contains(fn ($t) => $t['capacity'] === null);

        $totalCapacity = ($hasCapacityConfigured && !$hasUnlimitedTicket)
            ? (int) $formattedTickets->sum('capacity')
            : null;

        $totalSold = $hasTickets
            ? (int) $formattedTickets->sum('sold_count')
            : (isset($this->guests_count) ? (int) $this->guests_count : $this->guests()->count());

        $limitedRemaining = $hasCapacityConfigured
            ? (int) $formattedTickets->whereNotNull('remaining')->sum('remaining')
            : null;

        $isSoldOut = $hasTickets && $hasCapacityConfigured && !$hasUnlimitedTicket && $limitedRemaining === 0;
        $remaining = $hasUnlimitedTicket ? null : $limitedRemaining;

        if ($this->is_suspended) {
            $status = 'unavailable';
            $statusLabel = 'Unavailable';
        } elseif ($isSoldOut) {
            $status = 'sold_out';
            $statusLabel = 'Sold Out';
        } elseif (
            $totalCapacity !== null &&
            $totalCapacity > 0 &&
            $totalSold > 0 &&
            (($limitedRemaining / $totalCapacity) <= 0.2 || $limitedRemaining <= 5)
        ) {
            $status = 'selling_fast';
            $statusLabel = 'Selling Fast';
        } elseif ($totalCapacity !== null && $totalCapacity > 0) {
            $status = 'available';
            $statusLabel = "{$limitedRemaining} / {$totalCapacity} tickets left";
        } else {
            $status = 'available';
            $statusLabel = 'Open Registration';
        }

        $lowestAvailableTicket = $availableTickets->sortBy('price')->first();
        $lowestOverallTicket = $formattedTickets->sortBy('price')->first();

        if (!$hasTickets) {
            $lowestTicketPrice = 0.0;
            $startingPrice = 0.0;
            $primaryTicketName = 'General Admission';
            $ticketType = 'free';
        } else {
            $lowestTicketPrice = $lowestAvailableTicket ? (float) $lowestAvailableTicket['price'] : null;
            $startingPrice = $lowestOverallTicket ? (float) $lowestOverallTicket['price'] : 0.0;
            $primaryTicketName = ($lowestAvailableTicket ?? $lowestOverallTicket)['name'] ?? null;

            $types = $formattedTickets->pluck('type')->unique()->values();
            $ticketType = $types->count() > 1 ? 'mixed' : ($types->first() ?? 'free');
        }

        $zonedDate = $this->zonedEventDate();
        $currency = strtoupper((string) ($this->currency ?: 'NGN'));
        $timezone = $this->timezone ?: config('app.timezone', 'UTC');

        return [
            'id' => $this->id,
            'tracking_token' => $this->tracking_access_token,
            'title' => $this->title,
            'category' => $this->category ?: 'Other',
            'description' => $this->description,
            'event_date' => $zonedDate?->toIso8601String(),
            'event_date_formatted' => $zonedDate?->format('M d, Y g:i A'),
            'timezone' => $timezone,
            'venue' => $this->venue_name,
            'location' => [
                'venue' => $this->venue_name,
                'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
                'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
                'directions' => $this->manual_directions,
            ],
            'banner_url' => $this->bannerUrl(),
            'theme_color' => $this->theme_color ?: '#0ea5e9',
            'lowest_ticket_price' => $lowestTicketPrice,
            'starting_price' => $startingPrice,
            'is_free' => ($lowestTicketPrice !== null ? $lowestTicketPrice == 0.0 : $startingPrice == 0.0),
            'currency' => $currency,
            'currency_symbol' => $this->currencySymbol(),
            'ticket_name' => $primaryTicketName,
            'ticket_type' => $ticketType,
            'tickets' => $formattedTickets,
            'status' => $status,
            'availability' => [
                'status' => $status,
                'label' => $statusLabel,
                'total_capacity' => $totalCapacity,
                'tickets_sold' => $totalSold,
                'remaining' => $remaining,
                'is_sold_out' => $isSoldOut,
                'allow_waitlist' => (bool) $this->allow_waitlist,
            ],
            'rsvp_url' => route('guest.rsvp', $this->tracking_access_token),
            'is_featured' => (bool) $this->is_featured,
            'is_trending' => (int) $this->page_views >= Event::TRENDING_VIEW_THRESHOLD,
            'page_views' => (int) $this->page_views,
            'stream_status' => $this->stream_status ?? 'idle',
            'host' => $this->whenLoaded('host', fn () => [
                'id' => $this->host->id,
                'name' => $this->host->name,
            ]),
            'affiliate' => $this->whenLoaded('affiliateProgram', function () {
                if (!$this->affiliateProgram || !$this->affiliateProgram->is_active) {
                    return null;
                }

                return [
                    'is_active' => true,
                    'commission_percentage' => (float) $this->affiliateProgram->commission_percentage,
                ];
            }),
            'custom_questions' => $this->whenLoaded('customQuestions', fn () => $this->customQuestions->map(fn ($q) => [
                'id' => $q->id,
                'question_text' => $q->question_text,
                'question_type' => $q->question_type,
                'options' => $q->options,
                'is_required' => (bool) $q->is_required,
            ])->values()),
        ];
    }
}
