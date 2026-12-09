<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-bold text-2xl text-white leading-tight flex items-center gap-3">
                <svg class="w-7 h-7 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                {{ __('Freelancer & Scout Room') }}
            </h2>
            <a href="{{ route('withdrawals.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/30 text-emerald-300 text-sm font-semibold rounded-xl transition">
                Withdraw Earnings (₦{{ number_format($availableBalance, 2) }}) &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-950 min-h-screen" x-data="{ tab: '{{ $errors->has('title') || $errors->has('category') || $errors->has('venue_name') || $errors->has('ticket_price') || old('form_type') === 'event' ? 'event' : 'vendor' }}', ticketMode: '{{ old('ticket_mode', 'paid') }}' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 px-4">

            @if(session('success'))
                <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-500/10 border border-red-500/30 text-red-300 rounded-2xl">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="p-4 bg-red-500/10 border border-red-500/30 text-red-300 rounded-2xl">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Top Summary & Attribution Card -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 mb-2">
                                Your Scout ID: {{ $scoutCode }}
                            </span>
                            <h3 class="text-xl font-bold text-white">Your Attribution &amp; Onboarding Link</h3>
                            <p class="text-sm text-slate-400 mt-1">Submit vendors or events below for instant Proof Codes, or share your Scout link with organizers and vendors—Eventio credits you automatically.</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 bg-slate-900 border border-slate-800 rounded-xl p-3">
                        <code class="text-sm text-cyan-300 font-mono flex-1 truncate">{{ route('scout.track', $scoutCode) }}</code>
                        <button type="button" onclick="copyText('{{ route('scout.track', $scoutCode) }}', 'Scout referral link copied!')" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold rounded-lg transition">
                            Copy Scout Link
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5 text-xs">
                        <div class="bg-slate-900/70 border border-slate-800 rounded-xl p-3">
                            <div class="text-slate-400">Verified Vendor Bonus</div>
                            <div class="text-base font-bold text-emerald-400 mt-0.5">₦{{ number_format($settings['vendor_bonus'], 2) }}</div>
                        </div>
                        <div class="bg-slate-900/70 border border-slate-800 rounded-xl p-3">
                            <div class="text-slate-400">Paid Event Milestone Bonus</div>
                            <div class="text-base font-bold text-indigo-400 mt-0.5">₦{{ number_format($settings['paid_event_bonus'], 2) }} <span class="text-[11px] font-normal text-slate-400">(after 1st paid sale)</span></div>
                        </div>
                        <div class="bg-slate-900/70 border border-slate-800 rounded-xl p-3">
                            <div class="text-slate-400">Paid Ticket Commission</div>
                            <div class="text-base font-bold text-fuchsia-400 mt-0.5">{{ number_format($settings['ticket_commission_percent'], 2) }}% <span class="text-[11px] font-normal text-slate-400">(Free events: ₦0)</span></div>
                        </div>
                    </div>
                </div>

                <!-- Wallet & Stats -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-2xl flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Freelancer Earnings</div>
                        <div class="text-3xl font-black text-emerald-400 mt-1">₦{{ number_format($totalEarned, 2) }}</div>
                        <div class="text-xs text-slate-400 mt-2">Withdrawable Wallet Balance: <span class="text-white font-semibold">₦{{ number_format($availableBalance, 2) }}</span></div>
                        <div class="text-xs text-amber-300/90 mt-1">Minimum Payout Threshold: <span class="font-semibold">₦{{ number_format($settings['min_withdrawal'], 2) }}</span></div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-6 pt-4 border-t border-white/10">
                        <div>
                            <div class="text-xs text-slate-400">Vendors Submitted</div>
                            <div class="text-2xl font-bold text-white">{{ $vendors->count() }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-400">Events Onboarded</div>
                            <div class="text-2xl font-bold text-white">{{ $events->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Tabs -->
            <div class="flex flex-wrap gap-3">
                <button type="button" @click="tab = 'vendor'" :class="tab === 'vendor' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:bg-slate-800'" class="px-5 py-2.5 rounded-xl text-sm font-bold transition">
                    1. Register a Vendor
                </button>
                <button type="button" @click="tab = 'event'" :class="tab === 'event' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:bg-slate-800'" class="px-5 py-2.5 rounded-xl text-sm font-bold transition">
                    2. Host / Onboard an Event
                </button>
                <button type="button" @click="tab = 'submissions'" :class="tab === 'submissions' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:bg-slate-800'" class="px-5 py-2.5 rounded-xl text-sm font-bold transition">
                    3. My Submissions, Proof Codes &amp; Earnings
                </button>
            </div>

            <!-- TAB 1: REGISTER VENDOR -->
            <div x-show="tab === 'vendor'" class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-1">Register a Verified Vendor</h3>
                <p class="text-sm text-slate-400 mb-6">All business, contact, pricing, social, and cover photo details are required. Once Admin verifies the listing, your ₦{{ number_format($settings['vendor_bonus'], 2) }} bonus is credited automatically.</p>

                <form action="{{ route('freelancer.vendors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="form_type" value="vendor">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Business Name *</label>
                            <input type="text" name="business_name" value="{{ old('business_name') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. Royal Taste Catering">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Vendor Category *</label>
                            <select name="vendor_category_id" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                                <option value="">Select Category</option>
                                @foreach($vendorCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('vendor_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Location / City &amp; State *</label>
                            <input type="text" name="location" value="{{ old('location') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. Ikeja, Lagos">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Starting Price (₦) *</label>
                            <input type="number" step="0.01" min="100" name="base_price" value="{{ old('base_price') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. 50000">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Contact Phone / WhatsApp *</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. +2348012345678">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Business Email *</label>
                            <input type="email" name="contact_email" value="{{ old('contact_email') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="vendor@business.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Website or Instagram / Social Link *</label>
                            <input type="text" name="website_or_social" value="{{ old('website_or_social') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. https://instagram.com/royaltastecatering">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Cover Photo / Portfolio Image * (Max 5MB)</label>
                            <input type="file" name="cover_image" accept="image/*" required class="w-full bg-slate-900 border border-slate-700 text-slate-300 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Detailed Business Description * (min 40 characters)</label>
                        <textarea name="description" rows="4" required minlength="40" class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="Describe packages, service coverage, capacity, and booking terms...">{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/25 transition">
                        Submit Vendor &amp; Generate Proof Code
                    </button>
                </form>
            </div>

            <!-- TAB 2: ONBOARD EVENT -->
            <div x-show="tab === 'event'" x-cloak class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-1">Host / Onboard an Event</h3>
                <p class="text-sm text-slate-400 mb-6">Free events earn ₦0 upfront. Paid events unlock a <strong class="text-white">₦{{ number_format($settings['paid_event_bonus'], 2) }}</strong> milestone bonus after the 1st paid ticket sells, plus <strong class="text-white">{{ number_format($settings['ticket_commission_percent'], 2) }}%</strong> commission on all paid ticket sales.</p>

                <form action="{{ route('freelancer.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="form_type" value="event">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Event Title *</label>
                            <input type="text" name="title" value="{{ old('title') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. Lagos Founders Dinner">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Category *</label>
                            <select name="category" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                                <option value="">Select Category</option>
                                @foreach(\App\Models\Event::CATEGORIES as $cat)
                                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Event Description * (min 20 characters)</label>
                        <textarea name="description" rows="3" required minlength="20" class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="Describe the event, speakers/lineup, and guest experience...">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Venue Name *</label>
                            <input type="text" name="venue_name" id="freelancer_venue_name" value="{{ old('venue_name') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="e.g. Landmark Centre, VI">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Latitude *</label>
                            <input type="number" step="any" name="latitude" id="freelancer_latitude" value="{{ old('latitude', '6.4281') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Longitude *</label>
                            <input type="number" step="any" name="longitude" id="freelancer_longitude" value="{{ old('longitude', '3.4219') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Date &amp; Time *</label>
                            <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Timezone</label>
                            <select name="timezone" class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                                @foreach(timezone_identifiers_list() as $tz)
                                    <option value="{{ $tz }}" {{ old('timezone', 'Africa/Lagos') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Currency</label>
                            <select name="currency" class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3">
                                @foreach(\App\Models\Event::CURRENCIES as $code => $symbol)
                                    <option value="{{ $code }}" {{ old('currency', 'NGN') === $code ? 'selected' : '' }}>{{ $code }} ({{ $symbol }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Event Banner (Optional, Max 5MB)</label>
                            <input type="file" name="banner_image" accept="image/*" class="w-full bg-slate-900 border border-slate-700 text-slate-300 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Actual Organizer Email (Optional — for Owner Claim Link)</label>
                            <input type="email" name="organizer_email" value="{{ old('organizer_email') }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl p-3" placeholder="organizer@company.com">
                        </div>
                    </div>

                    <!-- Ticket Setup -->
                    <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-bold text-white">Ticket Type</div>
                                <div class="text-xs text-slate-400">Paid tickets unlock setup bonus + ongoing commission per sale.</div>
                            </div>
                            <div class="flex gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="ticket_mode" value="paid" x-model="ticketMode" class="sr-only">
                                    <span :class="ticketMode === 'paid' ? 'bg-indigo-600 text-white border-indigo-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="px-4 py-2 rounded-lg text-xs font-bold border inline-block">Paid Event (Bonus + Commission)</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="ticket_mode" value="free" x-model="ticketMode" class="sr-only">
                                    <span :class="ticketMode === 'free' ? 'bg-indigo-600 text-white border-indigo-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="px-4 py-2 rounded-lg text-xs font-bold border inline-block">Free Event (₦0 Upfront)</span>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Ticket Name <span x-show="ticketMode === 'paid'">*</span></label>
                                <input type="text" name="ticket_name" value="{{ old('ticket_name', 'General Admission') }}" class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                            </div>
                            <div x-show="ticketMode === 'paid'">
                                <label class="block text-xs font-medium text-slate-300 mb-1">Ticket Price *</label>
                                <input type="number" step="0.01" min="100" name="ticket_price" value="{{ old('ticket_price', '5000') }}" class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Capacity (Optional)</label>
                                <input type="number" min="1" name="ticket_capacity" value="{{ old('ticket_capacity') }}" class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm" placeholder="Unlimited">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/25 transition">
                        Publish Event &amp; Generate Proof Code
                    </button>
                </form>
            </div>

            <!-- TAB 3: SUBMISSIONS & EARNINGS -->
            <div x-show="tab === 'submissions'" x-cloak class="space-y-8">
                <!-- Vendors List -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <h3 class="text-lg font-bold text-white mb-4">Your Submitted Vendors</h3>
                    @forelse($vendors as $vendor)
                        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 mb-3 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-white text-base">{{ $vendor->business_name }}</span>
                                    <span class="text-xs px-2.5 py-0.5 rounded-full {{ $vendor->onboarding_status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($vendor->onboarding_status === 'rejected' ? 'bg-red-500/20 text-red-300' : 'bg-amber-500/20 text-amber-300') }}">
                                        {{ ucwords(str_replace('_', ' ', $vendor->onboarding_status)) }}
                                    </span>
                                    @if($vendor->claimed_at)
                                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-cyan-500/20 text-cyan-300">Claimed by Owner</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-400 mt-1">
                                    {{ $vendor->category->name ?? '' }} • {{ $vendor->location }} • {{ $vendor->contact_phone }} • {{ $vendor->contact_email }}
                                </div>
                                @if($vendor->rejection_reason)
                                    <div class="text-xs text-red-400 mt-1">Reason: {{ $vendor->rejection_reason }}</div>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if($vendor->proof_code)
                                    <button type="button" onclick="copyText('{{ $vendor->proof_code }}', 'Proof code copied!')" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-cyan-300 font-mono text-xs rounded-lg border border-slate-700">
                                        Proof: {{ $vendor->proof_code }}
                                    </button>
                                @endif
                                @if($vendor->claim_token && !$vendor->claimed_at)
                                    <button type="button" onclick="copyText('{{ route('claim.vendor.show', $vendor->claim_token) }}', 'Vendor Claim Link copied! Send to the business owner.')" class="px-3 py-1.5 bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 text-xs font-semibold rounded-lg border border-indigo-500/30">
                                        Copy Owner Claim Link
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">You haven't submitted any vendors yet.</p>
                    @endforelse
                </div>

                <!-- Onboarded Events List -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <h3 class="text-lg font-bold text-white mb-4">Your Onboarded Events</h3>
                    @forelse($events as $event)
                        @php
                            $isPaid = $event->tickets->contains(fn ($t) => (float) $t->price > 0);
                            $eventEarned = $event->freelancerEarnings->where('status', 'approved')->sum('amount');
                        @endphp
                        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 mb-3 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-white text-base">{{ $event->title }}</span>
                                    <span class="text-xs px-2.5 py-0.5 rounded-full {{ $isPaid ? 'bg-indigo-500/20 text-indigo-300' : 'bg-slate-700 text-slate-300' }}">
                                        {{ $isPaid ? 'Paid Event' : 'Free Event' }}
                                    </span>
                                    @if($event->claimed_at)
                                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-cyan-500/20 text-cyan-300">Claimed by Organizer</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-400 mt-1">
                                    {{ $event->venue_name }} • {{ $event->guests_count }} RSVPs • Earned: <span class="text-emerald-400 font-semibold">₦{{ number_format($eventEarned, 2) }}</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if($event->proof_code)
                                    <button type="button" onclick="copyText('{{ $event->proof_code }}', 'Proof code copied!')" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-cyan-300 font-mono text-xs rounded-lg border border-slate-700">
                                        Proof: {{ $event->proof_code }}
                                    </button>
                                @endif
                                @if($event->claim_token && !$event->claimed_at)
                                    <button type="button" onclick="copyText('{{ route('claim.event.show', $event->claim_token) }}', 'Organizer Claim Link copied!')" class="px-3 py-1.5 bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 text-xs font-semibold rounded-lg border border-indigo-500/30">
                                        Copy Organizer Claim Link
                                    </button>
                                @endif
                                <a href="{{ route('guest.rsvp', $event->tracking_access_token) }}" target="_blank" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg">
                                    View RSVP
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">You haven't onboarded any events yet.</p>
                    @endforelse
                </div>

                <!-- Earnings Ledger -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <h3 class="text-lg font-bold text-white mb-4">Earnings History</h3>
                    @forelse($earnings as $earning)
                        <div class="flex items-center justify-between py-3 border-b border-white/5 last:border-0 text-sm">
                            <div>
                                <div class="text-white font-medium">{{ $earning->description }}</div>
                                <div class="text-xs text-slate-400">{{ $earning->created_at->format('M d, Y h:i A') }} • {{ ucwords(str_replace('_', ' ', $earning->source_type)) }}</div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold {{ $earning->status === 'approved' ? 'text-emerald-400' : 'text-red-400 line-through' }}">
                                    +₦{{ number_format($earning->amount, 2) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No earnings credited yet. Submit a verified vendor or onboard a paid event!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>
    <script>
        function copyText(value, message) {
            navigator.clipboard.writeText(value).then(function() {
                alert(message);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const venueInput = document.getElementById('freelancer_venue_name');
            const latInput = document.getElementById('freelancer_latitude');
            const lngInput = document.getElementById('freelancer_longitude');
            if (venueInput && latInput && lngInput && typeof google !== 'undefined') {
                const autocomplete = new google.maps.places.Autocomplete(venueInput);
                venueInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') e.preventDefault();
                });
                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    if (!place.geometry) return;
                    latInput.value = place.geometry.location.lat();
                    lngInput.value = place.geometry.location.lng();
                });
            }
        });
    </script>
</x-app-layout>
