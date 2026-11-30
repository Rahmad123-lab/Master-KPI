<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_setting_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_period_id')
                ->constrained('kpi_periods')
                ->cascadeOnDelete();

            $table->foreignId('actor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action', 30);

            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            $table->text('reason');

            $table->timestamps();

            $table->index(
                ['kpi_period_id', 'created_at'],
                'kpi_setting_histories_period_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_setting_histories');
    }
};