<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_point_rules', function (Blueprint $table) {
            $table->id();

            $table->string('rule_code', 30)->unique();
            $table->string('rule_name');
            $table->text('description')->nullable();

            // Panduan nilai berdasarkan dokumen KPI
            $table->text('point_guideline')->nullable();

            // Nilai panduan, bukan nilai persetujuan otomatis
            $table->decimal('suggested_points', 8, 2)->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_point_rules');
    }
};
