<?php

namespace Database\Seeders;

use App\Models\CustomQuestion;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StagingEventSeeder extends Seeder
{
    /**
     * Seed realistic staging events across all categories, pricing tiers,
     * featured flags, and trending view counts for frontend testing.
     */
    public function run(): void
    {
        $host = User::firstOrCreate(
            ['email' => 'staging-host@eventio.website'],
            [
                'name' => 'Eventio Staging Host',
                'password' => Hash::make('StagingPass!2026'),
                'email_verified_at' => now(),
            ]
        );

        $events = [
            [
                'token' => 'stg-tech-summit-2026',
                'title' => 'Lagos Tech Summit 2026',
                'category' => 'Tech & Startups',
                'description' => 'Annual gathering of software builders, AI founders, and product designers across Africa.',
                'venue_name' => 'Landmark Centre, Victoria Island, Lagos',
                'latitude' => 6.4281,
                'longitude' => 3.4219,
                'manual_directions' => 'Enter via Gate 2 waterfront parking.',
                'days_ahead' => 7,
                'hour' => 10,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#0284c7',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/tech.svg',
                'is_featured' => true,
                'page_views' => 320,
                'allow_waitlist' => true,
                'tickets' => [
                    ['name' => 'General Admission', 'type' => 'free', 'price' => 0, 'capacity' => 200, 'sold' => 45],
                    ['name' => 'Founder VIP Pass', 'type' => 'paid', 'price' => 25000, 'capacity' => 50, 'sold' => 12],
                ],
                'questions' => [
                    ['question_text' => 'Role / Track', 'question_type' => 'select', 'options' => ['Engineering', 'Design', 'Product', 'Founder'], 'is_required' => true],
                ],
            ],
            [
                'token' => 'stg-afro-live-concert',
                'title' => 'AfroFusion Live Concert',
                'category' => 'Music & Concerts',
                'description' => 'An unforgettable evening of live bands, Afrobeats headliners, and festival lighting.',
                'venue_name' => 'Eko Convention Centre, Lagos',
                'latitude' => 6.4253,
                'longitude' => 3.4106,
                'manual_directions' => 'VIP entrance on the left wing.',
                'days_ahead' => 5,
                'hour' => 19,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#ec4899',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/music.svg',
                'is_featured' => true,
                'page_views' => 245,
                'allow_waitlist' => true,
                'tickets' => [
                    ['name' => 'Regular Standing', 'type' => 'paid', 'price' => 15000, 'capacity' => 10, 'sold' => 8],
                    ['name' => 'VVIP Table Seat', 'type' => 'paid', 'price' => 75000, 'capacity' => 10, 'sold' => 9],
                ],
            ],
            [
                'token' => 'stg-future-product-conf',
                'title' => 'Future of Product Conference',
                'category' => 'Conference',
                'description' => 'Two days of keynotes, breakout panels, and executive roundtables for scaling teams.',
                'venue_name' => 'Transcorp Hilton, Abuja',
                'latitude' => 9.0765,
                'longitude' => 7.4951,
                'manual_directions' => 'Congress Hall, Ground Floor.',
                'days_ahead' => 12,
                'hour' => 9,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#4f46e5',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/conference.svg',
                'is_featured' => true,
                'page_views' => 185,
                'allow_waitlist' => false,
                'tickets' => [
                    ['name' => 'Early Bird', 'type' => 'paid', 'price' => 10000, 'capacity' => 150, 'sold' => 40],
                    ['name' => 'Executive All-Access', 'type' => 'paid', 'price' => 40000, 'capacity' => 40, 'sold' => 10],
                ],
            ],
            [
                'token' => 'stg-rooftop-vip-mixer',
                'title' => 'Sunset Rooftop Party & DJ Set',
                'category' => 'Party & Nightlife',
                'description' => 'Curated sunset cocktails, guest DJs, and skyline views. Limited guestlist only.',
                'venue_name' => 'Skyline Lounge, Lekki Phase 1',
                'latitude' => 6.4474,
                'longitude' => 3.4723,
                'manual_directions' => 'Elevator to 9th floor rooftop.',
                'days_ahead' => 3,
                'hour' => 20,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#f97316',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/party.svg',
                'is_featured' => false,
                'page_views' => 160,
                'allow_waitlist' => true,
                'tickets' => [
                    ['name' => 'Rooftop Entry', 'type' => 'paid', 'price' => 12000, 'capacity' => 5, 'sold' => 5],
                ],
            ],
            [
                'token' => 'stg-founders-run-club',
                'title' => 'Ikoyi Morning Run & Wellness',
                'category' => 'Sports & Fitness',
                'description' => '5K community run followed by cold-pressed juices and guided stretching.',
                'venue_name' => 'Ikoyi Link Bridge Park, Lagos',
                'latitude' => 6.4584,
                'longitude' => 3.4526,
                'manual_directions' => 'Meet at the bridge pedestrian plaza.',
                'days_ahead' => 4,
                'hour' => 7,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#16a34a',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/sports.svg',
                'is_featured' => true,
                'page_views' => 112,
                'allow_waitlist' => false,
                'tickets' => [
                    ['name' => 'Runner Pass', 'type' => 'free', 'price' => 0, 'capacity' => 10, 'sold' => 9],
                ],
            ],
            [
                'token' => 'stg-design-systems-workshop',
                'title' => 'React & Tailwind UI Workshop',
                'category' => 'Workshop & Training',
                'description' => 'Hands-on frontend engineering workshop covering component design and responsive layouts.',
                'venue_name' => 'Civic Hive Hub, Yaba',
                'latitude' => 6.5095,
                'longitude' => 3.3711,
                'manual_directions' => '3rd Floor Studio B.',
                'days_ahead' => 15,
                'hour' => 14,
                'timezone' => 'America/New_York',
                'theme_color' => '#d97706',
                'currency' => 'USD',
                'banner_image' => '/images/staging/workshop.svg',
                'is_featured' => false,
                'page_views' => 78,
                'allow_waitlist' => true,
                'tickets' => [
                    ['name' => 'Workshop Seat', 'type' => 'paid', 'price' => 25, 'capacity' => 30, 'sold' => 12],
                ],
            ],
            [
                'token' => 'stg-founders-coffee-network',
                'title' => 'Creators & Founders Coffee Mixer',
                'category' => 'Networking',
                'description' => 'Casual morning networking for indie hackers, marketers, and angel investors.',
                'venue_name' => 'Art Cafe, Victoria Island',
                'latitude' => 6.4309,
                'longitude' => 3.4198,
                'manual_directions' => 'Courtyard terrace seating.',
                'days_ahead' => 9,
                'hour' => 11,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#059669',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/networking.svg',
                'is_featured' => true,
                'page_views' => 42,
                'allow_waitlist' => false,
                'tickets' => [
                    ['name' => 'Free RSVP', 'type' => 'free', 'price' => 0, 'capacity' => 60, 'sold' => 18],
                ],
            ],
            [
                'token' => 'stg-modern-art-exhibition',
                'title' => 'West African Contemporary Art Fair',
                'category' => 'Arts & Culture',
                'description' => 'Curated exhibition featuring sculpture, photography, and live canvas showcases.',
                'venue_name' => 'Nike Art Gallery Annex, Lekki',
                'latitude' => 6.4418,
                'longitude' => 3.4932,
                'manual_directions' => 'Main Gallery Wing.',
                'days_ahead' => 18,
                'hour' => 13,
                'timezone' => 'Europe/London',
                'theme_color' => '#7c3aed',
                'currency' => 'GBP',
                'banner_image' => '/images/staging/arts.svg',
                'is_featured' => false,
                'page_views' => 34,
                'allow_waitlist' => false,
                'tickets' => [
                    ['name' => 'Gallery Day Pass', 'type' => 'paid', 'price' => 15, 'capacity' => null, 'sold' => 5],
                ],
            ],
            [
                'token' => 'stg-royal-garden-wedding',
                'title' => 'Tunde & Amaka Garden Wedding',
                'category' => 'Wedding',
                'description' => 'Join us as we celebrate love, family, and live music under the garden lights.',
                'venue_name' => 'The Monarch Event Centre, Lekki',
                'latitude' => 6.4352,
                'longitude' => 3.4854,
                'manual_directions' => 'Valet parking available at main gate.',
                'days_ahead' => 22,
                'hour' => 15,
                'timezone' => 'Africa/Lagos',
                'theme_color' => '#f43f5e',
                'currency' => 'NGN',
                'banner_image' => '/images/staging/wedding.svg',
                'is_featured' => false,
                'page_views' => 21,
                'allow_waitlist' => false,
                'tickets' => [],
            ],
            [
                'token' => 'stg-community-townhall-other',
                'title' => 'Open Community Showcase & Demo',
                'category' => 'Other',
                'description' => 'Open showcase for local makers, pop-up brands, and community announcements.',
                'venue_name' => 'Freedom Park Pavilion, Lagos Island',
                'latitude' => 6.4531,
                'longitude' => 3.3958,
                'manual_directions' => 'Open-air pavilion stage.',
                'days_ahead' => 25,
                'hour' => 16,
                'timezone' => 'UTC',
                'theme_color' => '#0ea5e9',
                'currency' => 'NGN',
                'banner_image' => null,
                'is_featured' => false,
                'page_views' => 15,
                'allow_waitlist' => false,
                'tickets' => [],
            ],
        ];

        foreach ($events as $item) {
            $event = Event::updateOrCreate(
                ['tracking_access_token' => $item['token']],
                [
                    'user_id' => $host->id,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'venue_name' => $item['venue_name'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'manual_directions' => $item['manual_directions'],
                    'event_date' => now()->addDays($item['days_ahead'])->setTime($item['hour'], 0, 0),
                    'timezone' => $item['timezone'],
                    'theme_color' => $item['theme_color'],
                    'payment_status' => 'paid',
                    'currency' => $item['currency'],
                    'banner_image' => $item['banner_image'],
                    'is_suspended' => false,
                    'is_featured' => $item['is_featured'],
                    'page_views' => $item['page_views'],
                    'allow_waitlist' => $item['allow_waitlist'],
                ]
            );

            foreach ($item['tickets'] as $tIdx => $ticketSpec) {
                $ticket = Ticket::updateOrCreate(
                    ['event_id' => $event->id, 'name' => $ticketSpec['name']],
                    [
                        'type' => $ticketSpec['type'],
                        'price' => $ticketSpec['price'],
                        'capacity' => $ticketSpec['capacity'],
                    ]
                );

                for ($g = 0; $g < $ticketSpec['sold']; $g++) {
                    $guestToken = "{$item['token']}-t{$tIdx}-g{$g}";
                    Guest::firstOrCreate(
                        ['unique_token' => $guestToken],
                        [
                            'event_id' => $event->id,
                            'ticket_id' => $ticket->id,
                            'name' => 'Staging Guest ' . ($g + 1),
                            'email' => "guest.{$tIdx}.{$g}@staging.eventio.website",
                            'rsvp_status' => 'attending',
                            'check_in_status' => 'pending',
                            'barcode_data' => $guestToken,
                        ]
                    );
                }
            }

            if (!empty($item['questions'])) {
                foreach ($item['questions'] as $qSpec) {
                    CustomQuestion::updateOrCreate(
                        ['event_id' => $event->id, 'question_text' => $qSpec['question_text']],
                        [
                            'question_type' => $qSpec['question_type'],
                            'options' => $qSpec['options'],
                            'is_required' => $qSpec['is_required'],
                        ]
                    );
                }
            }
        }
    }
}
