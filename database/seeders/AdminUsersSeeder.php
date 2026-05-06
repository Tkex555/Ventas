<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@ventas.local')],
            [
                'name' => env('ADMIN_NAME', 'Admin'),
                'password' => env('ADMIN_PASSWORD', 'admin12345'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => env('SUPERADMIN_EMAIL', 'superadmin@ventas.local')],
            [
                'name' => env('SUPERADMIN_NAME', 'SuperAdmin'),
                'password' => env('SUPERADMIN_PASSWORD', 'superadmin12345'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]
        );
    }
}

