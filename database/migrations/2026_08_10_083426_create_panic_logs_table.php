<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panic_logs', function (Blueprint $table) {
            $table->id();

            // Panic yang sedang ditangani
            $table->foreignId('panic_report_id')
                  ->constrained('panic_reports')
                  ->cascadeOnDelete();

            // User/admin yang melakukan tindakan
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Jenis tindakan
            $table->string('action');

            // Keterangan tindakan
            $table->text('description')->nullable();

            // Status setelah tindakan
            $table->string('status')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panic_logs');
    }
};