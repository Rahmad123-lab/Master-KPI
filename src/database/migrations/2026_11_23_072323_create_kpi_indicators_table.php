<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_indicators', function (Blueprint $table) {
            $table->id();

            $table->string('indicator_code', 50)->nullable()->unique();
            $table->string('indicator_name', 255);
            $table->string('category', 100)->nullable();

            $table->text('description')->nullable();
            $table->string('unit', 50)->nullable();

            $table->decimal('target_value', 12, 2)->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('max_score', 8, 2)->default(100);

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_indicators');
    }
};
