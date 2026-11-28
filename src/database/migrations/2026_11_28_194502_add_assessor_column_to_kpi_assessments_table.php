<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kpi_assessments', 'assessor_id')) {
            Schema::table('kpi_assessments', function (Blueprint $table) {
                $table->foreignId('assessor_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kpi_assessments', 'assessor_id')) {
            Schema::table('kpi_assessments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('assessor_id');
            });
        }
    }
};
