<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessment_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_assessment_id')
                ->constrained('kpi_assessments')
                ->cascadeOnDelete();

            $table->foreignId('kpi_indicator_id')
                ->nullable()
                ->constrained('kpi_indicators')
                ->nullOnDelete();

            // Snapshot indikator agar riwayat tidak berubah
            // ketika master indikator diperbarui.
            $table->string('indicator_code', 50)->nullable();
            $table->string('indicator_name', 255);
            $table->string('category', 100)->nullable();

            $table->decimal('target_value', 12, 2)->nullable();
            $table->decimal('actual_value', 12, 2)->nullable();
            $table->string('unit', 50)->nullable();

            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('score', 8, 2)->nullable();

            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index('kpi_assessment_id');
            $table->index('kpi_indicator_id');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_details');
    }
};
