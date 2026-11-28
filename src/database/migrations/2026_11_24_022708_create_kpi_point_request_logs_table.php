<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_point_request_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_point_request_id')
                ->constrained('kpi_point_requests')
                ->cascadeOnDelete();

            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);

            $table->foreignId('action_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('kpi_point_request_id');
            $table->index('action_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_point_request_logs');
    }
};
