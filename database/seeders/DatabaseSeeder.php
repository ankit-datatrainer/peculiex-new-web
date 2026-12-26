<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ----------------------- Super admin account ----------------------- */
        // firstOrCreate so running the seeder again never resets a changed password
        User::firstOrCreate(
            ['email' => 'support@rankmetricmedia.com'],
            [
                'name' => 'Rank Metric Media',
                'password' => Str::password(32),
                'role' => User::ROLE_SUPER_ADMIN,
                'title' => 'Super Administrator',
                'bio' => 'The team behind Rank Metric Media — building growth systems for ambitious brands.',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            SettingsSeeder::class,
            SeoPageSeeder::class,
            BlogSeeder::class,
        ]);
    }
}
