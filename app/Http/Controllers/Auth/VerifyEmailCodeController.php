<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailCodeController extends Controller
{
    /**
     * Verify the authenticated user's email using a 6-digit verification code.
     */
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->verifiedResponse($request);
        }

        if (
            !$user->email_verification_code ||
            !$user->email_verification_code_expires_at ||
            $user->email_verification_code_expires_at->isPast()
        ) {
            return $this->failedResponse($request, 'Your verification code has expired. Please request a new one.');
        }

        if (!hash_equals($user->email_verification_code, hash('sha256', $validated['code']))) {
            return $this->failedResponse($request, 'Invalid verification code. Please check your email and try again.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        $user->forceFill([
            'email_verification_code' => null,
            'email_verification_code_expires_at' => null,
        ])->save();

        return $this->verifiedResponse($request);
    }

    private function verifiedResponse(Request $request): RedirectResponse|JsonResponse
    {
        $redirectUrl = route('dashboard', absolute: false) . '?verified=1';

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'verified',
                'message' => 'Email verified successfully.',
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect()->intended($redirectUrl);
    }

    private function failedResponse(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => $message,
                'errors' => ['code' => [$message]],
            ], 422);
        }

        return back()->withErrors(['code' => $message]);
    }
}
