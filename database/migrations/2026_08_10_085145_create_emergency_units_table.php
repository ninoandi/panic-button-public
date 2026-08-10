<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_units', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->enum('type', [
                'rumah_sakit',
                'polisi',
                'damkar',
                'klinik',
                'puskesmas',
                'lainnya',
            ]);

            $table->string('phone')->nullable();

            $table->string('address')->nullable();

            $table->decimal('latitude', 10, 7);

            $table->decimal('longitude', 10, 7);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_units');
    }
};