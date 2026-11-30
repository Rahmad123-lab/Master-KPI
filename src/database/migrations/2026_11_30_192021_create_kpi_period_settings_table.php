<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_period_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_period_id')
                ->unique()
                ->constrained('kpi_periods')
                ->cascadeOnDelete();

            $table->decimal('base_score', 8, 2)->default(90.00);

            // NULL berarti tidak ada batas minimum/maksimum.
            $table->decimal('minimum_score', 8, 2)->nullable();
            $table->decimal('maximum_score', 8, 2)->nullable();

            $table->unsignedTinyInteger('rounding_precision')->default(2);

            $table->enum('rounding_mode', [
                'half_up',
                'half_down',
                'half_even',
                'up',
                'down',
            ])->default('half_up');

            $table->boolean('allow_score_above_base')->default(true);

            $table->string('formula_version', 50)
                ->default('90-minus-deductions-plus-additions-v1');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_period_settings');
    }
};