<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE kpi_assessment_reviews
            MODIFY COLUMN action ENUM(
                'submitted',
                'returned',
                'resubmitted',
                'approved',
                'historical_verified'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        // Jangan rollback jika nilai historical_verified sudah digunakan.
        $hasHistoricalRecords = DB::table('kpi_assessment_reviews')
            ->where('action', 'historical_verified')
            ->exists();

        if ($hasHistoricalRecords) {
            throw new RuntimeException(
                'Rollback dibatalkan: masih terdapat catatan historical_verified.'
            );
        }

        DB::statement("
            ALTER TABLE kpi_assessment_reviews
            MODIFY COLUMN action ENUM(
                'submitted',
                'returned',
                'resubmitted',
                'approved'
            ) NOT NULL
        ");
    }
};