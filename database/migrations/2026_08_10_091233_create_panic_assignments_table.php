<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panic_assignments', function (Blueprint $table) {
            $table->id();

            // Panic yang ditangani
            $table->foreignId('panic_report_id')
                  ->constrained('panic_reports')
                  ->cascadeOnDelete();

            // Petugas yang ditugaskan
            $table->foreignId('petugas_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Admin yang melakukan assignment
            $table->foreignId('assigned_by')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Status penanganan assignment
            $table->enum('status', [
                'ditugaskan',
                'diterima',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('ditugaskan');

            // Catatan admin/petugas
            $table->text('notes')->nullable();

            // Waktu assignment
            $table->timestamp('assigned_at')->useCurrent();

            // Waktu petugas mulai menangani
            $table->timestamp('started_at')->nullable();

            // Waktu penanganan selesai
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panic_assignments');
    }
};