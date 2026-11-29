<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class VerifyHistoricalKpiAssessments extends Command
{
    protected $signature = 'kpi:verify-historical
                            {--execute : Execute historical verification}';

    protected $description = 'Verify historical KPI assessments from December 2025 to October 2026';

    public function handle(): int
    {
        $periods = DB::table('kpi_periods')
            ->where(function ($query) {
                $query->where('year', '<', 2026)
                    ->orWhere(function ($query) {
                        $query->where('year', 2026)
                            ->where('month', '<=', 10);
                    });
            })
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        if ($periods->count() !== 11) {
            $this->error('Dibatalkan: jumlah periode bukan 11.');
            return self::FAILURE;
        }

        $periodIds = $periods->pluck('id');

        $summary = DB::table('kpi_assessments')
            ->whereIn('kpi_period_id', $periodIds)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'draft') as draft,
                SUM(status = 'published') as published,
                SUM(status NOT IN ('draft', 'published')) as other_status
            ")
            ->first();

        if (
            (int) $summary->total !== 503 ||
            (int) $summary->draft !== 501 ||
            (int) $summary->published !== 2 ||
            (int) $summary->other_status !== 0
        ) {
            $this->error('Dibatalkan: jumlah atau status assessment berubah.');
            $this->table(
                ['Total', 'Draft', 'Published', 'Status lain'],
                [[
                    $summary->total,
                    $summary->draft,
                    $summary->published,
                    $summary->other_status,
                ]]
            );

            return self::FAILURE;
        }

        $candidates = DB::table('kpi_assessments as a')
            ->leftJoin(
                'kpi_assessment_details as d',
                'd.kpi_assessment_id',
                '=',
                'a.id'
            )
            ->whereIn('a.kpi_period_id', $periodIds)
            ->where('a.status', 'draft')
            ->selectRaw('
                a.id,
                a.total_score,
                a.grade,
                COUNT(d.id) as detail_count
            ')
            ->groupBy('a.id', 'a.total_score', 'a.grade')
            ->get();

        $invalid = $candidates->filter(function ($item) {
            return (int) $item->detail_count !== 15
                || $item->total_score === null
                || $item->grade === null
                || trim((string) $item->grade) === '';
        });

        if ($candidates->count() !== 501 || $invalid->isNotEmpty()) {
            $this->error(
                'Dibatalkan: terdapat assessment yang tidak memenuhi pemeriksaan integritas.'
            );

            if ($invalid->isNotEmpty()) {
                $this->table(
                    ['Assessment ID', 'Detail', 'Score', 'Grade'],
                    $invalid->map(fn ($item) => [
                        $item->id,
                        $item->detail_count,
                        $item->total_score,
                        $item->grade,
                    ])->all()
                );
            }

            return self::FAILURE;
        }

        $candidateIds = $candidates->pluck('id');

        $existingLogs = DB::table('kpi_assessment_reviews')
            ->whereIn('kpi_assessment_id', $candidateIds)
            ->where('action', 'historical_verified')
            ->count();

        if ($existingLogs !== 0) {
            $this->error(
                'Dibatalkan: ditemukan audit log historical_verified sebelumnya.'
            );
            return self::FAILURE;
        }

        $this->info('Pemeriksaan historis berhasil.');
        $this->table(
            ['Item', 'Jumlah'],
            [
                ['Periode', 11],
                ['Assessment', 503],
                ['Kandidat draft', 501],
                ['Published (tidak disentuh)', 2],
                ['Assessment bermasalah', 0],
                ['Audit log sebelumnya', 0],
            ]
        );

        if (! $this->option('execute')) {
            $this->warn('DRY-RUN: tidak ada data yang diubah.');
            $this->line(
                'Gunakan --execute untuk menjalankan verifikasi historis.'
            );

            return self::SUCCESS;
        }

        try {
            DB::transaction(function () use ($periodIds) {
                $locked = DB::table('kpi_assessments')
                    ->whereIn('kpi_period_id', $periodIds)
                    ->where('status', 'draft')
                    ->lockForUpdate()
                    ->get(['id']);

                if ($locked->count() !== 501) {
                    throw new RuntimeException(
                        'Jumlah kandidat berubah saat transaksi dimulai.'
                    );
                }

                $ids = $locked->pluck('id');
                $now = now();

                $updated = DB::table('kpi_assessments')
                    ->whereIn('id', $ids)
                    ->where('status', 'draft')
                    ->update([
                        'status' => 'verified',
                        'verified_at' => $now,
                        'updated_at' => $now,
                    ]);

                if ($updated !== 501) {
                    throw new RuntimeException(
                        "Jumlah assessment yang berhasil diperbarui bukan 501: {$updated}"
                    );
                }

                $logs = [];

                foreach ($ids as $id) {
                    $logs[] = [
                        'kpi_assessment_id' => $id,
                        'actor_id' => null,
                        'action' => 'historical_verified',
                        'notes' => 'Verifikasi otomatis data historis berdasarkan pemeriksaan integritas 15 detail KPI, total_score, dan grade. Bukan publikasi assessment.',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('kpi_assessment_reviews')->insert($logs);
            }, 3);
        } catch (\Throwable $exception) {
            $this->error('Verifikasi dibatalkan dan transaksi di-rollback.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('VERIFIKASI HISTORIS BERHASIL.');
        $this->line('501 assessment telah menjadi verified.');
        $this->line('501 audit log historical_verified telah dibuat.');
        $this->line('2 assessment published tidak diubah.');
        $this->line('Status periode tidak diubah.');

        return self::SUCCESS;
    }
}
