<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Equivalent of Django's `createsuperuser`.
 *   php artisan app:create-admin <username> <email> <password>
 */
class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin {username} {email} {password}';

    protected $description = 'Create an admin (superuser) account';

    public function handle(): int
    {
        $user = User::updateOrCreate(
            ['email' => $this->argument('email')],
            [
                'username' => $this->argument('username'),
                'password' => Hash::make($this->argument('password')),
                'is_staff' => true,
                'is_superuser' => true,
                'is_active' => true,
            ]
        );

        $this->info("Admin user '{$user->username}' ready.");

        return self::SUCCESS;
    }
}
