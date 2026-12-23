<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailWithCode extends VerifyEmail
{
    public function __construct(public string $code)
    {
    }

    /**
     * Build the mail representation of the notification with both a 6-digit code and a verification link.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify Your Eventio Email Address')
            ->greeting('Hello ' . ($notifiable->name ?? 'there') . '!')
            ->line('Use the 6-digit verification code below to verify your email address:')
            ->line('**' . $this->code . '**')
            ->line('This code expires in 15 minutes.')
            ->action('Or Click Here to Verify Email', $verificationUrl)
            ->line('If you did not create an account on Eventio, no further action is required.');
    }
}
