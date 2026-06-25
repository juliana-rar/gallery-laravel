<?php

namespace Database\Seeders;

use App\Models\SiteSettings;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure the singleton settings row exists.
        SiteSettings::current();

        // Default admin account (change the password after first login).
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('admin1234'),
                'is_staff' => true,
                'is_superuser' => true,
                'is_active' => true,
            ]
        );
    }
}
