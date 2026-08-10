<?php

namespace Database\Seeders;

use App\Models\EmergencyUnit;
use Illuminate\Database\Seeder;

class EmergencyUnitSeeder extends Seeder
{
    public function run(): void
    {
        EmergencyUnit::updateOrCreate(
            [
                'name' => 'Rumah Sakit Demo',
            ],
            [
                'type' => 'rumah_sakit',
                'phone' => '0331123456',
                'address' => 'Jember',
                'latitude' => -8.1723000,
                'longitude' => 113.7006000,
                'is_active' => true,
            ]
        );

        EmergencyUnit::updateOrCreate(
            [
                'name' => 'Polsek Demo',
            ],
            [
                'type' => 'polisi',
                'phone' => '110',
                'address' => 'Jember',
                'latitude' => -8.1700000,
                'longitude' => 113.7030000,
                'is_active' => true,
            ]
        );

        EmergencyUnit::updateOrCreate(
            [
                'name' => 'Damkar Demo',
            ],
            [
                'type' => 'damkar',
                'phone' => '113',
                'address' => 'Jember',
                'latitude' => -8.1750000,
                'longitude' => 113.7050000,
                'is_active' => true,
            ]
        );

        EmergencyUnit::updateOrCreate(
            [
                'name' => 'Puskesmas Demo',
            ],
            [
                'type' => 'puskesmas',
                'phone' => '0331123457',
                'address' => 'Jember',
                'latitude' => -8.1680000,
                'longitude' => 113.6980000,
                'is_active' => true,
            ]
        );
    }
}