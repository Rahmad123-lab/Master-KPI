<?php

namespace App\Exports\Sheets;

use App\Exports\Support\KpiAssessorMap;
use App\Models\KpiAssessment;
use App\Models\KpiPeriod;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ApprovalHistorySheet implements
    FromCollection,
    WithHeadings,
    WithTitle,
    WithStyles,
    WithColumnWidths,
    WithStrictNullComparison,
    WithEvents
{
    protected ?int $periodId;

    public function __construct(?int $periodId = null)
    {
        $this->periodId = $periodId;
    }

    private function publishedQuery()
    {
        $query = KpiAssessment::query()
            ->published()
            ->visibleToDeputy()
            ->with([
                'period',
                'employee',
                'assessor',
                'publisher',
            ]);

        if ($this->periodId !== null) {
            $query->where('kpi_period_id', $this->periodId);
        }

        return $query;
    }

    public function collection(): Collection
    {
        $assessments = $this->publishedQuery()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $reviews = DB::table('kpi_assessment_reviews')
            ->whereIn('kpi_assessment_id', $assessments->pluck('id'))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->groupBy('kpi_assessment_id');

        $actorIds = $reviews
            ->flatMap(fn ($items) => $items->pluck('actor_id'))
            ->merge($assessments->pluck('verified_by'))
            ->filter()
            ->unique()
            ->values();

        $actors = User::query()
            ->whereIn('id', $actorIds)
            ->get()
            ->keyBy('id');

        return $assessments->map(function ($item) use ($reviews, $actors) {
            $itemReviews = $reviews->get($item->id, collect());

            $approval = $itemReviews
                ->where('action', 'approved')
                ->sortByDesc('created_at')
                ->first();

            $historicalVerification = $itemReviews
                ->where('action', 'historical_verified')
                ->sortByDesc('created_at')
                ->first();

            $mappedAssessor = KpiAssessorMap::resolve(
                $item->employee?->nik,
                $item->period?->period_name
            );

            $verifier = $item->verified_by
                ? $actors->get($item->verified_by)
                : null;

            $approver = $approval?->actor_id
                ? $actors->get($approval->actor_id)
                : null;

            if (!$approval) {
                $publicationMethod = 'Tidak ada catatan persetujuan';
                $auditStatus = 'Perlu pemeriksaan';
                $approvedBy = '-';
            } elseif ($approval->actor_id === null) {
                $publicationMethod = 'Publikasi otomatis historis';
                $auditStatus = 'Tercatat - otomatis';
                $approvedBy = 'Sistem';
            } else {
                $publicationMethod = 'Persetujuan manual';
                $auditStatus = 'Disetujui';
                $approvedBy = $approver?->name ?? 'User tidak ditemukan';
            }

            return [
                'Periode KPI' => $item->period?->period_name ?? '-',

                'NIK Karyawan' => $item->employee?->nik ?? '-',

                'Nama Karyawan' => $item->employee?->name
                    ?? 'Karyawan tidak ditemukan',

                'Jabatan' => $item->employee?->position ?? '-',

                'Penilai' => $mappedAssessor ?? 'Penilai tidak terpetakan',

                'Verifikator' => $verifier?->name
                    ?? ($item->verified_by ? 'User tidak ditemukan' : '-'),

                'Nilai Dasar' => $item->base_score !== null
                    ? (float) $item->base_score
                    : null,

                'Nilai Akhir KPI' => $item->total_score !== null
                    ? (float) $item->total_score
                    : null,

                'Predikat' => $item->grade ?? '-',

                'Status Assessment' => $item->status ?? '-',

                'Metode Publikasi' => $publicationMethod,

                'Disetujui Oleh' => $approvedBy,

                'Catatan Persetujuan' => $approval?->notes ?? '-',

                'Verifikasi Historis' => $historicalVerification
                    ? 'Terverifikasi'
                    : 'Tidak tercatat',

                'Catatan Verifikasi Historis' =>
                    $historicalVerification?->notes ?? '-',

                'Status Audit' => $auditStatus,

                'Dipublikasikan Oleh' => $item->publisher?->name ?? '-',

                'Tanggal Publikasi' => $item->published_at
                    ? $item->published_at->format('d-m-Y H:i')
                    : null,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Periode KPI',
            'NIK Karyawan',
            'Nama Karyawan',
            'Jabatan',
            'Penilai',
            'Verifikator',
            'Nilai Dasar',
            'Nilai Akhir KPI',
            'Predikat',
            'Status Assessment',
            'Metode Publikasi',
            'Disetujui Oleh',
            'Catatan Persetujuan',
            'Verifikasi Historis',
            'Catatan Verifikasi Historis',
            'Status Audit',
            'Dipublikasikan Oleh',
            'Tanggal Publikasi',
        ];
    }

    public function title(): string
    {
        return 'Riwayat Publikasi';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 18,
            'C' => 28,
            'D' => 24,
            'E' => 30,
            'F' => 28,
            'G' => 16,
            'H' => 19,
            'I' => 15,
            'J' => 19,
            'K' => 30,
            'L' => 30,
            'M' => 42,
            'N' => 22,
            'O' => 48,
            'P' => 24,
            'Q' => 30,
            'R' => 23,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 10,
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '172B4D'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'wrapText' => true,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1, 5);

                $periodName = 'Semua Periode';

                if ($this->periodId !== null) {
                    $period = KpiPeriod::find($this->periodId);
                    $periodName = $period?->period_name ?? 'Periode tidak ditemukan';
                }

                $sheet->mergeCells('A1:R1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN RIWAYAT PUBLIKASI HASIL PENILAIAN KPI'
                );

                $sheet->mergeCells('A2:R2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN'
                );

                $sheet->mergeCells('A3:R3');
                $sheet->setCellValue('A3', 'Periode KPI: ' . $periodName);

                $sheet->mergeCells('A4:R4');
                $sheet->setCellValue(
                    'A4',
                    'Tanggal Ekspor: ' . now()->format('d-m-Y H:i')
                );

                $sheet->mergeCells('A5:R5');
                $sheet->setCellValue(
                    'A5',
                    'Penilai bersumber dari Laporan KPI Personal 2026 berdasarkan NIK. '
                    . 'Verifikator, persetujuan, dan penerbit bersumber dari database.'
                );

                $sheet->getStyle('A1:R1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 15,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '172B4D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A2:R2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => '172B4D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A3:R4')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '475569'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A5:R5')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 9,
                        'color' => ['rgb' => '9A3412'],
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => 'FFF7ED'],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(32);
                $sheet->getRowDimension(2)->setRowHeight(25);
                $sheet->getRowDimension(3)->setRowHeight(21);
                $sheet->getRowDimension(4)->setRowHeight(21);
                $sheet->getRowDimension(5)->setRowHeight(36);
                $sheet->getRowDimension(6)->setRowHeight(42);

                $sheet->freezePane('C7');

                $lastRow = max($sheet->getHighestRow(), 6);
                $sheet->setAutoFilter("A6:R{$lastRow}");

                if ($lastRow >= 7) {
                    $sheet->getStyle("G7:H{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    $sheet->getStyle("G7:J{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("N7:P{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("R7:R{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    foreach (['C', 'D', 'E', 'F', 'K', 'L', 'M', 'O', 'Q'] as $column) {
                        $sheet->getStyle("{$column}7:{$column}{$lastRow}")
                            ->getAlignment()
                            ->setWrapText(true);
                    }

                    $sheet->getStyle("A7:R{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    for ($row = 7; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(42);
                    }
                }

                $sheet->getStyle("A6:R{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');
            },
        ];
    }
}
