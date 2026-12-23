<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Mail\WelcomeHostEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('login')->with('error', 'Google sign-in is not configured.');
        }

        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            if ($request->filled('error') || !$request->has('code')) {
                return redirect()->route('login')->with('error', 'Google authentication was cancelled.');
            }

            $expectedState = session()->pull('google_oauth_state');
            $actualState = (string) $request->input('state', '');
            if (!$expectedState || !$actualState || !hash_equals($expectedState, $actualState)) {
                return redirect()->route('login')->with('error', 'Invalid OAuth state. Please try signing in again.');
            }

            // 1. Exchange code for access token
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
                'code' => $request->code,
            ]);

            if (!$response->successful()) {
                throw new \Exception('Failed to get access token from Google.');
            }

            $accessToken = $response->json('access_token');

            // 2. Fetch user information
            $userResponse = Http::withToken($accessToken)->get('https://www.googleapis.com/oauth2/v3/userinfo');
            
            if (!$userResponse->successful()) {
                throw new \Exception('Failed to fetch user info from Google.');
            }

            $googleUser = $userResponse->json();

            if (empty($googleUser['email']) || empty($googleUser['email_verified'])) {
                return redirect()->route('login')->with('error', 'Your Google account email must be verified to sign in.');
            }

            // 3. Find or Create User
            $user = User::where('google_id', $googleUser['sub'])->orWhere('email', $googleUser['email'])->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser['name'] ?? $googleUser['email'],
                    'email' => $googleUser['email'],
                    'google_id' => $googleUser['sub'],
                    'password' => Hash::make(Str::random(24)),
                ]);
                $user->forceFill(['email_verified_at' => now()])->save();

                // Dispatch Welcome Email for new users
                Mail::to($user->email)->send(new WelcomeHostEmail($user));

                app(\App\Services\AdminNotificationService::class)->notify(
                    "New Host Signup: {$user->name}",
                    'New User Registered (Google)',
                    "{$user->name} just signed up with Google.",
                    [
                        'Name' => $user->name,
                        'Email' => $user->email,
                        'Method' => 'Google OAuth',
                    ],
                    route('admin.dashboard'),
                    'View Admin Dashboard'
                );
            } else {
                $updates = [];
                if (!$user->google_id) {
                    $updates['google_id'] = $googleUser['sub'];
                }
                if (!$user->email_verified_at) {
                    $updates['email_verified_at'] = now();
                }
                if (!empty($updates)) {
                    $user->forceFill($updates)->save();
                }
            }

            Auth::login($user);

            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Authentication failed. Please try again.');
        }
    }
}
