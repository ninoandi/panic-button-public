<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            // Identitas perangkat
            $table->string('device_code')->unique();

            $table->string('device_name');

            $table->string('device_type')->default('panic_button');

            // Informasi lokasi
            $table->string('location')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();

            $table->decimal('longitude', 10, 7)->nullable();

            // Status perangkat
            $table->enum('status', [
                'online',
                'offline',
                'maintenance',
                'inactive',
            ])->default('offline');

            // Informasi koneksi
            $table->timestamp('last_online')->nullable();

            // Path Firebase
            $table->string('firebase_path')->nullable();

            // Status aktivasi
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};