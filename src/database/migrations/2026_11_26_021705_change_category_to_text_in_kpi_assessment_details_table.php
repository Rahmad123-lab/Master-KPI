<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_assessment_details', function (Blueprint $table) {
            $table->text('category')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kpi_assessment_details', function (Blueprint $table) {
            $table->string('category', 100)->nullable()->change();
        });
    }
};