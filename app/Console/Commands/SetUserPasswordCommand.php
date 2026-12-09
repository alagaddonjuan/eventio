<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SetUserPasswordCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:set-password {email} {--password=} {--admin : Also grant admin access and verify email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set or reset a user password via CLI (useful when email reset or OAuth is unavailable)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            $this->error("User with email {$email} was not found.");
            return self::FAILURE;
        }

        $password = $this->option('password');
        if (!$password) {
            $password = $this->secret('Enter the new password (minimum 8 characters)');
            $confirm = $this->secret('Confirm the new password');

            if ($password !== $confirm) {
                $this->error('Passwords do not match.');
                return self::FAILURE;
            }
        }

        if (strlen((string) $password) < 8) {
            $this->error('Password must be at least 8 characters long.');
            return self::FAILURE;
        }

        $user->password = Hash::make($password);
        $user->is_suspended = false;
        if (!$user->email_verified_at) {
            $user->email_verified_at = now();
        }
        if ($this->option('admin')) {
            $user->is_admin = true;
        }
        $user->save();

        $this->info("Password updated for {$user->name} ({$user->email})." . ($user->is_admin ? ' Admin access active.' : ''));

        return self::SUCCESS;
    }
}
