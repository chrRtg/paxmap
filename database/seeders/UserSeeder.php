<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Two users only: the backend administrator and the guest.
 *
 * CHANGE THE PASSWORD of "admin" right after the first login, it is public.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['name' => 'admin'],
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('super-secret'),
                'email_verified_at' => now(),
            ],
        );
        $admin->assignRole(['super_admin', 'panel_user']);

        // The guest cannot log in to the backend: its password is random and unknown.
        $guest = User::firstOrCreate(
            ['name' => 'guest'],
            [
                'email' => 'guest@example.com',
                'password' => Hash::make(Str::random(40)),
                'email_verified_at' => now(),
            ],
        );
        $guest->assignRole('guest');
    }
}
