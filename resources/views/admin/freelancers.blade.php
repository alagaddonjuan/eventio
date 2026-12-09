<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="font-bold text-2xl text-white leading-tight flex items-center gap-3">
                {{ __('Freelancer & Scout Verification') }}
            </h2>
            <div class="flex flex-wrap gap-3 text-sm md:text-base">
                <a href="{{ route('admin.dashboard') }}" class="text-indigo-400 hover:text-white transition font-medium">Dashboard</a>
                <span class="text-slate-600">|</span>
                <a href="{{ route('admin.users') }}" class="text-indigo-400 hover:text-white transition font-medium">Users</a>
                <span class="text-slate-600">|</span>
                <a href="{{ route('admin.events') }}" class="text-indigo-400 hover:text-white transition font-medium">Events</a>
                <span class="text-slate-600">|</span>
                <span class="text-white font-medium">Freelancers</span>
                <span class="text-slate-600">|</span>
                <a href="{{ route('admin.withdrawals.index') }}" class="text-indigo-400 hover:text-white transition font-medium">Payouts</a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-10 px-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if(session('success'))
                <div class="p-4 bg-emerald-500/10 text-emerald-400 rounded-2xl border border-emerald-500/20">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="p-4 bg-red-500/10 text-red-400 rounded-2xl border border-red-500/20">{{ $errors->first() }}</div>
            @endif

            <!-- Reward Settings & Proof Lookup -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-lg font-bold text-white mb-4">Freelancer Reward &amp; Commission Rules</h3>
                    <form action="{{ route('admin.freelancers.settings') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-5 gap-4 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Vendor Bonus (₦)</label>
                            <input type="number" step="0.01" min="0" name="freelancer_vendor_bonus" value="{{ $settings['vendor_bonus'] }}" required class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Paid Event Bonus (₦)</label>
                            <input type="number" step="0.01" min="0" name="freelancer_paid_event_bonus" value="{{ $settings['paid_event_bonus'] }}" required class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Ticket Commission (%)</label>
                            <input type="number" step="0.01" min="0" max="50" name="freelancer_ticket_commission_percent" value="{{ $settings['ticket_commission_percent'] }}" required class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Min Withdrawal (₦)</label>
                            <input type="number" step="0.01" min="100" name="min_withdrawal_amount" value="{{ $settings['min_withdrawal'] }}" required class="w-full bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-sm transition">
                            Save Rules
                        </button>
                    </form>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-lg font-bold text-white mb-2">Verify Proof Code</h3>
                    <p class="text-xs text-slate-400 mb-4">Paste a Proof Code (e.g. <code>PRF-VND-...</code>) from a freelancer or SocialRaba worker.</p>
                    <form action="{{ route('admin.freelancers') }}" method="GET" class="flex gap-2">
                        <input type="text" name="proof" value="{{ $proofSearch }}" placeholder="PRF-..." class="flex-1 bg-slate-950 border border-slate-700 text-white rounded-xl p-2.5 text-sm">
                        <button type="submit" class="px-4 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-xl text-sm">Find</button>
                    </form>
                </div>
            </div>

            <!-- Vendor Submissions -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="p-6 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Submitted Vendors Review Queue</h3>
                </div>
                <div class="divide-y divide-slate-800">
                    @forelse($vendors as $vendor)
                        <div class="p-6 flex flex-col lg:flex-row justify-between gap-6">
                            <div class="flex gap-4">
                                @if($vendor->coverUrl())
                                    <img src="{{ $vendor->coverUrl() }}" alt="{{ $vendor->business_name }}" class="w-20 h-20 rounded-xl object-cover border border-slate-700 shrink-0">
                                @endif
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-white text-lg">{{ $vendor->business_name }}</span>
                                        <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $vendor->onboarding_status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($vendor->onboarding_status === 'rejected' ? 'bg-red-500/20 text-red-300' : 'bg-amber-500/20 text-amber-300') }}">
                                            {{ ucwords(str_replace('_', ' ', $vendor->onboarding_status)) }}
                                        </span>
                                        <span class="text-xs font-mono text-cyan-300 bg-slate-800 px-2 py-0.5 rounded">{{ $vendor->proof_code }}</span>
                                    </div>
                                    <div class="text-xs text-slate-400 mt-1">
                                        Category: {{ $vendor->category->name ?? 'N/A' }} • Location: {{ $vendor->location }} • Base Price: ₦{{ number_format((float) $vendor->base_price, 2) }}
                                    </div>
                                    <div class="text-xs text-slate-300 mt-1">
                                        Phone: {{ $vendor->contact_phone }} • Email: {{ $vendor->contact_email }} • Link: {{ $vendor->website_or_social }}
                                    </div>
                                    <div class="text-xs text-slate-400 mt-1">
                                        Scout: <strong class="text-white">{{ $vendor->freelancer->name ?? 'Unknown' }}</strong> ({{ $vendor->freelancer->scout_code ?? 'N/A' }})
                                    </div>
                                    <p class="text-sm text-slate-300 mt-2">{{ $vendor->description }}</p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 shrink-0 min-w-[220px]">
                                @if($vendor->onboarding_status !== 'approved')
                                    <form action="{{ route('admin.freelancers.vendors.approve', $vendor) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl transition">
                                            Approve &amp; Pay ₦{{ number_format($settings['vendor_bonus'], 2) }}
                                        </button>
                                    </form>
                                @endif
                                @if($vendor->onboarding_status !== 'rejected')
                                    <form action="{{ route('admin.freelancers.vendors.reject', $vendor) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <input type="text" name="rejection_reason" required placeholder="Rejection reason..." class="flex-1 bg-slate-950 border border-slate-700 text-white rounded-lg px-2.5 py-1.5 text-xs">
                                        <button type="submit" class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/30 text-xs font-bold rounded-lg transition">
                                            Reject
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-500 text-sm">No freelancer-submitted vendors found.</div>
                    @endforelse
                </div>
                <div class="p-4 border-t border-slate-800">{{ $vendors->links() }}</div>
            </div>

            <!-- Onboarded Events -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="p-6 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Freelancer-Onboarded Events</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-950/60 text-slate-400 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-3">Event</th>
                                <th class="px-6 py-3">Proof / Scout</th>
                                <th class="px-6 py-3">Type &amp; RSVPs</th>
                                <th class="px-6 py-3 text-right">Freelancer Earned</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse($events as $event)
                                @php
                                    $isPaid = $event->tickets->contains(fn ($t) => (float) $t->price > 0);
                                    $earned = $event->freelancerEarnings->where('status', 'approved')->sum('amount');
                                @endphp
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-white">{{ $event->title }}</div>
                                        <div class="text-xs text-slate-400">{{ $event->claimed_at ? 'Claimed by organizer' : 'Unclaimed' }} {{ $event->organizer_email ? '(' . $event->organizer_email . ')' : '' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-mono text-xs text-cyan-300">{{ $event->proof_code }}</div>
                                        <div class="text-xs text-slate-400">{{ $event->freelancer->name ?? 'N/A' }} ({{ $event->freelancer->scout_code ?? '' }})</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 rounded text-xs {{ $isPaid ? 'bg-indigo-500/20 text-indigo-300' : 'bg-slate-800 text-slate-300' }}">{{ $isPaid ? 'Paid' : 'Free' }}</span>
                                        <span class="text-xs text-slate-400 ml-2">{{ $event->guests_count }} RSVPs</span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-400">₦{{ number_format($earned, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">No freelancer-onboarded events found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-800">{{ $events->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
