<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_point_requests', function (Blueprint $table) {
            $table->id();

            // Nomor unik pengajuan
            $table->string('request_number', 50)->unique();

            // Relasi periode dan aturan penambahan point
            $table->foreignId('kpi_period_id')
                ->constrained('kpi_periods')
                ->restrictOnDelete();

            $table->foreignId('kpi_point_rule_id')
                ->constrained('kpi_point_rules')
                ->restrictOnDelete();

            // Karyawan penerima point
            $table->foreignId('employee_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Pengguna yang membuat pengajuan
            $table->foreignId('submitted_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Informasi aktivitas
            $table->date('event_date');
            $table->string('title');
            $table->text('description');

            // Poin yang diajukan dan disetujui
            $table->decimal('proposed_points', 8, 2);
            $table->decimal('approved_points', 8, 2)->nullable();

            // draft, submitted, under_review, approved, rejected
            $table->string('status', 30)->default('draft');

            // Informasi pemeriksaan
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->text('review_notes')->nullable();

            $table->timestamps();

            $table->index(['employee_id', 'status']);
            $table->index(['kpi_period_id', 'status']);
            $table->index('event_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_point_requests');
    }
};
