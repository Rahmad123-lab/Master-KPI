<?php

namespace App\Console\Commands;

use App\Models\KpiAssessment;
use App\Models\KpiAssessmentReview;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PublishHistoricalKpiAssessments extends Command
{
    protected $signature = 'kpi:publish-historical
                            {--execute : Menjalankan publikasi}';

    protected $description =
        'Publikasikan 500 penilaian KPI historis yang telah terverifikasi';

    public function handle(): int
    {
        $expectedCount = 500;

        $query = KpiAssessment::query()
            ->visibleToDeputy()
            ->where('status', 'verified');

        $count = (clone $query)->count();

        $this->info("Penilaian terverifikasi ditemukan: {$count}");
        $this->info("Target publikasi: {$expectedCount}");

        if ($count !== $expectedCount) {
            $this->error(
                'Dibatalkan. Jumlah data tidak sesuai target 500.'
            );

            return self::FAILURE;
        }

        if (!$this->option('execute')) {
            $this->warn(
                'Mode pemeriksaan saja. Belum ada data yang diubah.'
            );

            $this->comment(
                'Jalankan dengan --execute untuk memublikasikan.'
            );

            return self::SUCCESS;
        }

        $publishedCount = DB::transaction(function () use (
            $expectedCount
        ) {
            $assessments = KpiAssessment::query()
                ->visibleToDeputy()
                ->where('status', 'verified')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($assessments->count() !== $expectedCount) {
                throw new \RuntimeException(
                    'Jumlah data berubah saat proses publikasi. Transaksi dibatalkan.'
                );
            }

            $now = now();

            foreach ($assessments as $assessment) {
                $assessment->update([
                    'status' => 'published',
                    'published_by' => null,
                    'published_at' => $now,
                ]);

                KpiAssessmentReview::create([
                    'kpi_assessment_id' => $assessment->id,
                    'actor_id' => null,
                    'action' => 'approved',
                    'notes' =>
                        'Publikasi otomatis hasil verifikasi historis. ' .
                        'Dipublikasikan oleh sistem atas persetujuan perubahan alur publikasi otomatis.',
                ]);
            }

            return $assessments->count();
        }, 3);

        $this->info(
            "{$publishedCount} penilaian historis berhasil dipublikasikan."
        );

        $this->comment(
            'Nilai, grade, detail KPI, dan data periode tidak diubah.'
        );

        return self::SUCCESS;
    }
}
