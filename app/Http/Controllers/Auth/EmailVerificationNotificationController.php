<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            $redirect = route('dashboard', absolute: false);
            return $request->expectsJson()
                ? response()->json(['status' => 'already-verified', 'redirect' => $redirect])
                : redirect()->intended($redirect);
        }

        $request->user()->sendEmailVerificationNotification();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'verification-link-sent',
                'message' => 'A new 6-digit verification code and link have been sent to your email.',
            ]);
        }

        return back()->with('status', 'verification-link-sent');
    }
}
