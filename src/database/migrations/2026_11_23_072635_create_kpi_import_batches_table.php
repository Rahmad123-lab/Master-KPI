<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_import_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_period_id')
                ->constrained('kpi_periods')
                ->cascadeOnDelete();

            $table->string('file_name', 255);
            $table->string('file_path', 500)->nullable();

            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('success_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);

            $table->enum('status', [
                'processing',
                'completed',
                'failed',
                'verified',
            ])->default('processing');

            $table->text('notes')->nullable();

            $table->foreignId('imported_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('imported_at')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_import_batches');
    }
};
