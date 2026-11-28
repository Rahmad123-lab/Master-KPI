<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_period_participants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_period_id')
                ->constrained('kpi_periods')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('added_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Satu karyawan hanya boleh terdaftar satu kali
            // dalam satu periode KPI.
            $table->unique(
                ['kpi_period_id', 'user_id'],
                'kpi_period_participant_unique'
            );

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_period_participants');
    }
};
