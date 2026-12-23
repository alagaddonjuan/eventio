<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Enter the 6-digit verification code we emailed to you, or click the verification link in that email.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new 6-digit verification code and link have been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.verify-code') }}" class="mb-6">
        @csrf
        <div>
            <x-input-label for="code" :value="__('6-Digit Verification Code')" />
            <x-text-input id="code" class="block mt-1 w-full tracking-[0.35em] text-center font-bold text-lg" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="000000" required autofocus />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-primary-button class="w-full justify-center">
                {{ __('Verify Email Code') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
