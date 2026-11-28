<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_period_id')
                ->constrained('kpi_periods')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('base_score', 8, 2)->default(90);
            $table->decimal('total_score', 8, 2)->nullable();

            $table->string('grade', 5)->nullable();

            $table->enum('status', [
                'draft',
                'verified',
                'published',
            ])->default('draft');

            $table->text('notes')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['kpi_period_id', 'user_id'],
                'unique_employee_period_assessment'
            );

            $table->index('status');
            $table->index('grade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessments');
    }
};
