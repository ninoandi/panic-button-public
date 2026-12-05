<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panic_reports', function (Blueprint $table) {
            $table->id();

            // User yang membuat laporan
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Informasi kejadian
            $table->string('incident_type');

            $table->text('description');

            // Tingkat kedaruratan
            $table->enum('emergency_level', [
                'rendah',
                'sedang',
                'tinggi',
                'kritis'
            ])->default('sedang');

            // Lokasi GPS
            $table->decimal('latitude', 10, 7)->nullable();

            $table->decimal('longitude', 10, 7)->nullable();

            // Alamat/lokasi yang berhasil didapat
            $table->string('location')->nullable();

            // Foto kejadian
            $table->string('photo')->nullable();

            // Status penanganan
            $table->enum('status', [
                'pending',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('pending');

            // Prioritas yang ditentukan admin
            $table->enum('priority', [
                'rendah',
                'sedang',
                'tinggi',
                'kritis'
            ])->default('sedang');

            // Waktu laporan dibuat
            $table->timestamp('reported_at')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panic_reports');
    }
};