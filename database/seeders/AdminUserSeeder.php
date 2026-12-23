<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Default admin account. Override the credentials with
     * ADMIN_EMAIL / ADMIN_PASSWORD in .env for anything other than local dev.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@novalink.local');

        User::firstOrCreate(
            ['email' => $email],
            [
                'name'     => 'NovaLink Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'role'     => 'admin',
            ]
        );

        $this->command?->info("✓ Admin user ready. Login: {$email}");
    }
}
