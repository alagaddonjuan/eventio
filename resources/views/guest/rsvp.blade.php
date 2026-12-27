<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $hasPaidTickets ? 'Tickets' : 'RSVP' }} - {{ $event->title }}</title>
    <link rel="canonical" href="{{ url()->current() }}">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Event",
        "name": {{ json_encode($event->title) }},
        "startDate": {{ json_encode($event->zonedEventDate()?->toIso8601String()) }},
        "eventStatus": "https://schema.org/EventScheduled",
        "location": {
            "@type": "Place",
            "name": {{ json_encode($event->venue_name) }}
        },
        "url": "{{ url()->current() }}"
    }
    </script>
    
    <!-- Standard SEO Meta Tags -->
    <meta name="description" content="{{ $hasPaidTickets ? 'Get tickets for ' . $event->title : 'You\'ve been invited to ' . $event->title . '. RSVP now and view event details.' }}">
    <meta name="keywords" content="rsvp, event invitation, {{ $event->title }}, attend">
    <meta name="author" content="{{ config('app.name', 'Laravel') }}">

    <!-- Open Graph (Facebook/LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="RSVP - {{ $event->title }}">
    <meta property="og:description" content="You've been invited to {{ $event->title }}. RSVP now and view event details.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="RSVP - {{ $event->title }}">
    <meta name="twitter:description" content="You've been invited to {{ $event->title }}. RSVP now and view event details.">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!$hasPaidTickets && config('services.recaptcha.site_key'))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <style>
        :root {
            --theme-color: {{ $event->theme_color ?? '#0ea5e9' }};
        }
        .btn-theme {
            background-color: var(--theme-color);
            box-shadow: 0 10px 25px -5px {{ $event->theme_color ?? '#0ea5e9' }}80;
        }
        .text-theme { color: var(--theme-color); }
        .border-theme { border-color: var(--theme-color); }
        .peer:checked ~ .peer-checked-theme {
            border-color: var(--theme-color);
            background-color: {{ $event->theme_color ?? '#0ea5e9' }}18;
            color: var(--theme-color);
        }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen flex flex-col font-sans items-center justify-center p-4" style="background-color: {{ $event->theme_color ?? '#0ea5e9' }}15;">
    
    <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.1)] p-8 w-full max-w-md mx-auto relative overflow-hidden border border-white">
        <div class="absolute top-0 left-0 w-full h-2.5" style="background-color: {{ $event->theme_color ?? '#0ea5e9' }}"></div>

        @if($event->banner_image)
        <div class="-mx-8 -mt-8 mb-6 h-44 overflow-hidden bg-slate-100">
            <img src="{{ $event->bannerUrl() }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
        </div>
        @endif

        <div class="text-center mb-8 {{ $event->banner_image ? '' : 'mt-4' }}">
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-2">{{ $event->title }}</h1>
            <div class="flex items-center justify-center text-slate-500 font-medium text-sm mb-1">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                {{ $event->venue_name }}
            </div>
            <div class="flex items-center justify-center text-slate-500 font-medium text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ \Carbon\Carbon::parse($event->event_date)->format('l, F j, Y g:i A') }}
                @if($event->timezone)
                    <span class="ml-1 text-xs text-slate-400">({{ $event->timezone }})</span>
                @endif
            </div>
            @if($event->description)
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $event->description }}</p>
            @endif
            @if($event->manual_directions)
            <div class="mt-4 p-4 bg-slate-50 rounded-xl border border-slate-100 text-left">
                <div class="flex items-center text-slate-700 font-semibold mb-2 text-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    Directions
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $event->manual_directions }}</p>
            </div>
            @endif
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg text-center mb-6 font-semibold">
                {{ session('success') }}
            </div>
        @else
            @if (session('error'))
                <div class="bg-amber-100 border border-amber-300 text-amber-800 px-4 py-3 rounded-lg mb-6 text-sm font-medium" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <ul class="list-disc pl-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($isPastEvent ?? false)
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 mb-2">Event Ended</h2>
                    <p class="text-slate-500">This event has already taken place. Ticket sales and RSVPs are now closed.</p>
                </div>
            @elseif($isSoldOut)
                @if($event->allow_waitlist)
                    <div class="text-center mb-6">
                        <span class="inline-block bg-orange-100 text-orange-700 font-bold px-3 py-1 rounded-full text-sm mb-3">Sold Out</span>
                        <h2 class="text-xl font-bold text-slate-800 mb-2">Join the Waitlist</h2>
                        <p class="text-slate-500 text-sm">Tickets are currently sold out. Join the waitlist and we'll notify you if a spot opens up!</p>
                    </div>
                    
                    <form action="{{ route('guest.waitlist', $event->tracking_access_token, false) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="e.g. John Doe">
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="john@example.com">
                        </div>
                        <button type="submit" class="w-full text-white font-bold text-lg py-4 px-6 rounded-2xl bg-orange-500 hover:bg-orange-600 shadow-[0_10px_25px_-5px_rgba(249,115,22,0.5)] transition-transform hover:scale-[1.02] active:scale-[0.98]">
                            Join Waitlist
                        </button>
                    </form>
                @else
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-2">Sold Out</h2>
                        <p class="text-slate-500">Unfortunately, this event has reached its maximum capacity.</p>
                    </div>
                @endif
            @else
                <form action="{{ route('guest.store', $event->tracking_access_token, false) }}" method="POST">
                    @csrf
                    <div class="mb-5">
                        <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-2">{{ $hasPaidTickets ? 'Number of Tickets' : 'How many people are attending?' }}</label>
                        <select id="quantity" name="quantity" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50">
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $hasPaidTickets ? ($i == 1 ? 'Ticket' : 'Tickets') : ($i == 1 ? 'Person' : 'People') }}</option>
                            @endfor
                        </select>
                    </div>

                    <div id="guests-container">
                        <div class="guest-entry mb-5 p-4 border border-slate-100 rounded-xl bg-white shadow-sm">
                            <h3 class="font-bold text-sm text-slate-800 mb-3 guest-title">{{ $hasPaidTickets ? 'Ticket Holder 1 (Primary Contact)' : 'Guest 1 (Primary Contact)' }}</h3>
                            <div class="mb-3">
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
                                <input type="text" name="names[]" value="{{ old('names.0') }}" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="e.g. John Doe">
                            </div>
                            <div class="mb-3">
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                                <input type="email" name="emails[]" value="{{ old('emails.0') }}" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="john@example.com">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">WhatsApp / Phone Number {{ $hasPaidTickets ? '*' : '(Optional)' }}</label>
                                <input type="tel" name="phones[]" value="{{ old('phones.0') }}" {{ $hasPaidTickets ? 'required' : '' }} class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="e.g. +234 801 234 5678">
                            </div>
                            
                            @if($customQuestions && $customQuestions->count() > 0)
                                <div class="mt-4 pt-4 border-t border-slate-100">
                                    @foreach($customQuestions as $question)
                                        <div class="mb-3">
                                            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ $question->question_text }}{{ $question->is_required ? ' *' : '' }}</label>
                                            @if($question->question_type === 'select' && $question->options)
                                                <select name="answers[0][{{ $question->id }}]" {{ $question->is_required ? 'required' : '' }} class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50">
                                                    <option value="">Select an option</option>
                                                    @foreach($question->options as $option)
                                                        <option value="{{ $option }}">{{ $option }}</option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="text" name="answers[0][{{ $question->id }}]" {{ $question->is_required ? 'required' : '' }} class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($hasPaidTickets)
                        <input type="hidden" name="rsvp_status" value="attending">
                    @else
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Are you attending?</label>
                        <div class="flex gap-4">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="rsvp_status" value="attending" class="peer sr-only" required>
                                <div class="text-center py-3 px-4 rounded-xl border border-slate-200 peer-checked-theme font-semibold transition-all">
                                    Yes, I'll be there
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="rsvp_status" value="declined" class="peer sr-only" required>
                                <div class="text-center py-3 px-4 rounded-xl border border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-600 font-semibold transition-all">
                                    No, I can't make it
                                </div>
                            </label>
                        </div>
                    </div>
                    @endif

                    @if($event->tickets->count() > 0)
                    <div class="mb-8" id="ticketSelectionContainer">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Select a Ticket</label>
                        <div class="space-y-3">
                            @foreach($event->tickets as $idx => $ticket)
                            <label class="flex items-center p-4 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition peer-checked:border-theme peer-checked:bg-theme/5">
                                <input type="radio" name="ticket_id" value="{{ $ticket->id }}" data-price="{{ (float) $ticket->price }}" class="mr-3 h-4 w-4 text-theme focus:ring-theme" {{ ($hasPaidTickets && $idx === 0) ? 'checked' : '' }} required>
                                <div class="flex-1 flex justify-between items-center">
                                    <span class="font-bold text-slate-800">{{ $ticket->name }}</span>
                                    <span class="font-semibold text-sm {{ $ticket->type === 'free' ? 'text-green-600' : 'text-slate-800' }}">
                                        @if($ticket->type === 'free')
                                            Free
                                        @else
                                            {{ $event->currencySymbol() }}{{ number_format($ticket->price, 2) }}
                                        @endif
                                    </span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!$hasPaidTickets && config('services.recaptcha.site_key'))
                    <div class="mb-8">
                        <div class="g-recaptcha flex justify-center" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                    </div>
                    @endif

                    <button type="submit" id="checkout-submit-btn" class="w-full text-white font-bold text-lg py-4 px-6 rounded-2xl btn-theme transition-transform hover:scale-[1.02] active:scale-[0.98]">
                        {{ $hasPaidTickets ? 'Buy Ticket' : 'Send RSVP' }}
                    </button>
                </form>
            @endif
        @endif
    </div>

    <script>
        // Only show ticket selection if they select "attending"
        document.querySelectorAll('input[name="rsvp_status"]').forEach((elem) => {
            elem.addEventListener("change", function(event) {
                var item = event.target.value;
                var container = document.getElementById('ticketSelectionContainer');
                var ticketInputs = document.querySelectorAll('input[name="ticket_id"]');
                
                // Show/hide quantity
                var qtyContainer = document.getElementById('quantity').closest('.mb-5');
                
                if(container) {
                    if(item === 'attending') {
                        container.style.display = 'block';
                        ticketInputs.forEach(input => input.required = true);
                        if(qtyContainer) qtyContainer.style.display = 'block';
                    } else {
                        container.style.display = 'none';
                        ticketInputs.forEach(input => input.required = false);
                        if(qtyContainer) qtyContainer.style.display = 'none';
                        
                        // Reset to 1 guest if declined
                        document.getElementById('quantity').value = '1';
                        document.getElementById('quantity').dispatchEvent(new Event('change'));
                    }
                }
            });
        });

        // Handle quantity change
        const customQuestions = @json($customQuestions ?? []);
        
        function generateCustomQuestionsHtml(guestIndex) {
            if (!customQuestions || customQuestions.length === 0) return '';
            
            let html = '<div class="mt-4 pt-4 border-t border-slate-100">';
            customQuestions.forEach(q => {
                html += `<div class="mb-3">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">${q.question_text}${q.is_required ? ' *' : ''}</label>`;
                
                if (q.question_type === 'select' && q.options) {
                    html += `<select name="answers[${guestIndex}][${q.id}]" ${q.is_required ? 'required' : ''} class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50">
                        <option value="">Select an option</option>`;
                    q.options.forEach(opt => {
                        html += `<option value="${opt}">${opt}</option>`;
                    });
                    html += `</select>`;
                } else {
                    html += `<input type="text" name="answers[${guestIndex}][${q.id}]" ${q.is_required ? 'required' : ''} class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50">`;
                }
                html += `</div>`;
            });
            html += '</div>';
            return html;
        }

        document.getElementById('quantity').addEventListener('change', function(e) {
            const qty = parseInt(e.target.value);
            const container = document.getElementById('guests-container');
            const currentCount = container.children.length;

            if (qty > currentCount) {
                // Add more guests
                for (let i = currentCount + 1; i <= qty; i++) {
                    const guestIndex = i - 1;
                    const questionsHtml = generateCustomQuestionsHtml(guestIndex);
                    
                    const guestHtml = `
                    <div class="guest-entry mb-5 p-4 border border-slate-100 rounded-xl bg-white shadow-sm" id="guest-${i}">
                        <h3 class="font-bold text-sm text-slate-800 mb-3 guest-title">Guest ${i}</h3>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Name</label>
                            <input type="text" name="names[]" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="e.g. Guest ${i}">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                            <input type="email" name="emails[]" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="guest${i}@example.com">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">WhatsApp / Phone Number (Optional)</label>
                            <input type="tel" name="phones[]" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-theme/50 focus:border-theme transition-colors text-slate-900 bg-slate-50" placeholder="e.g. +234 801 234 5678">
                        </div>
                        ${questionsHtml}
                    </div>`;
                    container.insertAdjacentHTML('beforeend', guestHtml);
                }
            } else if (qty < currentCount) {
                // Remove excess guests
                for (let i = currentCount; i > qty; i--) {
                    container.lastElementChild.remove();
                }
            }
            updateCheckoutButton();
        });

        const isPaidEvent = @json($hasPaidTickets ?? false);
        const currencySymbol = @json($event->currencySymbol());

        function updateCheckoutButton() {
            const btn = document.getElementById('checkout-submit-btn');
            if (!btn || !isPaidEvent) return;

            const selectedTicket = document.querySelector('input[name="ticket_id"]:checked');
            const qty = parseInt(document.getElementById('quantity')?.value || '1', 10);
            if (!selectedTicket) {
                btn.textContent = 'Buy Ticket';
                return;
            }

            const price = parseFloat(selectedTicket.dataset.price || '0');
            if (price > 0) {
                const total = (price * qty).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                btn.textContent = `Pay ${currencySymbol}${total}`;
            } else {
                btn.textContent = 'Get Free Ticket';
            }
        }

        document.querySelectorAll('input[name="ticket_id"]').forEach((radio) => {
            radio.addEventListener('change', updateCheckoutButton);
        });
        updateCheckoutButton();
    </script>
    
    @if($event->affiliateProgram && $event->affiliateProgram->is_active)
        <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.1)] p-6 w-full max-w-md mx-auto relative overflow-hidden border border-white mt-6 text-center">
            <h3 class="text-lg font-bold text-slate-800 mb-2">Promote & Earn!</h3>
            <p class="text-sm text-slate-500 mb-4">Earn a {{ $event->affiliateProgram->commission_percentage }}% commission on every ticket sold through your unique link.</p>
            
            <form action="{{ route('promoter.join', $event) }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-indigo-600 border-2 border-indigo-600 font-bold text-sm py-2 px-4 rounded-xl hover:bg-indigo-50 transition-colors">
                    Become a Promoter
                </button>
            </form>
        </div>
    @endif
    
    <div class="mt-8 text-center text-xs font-medium" style="color: {{ $event->theme_color ?? '#0ea5e9' }}90;">
        &copy; {{ date('Y') }} {{ config('app.name', 'Eventio') }}. Powered by <a href="https://q4iltd.com" target="_blank" class="font-bold hover:underline">Q4I</a><br>
        <div class="mt-2 flex items-center justify-center space-x-3">
            <a href="{{ route('terms') }}" class="hover:underline">Terms & Conditions</a>
            <span style="opacity: 0.5;">|</span>
            <a href="{{ route('privacy') }}" class="hover:underline">Privacy Policy</a>
        </div>
    </div>
</body>
</html>
