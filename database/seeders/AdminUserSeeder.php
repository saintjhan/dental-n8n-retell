<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates the clinic's admin login.
     * Change the email/password below (or better, set them via env vars)
     * before running in a real environment.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@brightsmile.com')],
            [
                'name' => 'Clinic Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'change-this-password')),
                'email_verified_at' => now(),
            ]
        );
    }
}
