<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Changelog - Eventio</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="canonical" href="{{ url()->current() }}">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-900 text-slate-100 min-h-screen relative overflow-x-hidden selection:bg-indigo-500 selection:text-white">
        
        <!-- Background Elements for Premium Feel -->
        <div class="fixed top-[-10%] left-[-10%] w-96 h-96 bg-indigo-500/30 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="fixed bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-500/30 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="fixed top-[40%] left-[60%] w-64 h-64 bg-fuchsia-500/20 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-6 py-20">
            <!-- Back to Home -->
            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-slate-400 hover:text-white transition-colors mb-10 group">
                <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Home
            </a>

            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400 tracking-tight mb-4">Eventio Roadmap</h1>
                <p class="text-lg text-slate-400 max-w-2xl mx-auto">The future of event management. See what we've shipped and what's coming next on our journey to build the ultimate event ecosystem.</p>
            </div>

            <!-- Glassmorphism Card (Roadmap) -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 md:p-12 shadow-2xl mb-12 relative overflow-hidden">
                <!-- Subtle inner glow -->
                <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent pointer-events-none"></div>
                
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold text-white mb-8 flex items-center">
                        <span class="bg-indigo-500/20 text-indigo-300 p-2 rounded-xl mr-4 border border-indigo-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </span>
                        Upcoming Features
                    </h2>
                    
                    <div class="space-y-12">
                        <!-- Phase 4 (New) -->
                        <div class="group">
                            <h3 class="text-xl font-semibold text-amber-300 mb-4 flex items-center">
                                <span class="w-8 h-px bg-amber-500/50 mr-4"></span>
                                Phase 4: AI & Global Expansion
                            </h3>
                            <ul class="space-y-3 pl-12 text-slate-300">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-3 text-amber-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    <span><strong class="text-white font-semibold">AI Event Assistant:</strong> Automated event planning and schedule generation.</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-3 text-amber-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                    <span><strong class="text-white font-semibold">Multi-currency & Localization:</strong> Host events worldwide with native language and currency support.</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-3 text-amber-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span><strong class="text-white font-semibold">Advanced Seating Charts:</strong> Drag-and-drop interactive 3D seat mapping for large venues.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Glassmorphism Card (History) -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 md:p-12 shadow-2xl relative overflow-hidden">
                <div class="relative z-10">
                        @if(!empty($commits))
                        <!-- Live GitHub Commits -->
                        <div class="mb-12">
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 pb-6 border-b border-white/10 gap-4">
                                <div>
                                    <h2 class="text-2xl font-bold text-white flex items-center">
                                        <svg class="w-6 h-6 text-sky-400 mr-3 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" /></svg>
                                        Recent Updates (Synced from GitHub)
                                    </h2>
                                    <p class="text-sm text-slate-400 mt-1">Live commit feed from <span class="text-slate-200 font-medium">{{ $repo ?? 'alagaddonjuan/eventio' }}</span></p>
                                </div>
                                <span class="px-3 py-1 bg-sky-500/20 text-sky-300 text-xs font-semibold rounded-full border border-sky-500/30 whitespace-nowrap">
                                    Live Feed
                                </span>
                            </div>

                            <div class="space-y-3">
                                @foreach($commits as $commit)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-white/20 transition-colors">
                                    <div class="flex items-start sm:items-center gap-3">
                                        @php
                                            $tagClass = match($commit['tag'] ?? 'Update') {
                                                'Feature' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                                'Fix' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                                default => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border shrink-0 {{ $tagClass }}">
                                            {{ $commit['tag'] ?? 'Update' }}
                                        </span>
                                        <span class="text-sm text-slate-200 font-medium">{{ $commit['title'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-xs text-slate-400 shrink-0">
                                        @if(!empty($commit['date']))
                                            <span>{{ $commit['date'] }}</span>
                                        @endif
                                        @if(!empty($commit['url']))
                                            <a href="{{ $commit['url'] }}" target="_blank" rel="noopener noreferrer" class="font-mono px-2 py-0.5 rounded bg-slate-800 text-sky-300 hover:text-sky-200 border border-white/10">
                                                {{ $commit['sha'] }}
                                            </a>
                                        @else
                                            <span class="font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-white/10">{{ $commit['sha'] }}</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- v2.1.0 Release -->
                        <div class="mb-12">
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 pb-6 border-b border-white/10 gap-4">
                                <h2 class="text-2xl font-bold text-white flex items-center">
                                    <svg class="w-6 h-6 text-emerald-400 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    v2.1.0 - Ticketing, Verification &amp; Growth Update
                                </h2>
                                <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 text-sm font-medium rounded-full border border-emerald-500/30 whitespace-nowrap">
                                    Current Release
                                </span>
                            </div>

                            <ul class="space-y-4 pl-4 text-slate-300">
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">Paid Ticket Checkout &amp; Phone Capture:</strong> Streamlined paid checkout with event banners, live total CTAs, WhatsApp/phone collection, and past-event guards.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">Host-Only QR Door Check-In:</strong> Locked QR verification check-ins to logged-in event hosts and co-hosts with individual QR passes for batch tickets.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">6-Digit Email Verification &amp; Instant Alerts:</strong> Enforced email verification with 6-digit codes, immediate email delivery, and real-time Admin notifications.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">Public Events API &amp; Freelancer Room:</strong> Added <code class="text-indigo-300">/api/events</code> endpoints and the Freelancer &amp; Scout Room for vendor onboarding and ticket commissions.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">SEO, Schema &amp; Mobile Polish:</strong> Added transparent pricing, FAQs, JSON-LD structured data, canonical tags, and mobile navigation improvements.</span>
                                </li>
                            </ul>
                        </div>

                        <!-- v2.0.0 Release -->
                        <div class="mb-12">
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 pb-6 border-b border-white/10 gap-4">
                                <h2 class="text-2xl font-bold text-white flex items-center">
                                    <svg class="w-6 h-6 text-emerald-400 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    v2.0.0 - The Ecosystem Update
                                </h2>
                                <span class="px-3 py-1 bg-slate-500/20 text-slate-300 text-sm font-medium rounded-full border border-slate-500/30 whitespace-nowrap">
                                    Previous Release
                                </span>
                            </div>
                            
                            <p class="text-sm text-slate-400 mb-6 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Released on {{ date('F j, Y') }}
                            </p>
                            
                            <ul class="space-y-4 pl-4 text-slate-300">
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">Core Upgrades:</strong> Financial & Payout Controls, dynamic platform fees, and advanced User Management.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">The Experience Layer:</strong> 3D digital tickets, waitlists, custom RSVP questions, and co-host management.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">Digital Wallets & Calendars:</strong> Apple Wallet, Google Wallet, and automated calendar sync integration.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">Premium UI:</strong> Micro-interactions, glassmorphism, animated skeleton loaders, and social "See Who's Going" features.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-2 mr-3 shrink-0"></span>
                                    <span><strong class="text-white">The Ecosystem:</strong> Live Marketplaces (Venues, Talent, Vendors), Promoter Affiliate Network, and Event Discovery feed.</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Older v1.0.0 Release -->
                        <div>
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 pb-6 border-b border-white/10 gap-4">
                                <h2 class="text-2xl font-bold text-white flex items-center">
                                    <svg class="w-6 h-6 text-slate-400 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                    v1.0.0
                                </h2>
                                <span class="px-3 py-1 bg-slate-500/20 text-slate-300 text-sm font-medium rounded-full border border-slate-500/30 whitespace-nowrap">
                                    Past Release
                                </span>
                            </div>
                            
                            <ul class="space-y-4 pl-4 text-slate-300">
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500 mt-2 mr-3 shrink-0"></span>
                                    <span>Launched the core Eventio ticketing platform.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500 mt-2 mr-3 shrink-0"></span>
                                    <span>Master Admin dashboard for managing users and events.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500 mt-2 mr-3 shrink-0"></span>
                                    <span>Host dashboard for creating events, managing tickets, and RSVPs.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500 mt-2 mr-3 shrink-0"></span>
                                    <span>Guest portal for easy checkout and ticket management.</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500 mt-2 mr-3 shrink-0"></span>
                                    <span>Live streaming integration and command center.</span>
                                </li>
                            </ul>
                        </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="mt-16 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} Eventio. All rights reserved.
            </footer>
        </div>
    </body>
</html>
