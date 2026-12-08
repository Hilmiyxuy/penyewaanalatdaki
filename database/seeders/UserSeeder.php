<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sagaraoutdoor.com'],
            [
                'name' => 'Owner Sagara Outdoor',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'SagaraAdmin!2026')),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf@sagaraoutdoor.com'],
            [
                'name' => 'Staf Konter Sagara',
                'password' => Hash::make(env('SEED_STAFF_PASSWORD', 'SagaraStaf!2026')),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );
    }
}
