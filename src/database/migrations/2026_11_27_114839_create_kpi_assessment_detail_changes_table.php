<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessment_detail_changes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_assessment_detail_id')
                ->constrained('kpi_assessment_details')
                ->cascadeOnDelete();

            $table->foreignId('actor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('reason');

            $table->json('old_values');
            $table->json('new_values');

            $table->timestamps();

            $table->index(
                ['kpi_assessment_detail_id', 'created_at'],
                'assessment_detail_changes_history_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_detail_changes');
    }
};
