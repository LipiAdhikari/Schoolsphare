<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Creates the first administrator from ADMIN_EMAIL and ADMIN_PASSWORD, for hosts
 * without shell access. Does nothing once any administrator exists.
 */
class BootstrapAdmin extends Command
{
    protected $signature = 'admin:bootstrap';

    protected $description = 'Create the first administrator if none exists';

    public function handle(): int
    {
        if (User::where('role', 'admin')->exists()) {
            $this->info('An administrator already exists.');

            return self::SUCCESS;
        }

        $email = strtolower(trim((string) config('app.bootstrap_admin.email')));
        $password = (string) config('app.bootstrap_admin.password');

        if ($email === '' || $password === '') {
            $this->warn('No administrator exists. Set ADMIN_EMAIL and ADMIN_PASSWORD to create one.');

            return self::SUCCESS;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            $this->error('ADMIN_EMAIL must be valid and ADMIN_PASSWORD at least 12 characters.');

            return self::FAILURE;
        }

        // Never promote an existing account: anyone may have signed up with this email.
        if (User::where('email', $email)->exists()) {
            $this->error('ADMIN_EMAIL already belongs to a non-administrator account.');

            return self::FAILURE;
        }

        $admin = new User([
            'name' => 'School Administrator',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'status' => 'active',
        ]);
        $admin->email_verified_at = now();
        $admin->save();

        $this->info('Administrator created.');

        return self::SUCCESS;
    }
}
