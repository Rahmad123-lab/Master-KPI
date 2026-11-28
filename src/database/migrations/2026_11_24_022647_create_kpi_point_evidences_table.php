<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_point_evidences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_point_request_id')
                ->constrained('kpi_point_requests')
                ->cascadeOnDelete();

            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('file_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('kpi_point_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_point_evidences');
    }
};
