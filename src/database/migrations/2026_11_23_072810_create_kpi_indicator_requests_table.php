<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_indicator_requests', function (Blueprint $table) {
            $table->id();

            $table->string('indicator_name', 255);
            $table->string('category', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('unit', 50)->nullable();

            $table->decimal('target_value', 12, 2)->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('max_score', 8, 2)->default(100);

            $table->text('request_reason')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');

            $table->foreignId('requested_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('approved_indicator_id')
                ->nullable()
                ->constrained('kpi_indicators')
                ->nullOnDelete();

            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_indicator_requests');
    }
};
