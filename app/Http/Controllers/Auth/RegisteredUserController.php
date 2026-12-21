<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        if (config('services.recaptcha.site_key')) {
            $rules['g-recaptcha-response'] = ['required', new \App\Rules\Recaptcha()];
        }

        $request->validate($rules);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeHostEmail($user));

        app(\App\Services\AdminNotificationService::class)->notify(
            "New Host Signup: {$user->name}",
            'New User Registered',
            "{$user->name} just registered a new Eventio account.",
            [
                'Name' => $user->name,
                'Email' => $user->email,
                'Method' => 'Email & Password',
            ],
            route('admin.dashboard'),
            'View Admin Dashboard'
        );

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
