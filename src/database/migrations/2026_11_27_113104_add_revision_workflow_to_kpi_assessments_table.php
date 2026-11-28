<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Perubahan struktur tabel penilaian utama.
        Schema::table('kpi_assessments', function (Blueprint $table) {
            $table->enum('status', [
                'draft',
                'verified',
                'revision',
                'published',
            ])->default('draft')->change();

            // Alasan pengembalian dari Deputy.
            $table->text('revision_reason')->nullable();

            // Informasi pengembalian terakhir.
            $table->foreignId('returned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('returned_at')->nullable();

            // Default penilaian baru adalah 100 poin.
            // Nilai data lama tidak diubah.
            $table->decimal('base_score', 8, 2)
                ->default(100)
                ->change();
        });

        // Tabel untuk mencatat seluruh aktivitas review KPI.
        Schema::create('kpi_assessment_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_assessment_id')
                ->constrained('kpi_assessments')
                ->cascadeOnDelete();

            $table->foreignId('actor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('action', [
                'submitted',
                'returned',
                'resubmitted',
                'approved',
            ]);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'kpi_assessment_id',
                'action',
            ], 'assessment_review_action_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_reviews');

        Schema::table('kpi_assessments', function (Blueprint $table) {
            $table->dropForeign(['returned_by']);

            $table->dropColumn([
                'revision_reason',
                'returned_by',
                'returned_at',
            ]);

            $table->enum('status', [
                'draft',
                'verified',
                'published',
            ])->default('draft')->change();

            $table->decimal('base_score', 8, 2)
                ->default(90)
                ->change();
        });
    }
};