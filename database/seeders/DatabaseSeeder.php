<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // ADMIN
        // =========================

        User::updateOrCreate(
            [
                'email' => 'admin@lifemedia.test',
            ],
            [
                'name' => 'Administrator',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // =========================
        // USER
        // =========================

        User::updateOrCreate(
            [
                'email' => 'user@lifemedia.test',
            ],
            [
                'name' => 'User Demo',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // =========================
        // PETUGAS
        // =========================

        User::updateOrCreate(
            [
                'email' => 'petugas@lifemedia.test',
            ],
            [
                'name' => 'Petugas Demo',
                'phone' => '081234567892',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );
            $this->call([
            EmergencyUnitSeeder::class,
        ]);
    }
}