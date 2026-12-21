<?php

namespace App\Services;

use App\Mail\AdminNotificationEmail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminNotificationService
{
    /**
     * Send an immediate email alert to all admin users without breaking the caller on failure.
     */
    public function notify(
        string $subjectLine,
        string $heading,
        string $summary,
        array $details = [],
        ?string $actionUrl = null,
        ?string $actionLabel = null
    ): void {
        try {
            $adminEmails = User::where('is_admin', true)
                ->whereNotNull('email')
                ->pluck('email')
                ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
                ->unique()
                ->values()
                ->all();

            if (empty($adminEmails)) {
                Log::warning('AdminNotificationService: No admin email recipients found.', [
                    'subject' => $subjectLine,
                ]);
                return;
            }

            Mail::to($adminEmails)->send(new AdminNotificationEmail(
                $subjectLine,
                $heading,
                $summary,
                $details,
                $actionUrl,
                $actionLabel
            ));
        } catch (\Throwable $e) {
            Log::error('AdminNotificationService failed to send admin alert.', [
                'subject' => $subjectLine,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
