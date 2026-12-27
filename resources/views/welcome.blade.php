<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Eventio') }} — Sell Tickets, QR Check-In & Live Event Ops</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- SEO Meta Tags -->
    <meta name="description" content="Sell paid or free event tickets online, accept Card, Bank Transfer & USSD via RexPay, issue instant QR passes, and track guest arrivals live.">
    <meta name="keywords" content="event ticketing, sell tickets nigeria, qr code check-in, rexpay events, rsvp, eventio">
    <meta property="og:title" content="{{ config('app.name', 'Eventio') }} — Sell Tickets, QR Check-In & Live Event Ops">
    <meta property="og:description" content="Sell paid or free event tickets online, accept Card, Bank Transfer & USSD via RexPay, issue instant QR passes, and track guest arrivals live.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name', 'Eventio') }} — Sell Tickets, QR Check-In & Live Event Ops">
    <meta name="twitter:description" content="Sell paid or free event tickets online, accept Card, Bank Transfer & USSD via RexPay, issue instant QR passes, and track guest arrivals live.">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "Eventio",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/og-image.jpg') }}",
        "description": "Event ticketing, QR door check-in, and live guest operations platform powered by Q4I."
    }
    </script>
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FAQPage",
        "mainEntity": [
            {
                "@@type": "Question",
                "name": "How much does Eventio cost for free and paid events?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Free events are completely free to list and manage on Eventio. For paid tickets, Eventio charges a transparent {{ number_format($platformFeePercent ?? 5, 0) }}% platform fee per ticket sold with no monthly subscription."
                }
            },
            {
                "@@type": "Question",
                "name": "What payment methods does Eventio support?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Eventio integrates with RexPay so attendees can pay using Visa, Mastercard, Verve cards, bank transfers, and USSD."
                }
            },
            {
                "@@type": "Question",
                "name": "How does QR ticket check-in work at the event?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Every guest receives a unique QR pass after registering or paying. Even on batch orders, each attendee gets their own individual QR code. Only the logged-in event host or co-host can scan and mark a guest as checked in."
                }
            },
            {
                "@@type": "Question",
                "name": "How do event organizers receive ticket payouts?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Ticket earnings appear in your Earnings & Payouts dashboard in real time. Once your bank account is linked and your balance meets the minimum threshold, you can submit a direct bank payout request anytime."
                }
            }
        ]
    }
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-sky-200 selection:text-sky-900">

    <!-- Navigation -->
    <nav class="bg-white/85 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('home') }}" class="shrink-0 flex items-center">
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">Event<span class="text-sky-600">io</span></span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('discovery.index') }}" class="text-sm font-semibold text-slate-600 hover:text-sky-600 transition">Explore Events</a>
                    <a href="#pricing" class="text-sm font-semibold text-slate-600 hover:text-sky-600 transition">Pricing</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold py-2 px-4 rounded-xl shadow-sm transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-sky-600 transition">Log in</a>
                        <a href="{{ route('register') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold py-2 px-4 rounded-xl shadow-sm transition">Get Started Free</a>
                    @endauth
                </div>

                <!-- Mobile Hamburger -->
                <button type="button" id="mobile-nav-toggle" aria-label="Toggle navigation" class="md:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-nav-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2">
            <a href="{{ route('discovery.index') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-50">Explore Events</a>
            <a href="#pricing" class="block px-3 py-2 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-50">Pricing</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 rounded-xl text-base font-semibold text-white bg-sky-600 text-center">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-50">Log in</a>
                <a href="{{ route('register') }}" class="block px-3 py-2.5 rounded-xl text-base font-semibold text-white bg-sky-600 text-center">Get Started Free</a>
            @endauth
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <!-- Hero Text -->
            <div>
                <span class="inline-block px-4 py-1.5 bg-sky-100 text-sky-700 text-sm font-semibold rounded-full mb-6 shadow-sm border border-sky-200">
                    Event Ticketing, QR Check-In &amp; Live Guest Ops
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 leading-tight mb-6">
                    Sell tickets, scan QR passes &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 to-indigo-600">track arrivals live.</span>
                </h1>
                <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                    Launch concerts, conferences, parties, and private gatherings in minutes. Accept Cards, Bank Transfers &amp; USSD via RexPay, issue instant QR passes, and run smooth door check-ins from one command center.
                </p>
                <div class="flex flex-wrap gap-3 text-sm font-medium text-slate-700 mb-8">
                    <div class="flex items-center bg-white px-3.5 py-2 rounded-xl shadow-sm border border-slate-200">
                        <svg class="w-4 h-4 text-emerald-500 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Paid &amp; Free Tickets
                    </div>
                    <div class="flex items-center bg-white px-3.5 py-2 rounded-xl shadow-sm border border-slate-200">
                        <svg class="w-4 h-4 text-emerald-500 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Instant QR Door Check-In
                    </div>
                    <div class="flex items-center bg-white px-3.5 py-2 rounded-xl shadow-sm border border-slate-200">
                        <svg class="w-4 h-4 text-emerald-500 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        RexPay: Card, Bank &amp; USSD
                    </div>
                </div>
            </div>

            <!-- Right Hero Card -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.06)] border border-slate-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-sky-400 to-indigo-500"></div>

                @auth
                <h3 class="text-2xl font-bold text-slate-900 mb-6 mt-2">Create New Event</h3>
                <form action="{{ route('events.store') }}" method="POST" class="space-y-5" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Event Title</label>
                        <input type="text" name="title" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" placeholder="e.g. Lagos Tech Summit" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Category</label>
                            <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition bg-white">
                                <option value="">Select Category</option>
                                @foreach(\App\Models\Event::CATEGORIES as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Currency</label>
                            <select name="currency" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition bg-white">
                                @foreach(\App\Models\Event::CURRENCIES as $code => $symbol)
                                    <option value="{{ $code }}" {{ $code === 'NGN' ? 'selected' : '' }}>{{ $code }} ({{ $symbol }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Description (Optional)</label>
                        <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" placeholder="Tell guests what to expect at your event..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Venue Name</label>
                        <input type="text" name="venue_name" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" placeholder="e.g. Landmark Centre, VI" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Latitude</label>
                            <input type="number" step="any" name="latitude" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" placeholder="6.4281" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Longitude</label>
                            <input type="number" step="any" name="longitude" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" placeholder="3.4219" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Date &amp; Time</label>
                            <input type="datetime-local" name="event_date" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Timezone</label>
                            <select name="timezone" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition bg-white">
                                @foreach(timezone_identifiers_list() as $tz)
                                    <option value="{{ $tz }}" {{ $tz === 'Africa/Lagos' ? 'selected' : '' }}>{{ $tz }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Theme Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="theme_color" value="#0ea5e9" class="w-12 h-12 rounded-lg cursor-pointer border-0 p-0">
                            <span class="text-sm text-slate-500">Pick your brand color</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Event Banner Image (Optional)</label>
                        <input type="file" name="banner_image" accept="image/*" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition">
                        <p class="text-xs text-slate-500 mt-1">Recommended size: 1200x400px (Max 5MB).</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Manual Directions (Optional)</label>
                        <textarea name="manual_directions" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition" placeholder="e.g. Gate 2 waterfront parking."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-sky-500/30 transition-transform hover:-translate-y-0.5 active:translate-y-0 mt-4">
                        Publish Event &amp; Get Ticket Link
                    </button>
                </form>
                @else
                <div class="py-4">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200 mb-4">
                        Free to list &middot; {{ number_format($platformFeePercent ?? 5, 0) }}% fee on paid tickets
                    </div>
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-3">Launch Your Event in Minutes</h3>
                    <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                        Create free or multi-tier paid tickets, customize your guest portal, and accept instant payments via RexPay.
                    </p>

                    <div class="space-y-3 mb-7 text-sm text-slate-700">
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center shrink-0 text-xs">1</span>
                            <div><strong class="text-slate-900">No monthly subscription:</strong> Free events cost &#8358;0. Paid tickets are just {{ number_format($platformFeePercent ?? 5, 0) }}% per ticket sold.</div>
                        </div>
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center shrink-0 text-xs">2</span>
                            <div><strong class="text-slate-900">RexPay Checkout:</strong> Accept Nigerian Cards, Bank Transfers &amp; USSD seamlessly.</div>
                        </div>
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center shrink-0 text-xs">3</span>
                            <div><strong class="text-slate-900">Direct Bank Payouts:</strong> Track ticket revenue live and request payouts directly to your bank account.</div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('register') }}" class="flex-1 text-center bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-sky-500/25 transition">
                            Start Selling Tickets
                        </a>
                        <a href="{{ route('discovery.index') }}" class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold py-3.5 px-6 rounded-xl transition">
                            Browse Events
                        </a>
                    </div>
                    <p class="mt-4 text-center text-sm text-slate-500">Already hosting on Eventio? <a href="{{ route('login') }}" class="text-sky-600 font-semibold hover:underline">Log in</a></p>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="bg-white py-20 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">How It Works</h2>
                <p class="mt-4 max-w-2xl text-lg text-slate-600 mx-auto">From launching your ticket page to scanning guests at the door, Eventio handles the entire flow.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center relative">
                    <div class="w-16 h-16 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm border border-sky-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">1. Create Event</h3>
                    <p class="text-slate-600 text-sm">Set up your event details, venue, and ticket tiers (free or paid) in seconds.</p>
                </div>

                <div class="text-center relative">
                    <div class="w-16 h-16 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm border border-sky-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">2. Sell &amp; Share</h3>
                    <p class="text-slate-600 text-sm">Share your event link. Guests pay via Card, Bank Transfer, or USSD and receive instant QR passes.</p>
                </div>

                <div class="text-center relative">
                    <div class="w-16 h-16 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm border border-sky-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">3. Scan &amp; Check-In</h3>
                    <p class="text-slate-600 text-sm">Hosts and co-hosts scan QR tickets with any phone camera to verify and check guests in.</p>
                </div>

                <div class="text-center relative">
                    <div class="w-16 h-16 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm border border-sky-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">4. Get Paid</h3>
                    <p class="text-slate-600 text-sm">Track net earnings in real time and request bank payouts directly from your Earnings dashboard.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing & Payouts Section -->
    <div id="pricing" class="bg-slate-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <span class="inline-block px-3 py-1 rounded-full bg-sky-500/20 text-sky-300 text-xs font-bold uppercase tracking-wider mb-3">Simple, Transparent Pricing</span>
                <h2 class="text-3xl font-extrabold sm:text-4xl">Only pay when you sell tickets</h2>
                <p class="mt-3 max-w-2xl text-slate-300 mx-auto">No monthly fees or hidden setup costs. Powered by RexPay for reliable Nigerian &amp; international checkout.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bg-slate-800/70 border border-slate-700 rounded-3xl p-8">
                    <h3 class="text-xl font-bold mb-2">Free Events</h3>
                    <div class="text-4xl font-extrabold text-emerald-400 mb-4">&#8358;0 <span class="text-base font-medium text-slate-400">/ event</span></div>
                    <p class="text-slate-300 text-sm mb-6">Ideal for meetups, community gatherings, weddings, and open RSVPs.</p>
                    <ul class="space-y-2.5 text-sm text-slate-200">
                        <li>&#10003; Unlimited free RSVPs &amp; QR passes</li>
                        <li>&#10003; Host &amp; co-host door check-in</li>
                        <li>&#10003; Live arrival tracking &amp; guest portal</li>
                        <li>&#10003; Waitlists &amp; custom registration questions</li>
                    </ul>
                </div>

                <div class="bg-gradient-to-br from-sky-600/20 to-indigo-600/20 border border-sky-400/40 rounded-3xl p-8">
                    <h3 class="text-xl font-bold mb-2">Paid Ticketed Events</h3>
                    <div class="text-4xl font-extrabold text-sky-300 mb-4">{{ number_format($platformFeePercent ?? 5, 0) }}% <span class="text-base font-medium text-slate-300">per paid ticket</span></div>
                    <p class="text-slate-200 text-sm mb-6">Built for concerts, conferences, workshops, and VIP parties.</p>
                    <ul class="space-y-2.5 text-sm text-slate-100 mb-6">
                        <li>&#10003; Card, Bank Transfer &amp; USSD via RexPay</li>
                        <li>&#10003; Multi-tier tickets, promo codes &amp; batch orders</li>
                        <li>&#10003; Optional promoter affiliate commissions</li>
                        <li>&#10003; Direct bank payouts via Earnings &amp; Payouts</li>
                    </ul>
                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-white">RexPay</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-white">Bank Transfer</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-white">USSD</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-white">Visa / Mastercard / Verve</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-slate-50 py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Everything you need for a flawless event</h2>
                <p class="mt-4 max-w-2xl text-lg text-slate-600 mx-auto">Eventio gives organizers and guests a fast, reliable end-to-end experience.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">QR Code Ticketing</h4>
                    <p class="text-slate-600 text-sm">Every guest gets a unique QR pass. Hosts &amp; co-hosts scan it at the door with any phone camera.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">RexPay Payments</h4>
                    <p class="text-slate-600 text-sm">Accept cards, bank transfers, and USSD with automatic ticket confirmation and host payouts.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">Live Arrival Tracking</h4>
                    <p class="text-slate-600 text-sm">See VIP and guest arrival ETAs in real time on your event Command Center map.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">Branded Guest Portals</h4>
                    <p class="text-slate-600 text-sm">Every attendee receives a personalized portal with directions, wallet passes, and event updates.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">Live Photo Gallery</h4>
                    <p class="text-slate-600 text-sm">Guests can upload photos straight from their portal during the event for a shared digital album.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">Waitlists &amp; Promoters</h4>
                    <p class="text-slate-600 text-sm">Sell out with waitlists, custom questions, promo codes, and built-in affiliate tracking.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Events Section -->
    @if(isset($upcomingEvents) && $upcomingEvents->count() > 0)
    <div class="bg-slate-100 py-16 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-2xl font-extrabold text-slate-900 mb-8 text-center">Discover Upcoming Events</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($upcomingEvents as $event)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg transition group flex flex-col">
                    <div class="h-48 bg-slate-200 relative">
                        @if($event->banner_image)
                        <img src="{{ $event->bannerUrl() }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-sky-50 text-sky-300">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-slate-800 shadow-sm">
                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                        </div>
                        @if($event->is_featured)
                        <div class="absolute top-4 left-4 bg-amber-400/95 text-slate-900 px-2.5 py-1 rounded-full text-xs font-bold shadow-sm">
                            Featured
                        </div>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        @if($event->category)
                        <span class="inline-block self-start text-xs font-semibold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-full mb-2">{{ $event->category }}</span>
                        @endif
                        <h4 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-sky-600 transition">{{ $event->title }}</h4>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2 flex-1">{{ $event->description ?? 'Join us for this amazing event at ' . $event->venue_name }}</p>

                        @php
                            $totalCapacity = $event->tickets ? $event->tickets->sum('capacity') : 0;
                            $soldTickets = $event->guests ? $event->guests->count() : 0;
                            $availableTickets = max(0, $totalCapacity - $soldTickets);
                        @endphp

                        <div class="flex items-center text-xs text-slate-500 font-medium mb-4 bg-slate-50 p-2 rounded-lg border border-slate-100">
                            <svg class="w-4 h-4 mr-1.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            @if($totalCapacity > 0)
                                {{ $availableTickets }} / {{ $totalCapacity }} tickets left
                            @else
                                Open Registration
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div class="text-sm font-semibold text-slate-700">
                                @if($event->tickets && $event->tickets->count() > 0)
                                    From {{ $event->currencySymbol() }}{{ number_format($event->tickets->min('price'), 2) }}
                                @else
                                    Free Entry
                                @endif
                            </div>
                            <a href="{{ route('guest.rsvp', $event->tracking_access_token) }}" class="bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold py-2 px-4 rounded-lg transition text-sm">Get Tickets</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Frequently Asked Questions -->
    <section id="faq" class="bg-white py-16 border-t border-slate-200">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-slate-900">Frequently Asked Questions</h2>
                <p class="mt-3 text-slate-600">Everything organizers and ticket buyers need to know about Eventio.</p>
            </div>

            <div class="space-y-4">
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">How much does Eventio cost for free and paid events?</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Free events cost &#8358;0 with no monthly subscription. For paid ticketed events, Eventio charges a transparent {{ number_format($platformFeePercent ?? 5, 0) }}% platform fee per ticket sold.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">What payment methods can ticket buyers use?</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Paid ticket checkout runs through RexPay, supporting Visa, Mastercard, and Verve cards, instant bank transfers, and USSD.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">How does QR door check-in work for single and batch tickets?</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Every attendee receives their own unique QR pass by email and on their guest portal—even when multiple tickets are purchased in one batch. At the gate, logged-in hosts and co-hosts scan each pass with any phone camera to check guests in.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">How do organizers receive ticket payouts?</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Your net ticket revenue updates live inside the Earnings &amp; Payouts dashboard. Add your bank account and request a payout directly whenever your available balance meets the minimum threshold.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="mt-0 py-8 border-t border-slate-200 text-center text-sm text-slate-500">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                &copy; {{ date('Y') }} Eventio. Powered by <a href="https://q4iltd.com" target="_blank" class="font-bold text-sky-600 hover:underline">Q4I</a>
            </div>
            <div class="flex items-center justify-center space-x-4">
                <a href="{{ route('changelog') }}" class="hover:text-sky-600 transition">Changelog</a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('terms') }}" class="hover:text-sky-600 transition">Terms &amp; Conditions</a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('privacy') }}" class="hover:text-sky-600 transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('mobile-nav-toggle');
            const menu = document.getElementById('mobile-nav-menu');
            if (toggle && menu) {
                toggle.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script>

    @auth
    @if(config('services.google_maps.key'))
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const venueInput = document.querySelector('input[name="venue_name"]');
            const latInput = document.querySelector('input[name="latitude"]');
            const lngInput = document.querySelector('input[name="longitude"]');

            if (venueInput && latInput && lngInput && typeof google !== 'undefined') {
                const autocomplete = new google.maps.places.Autocomplete(venueInput);

                venueInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                    }
                });

                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    if (!place.geometry) {
                        return;
                    }
                    latInput.value = place.geometry.location.lat();
                    lngInput.value = place.geometry.location.lng();
                });
            }
        });
    </script>
    @endif
    @endauth
    <script src="https://agent.q4iltd.com/widget/eventio.js" async></script>
</body>
</html>
