<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight">
            {{ $type === 'vendor' ? 'Claim Vendor Profile' : 'Claim Event Ownership' }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-950 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 px-4">
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 text-red-300 rounded-2xl">{{ session('error') }}</div>
            @endif

            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 shadow-2xl">
                @if($type === 'vendor')
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/20 text-indigo-300 mb-3">Marketplace Vendor</span>
                    <h3 class="text-2xl font-bold text-white mb-2">{{ $record->business_name }}</h3>
                    <p class="text-sm text-slate-400 mb-6">{{ $record->description }}</p>

                    <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 space-y-2 text-sm text-slate-300 mb-6">
                        <div><strong>Category:</strong> {{ $record->category->name ?? 'N/A' }}</div>
                        <div><strong>Location:</strong> {{ $record->location }}</div>
                        <div><strong>Phone:</strong> {{ $record->contact_phone }}</div>
                        <div><strong>Email:</strong> {{ $record->contact_email }}</div>
                        <div><strong>Onboarded by:</strong> {{ $record->freelancer->name ?? 'Eventio Scout' }}</div>
                    </div>

                    @if($record->claimed_at)
                        <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 rounded-xl text-sm">
                            This vendor profile has already been claimed on {{ $record->claimed_at->format('M d, Y') }}.
                        </div>
                    @else
                        <form action="{{ route('claim.vendor.store', $token) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3 px-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg transition">
                                Claim Ownership of This Vendor Profile
                            </button>
                        </form>
                    @endif
                @else
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-cyan-500/20 text-cyan-300 mb-3">Event Ownership Transfer</span>
                    <h3 class="text-2xl font-bold text-white mb-2">{{ $record->title }}</h3>
                    <p class="text-sm text-slate-400 mb-6">{{ $record->description }}</p>

                    <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 space-y-2 text-sm text-slate-300 mb-6">
                        <div><strong>Venue:</strong> {{ $record->venue_name }}</div>
                        <div><strong>Date:</strong> {{ $record->event_date?->format('M d, Y g:i A') }}</div>
                        <div><strong>Tickets:</strong> {{ $record->tickets->count() }} tier(s)</div>
                        <div><strong>Onboarded by:</strong> {{ $record->freelancer->name ?? 'Eventio Scout' }}</div>
                    </div>

                    @if($record->claimed_at)
                        <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 rounded-xl text-sm">
                            This event has already been claimed on {{ $record->claimed_at->format('M d, Y') }}.
                        </div>
                    @else
                        <form action="{{ route('claim.event.store', $token) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3 px-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg transition">
                                Claim Ownership of This Event
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
