<?php

namespace App\Exports\Sheets;

use App\Exports\Support\KpiAssessorMap;
use App\Models\KpiAssessment;
use App\Models\KpiPeriod;
use Illuminate\Support\Collection;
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

class SectionHeadSheet implements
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
            ->with(['period', 'employee']);

        if ($this->periodId !== null) {
            $query->where('kpi_period_id', $this->periodId);
        }

        return $query;
    }

    public function collection(): Collection
    {
        $assessments = $this->publishedQuery()->get();

        $rows = collect();

        foreach (KpiAssessorMap::assessorNames() as $assessorName) {
            $assigned = $assessments->filter(function ($item) use ($assessorName) {
                return KpiAssessorMap::resolve(
                    $item->employee?->nik,
                    $item->period?->period_name
                ) === $assessorName;
            });

            $rows->push([
                'Nama Penilai' => $assessorName,

                'Kategori/Jabatan' => match ($assessorName) {
                    'Ellyas Muda Christian Siahaan' => 'Deputy Department Head',
                    default => 'Section Head',
                },

                'Jumlah Penilaian' => $assigned->count(),

                'Jumlah Karyawan' => $assigned
                    ->pluck('user_id')
                    ->unique()
                    ->count(),

                'Rata-rata Nilai KPI' => $assigned->isNotEmpty()
                    ? round((float) $assigned->avg('total_score'), 2)
                    : 0,

                'Jumlah sebagai Verifikator' => $assessments
                    ->where('verified_by', match ($assessorName) {
                        'Dede Irawan' => 14,
                        'Fajar Gumilang' => 20,
                        'Ellyas Muda Christian Siahaan' => 17,
                    })
                    ->count(),
            ]);
        }

        $unmapped = $assessments->filter(function ($item) {
            return KpiAssessorMap::resolve(
                $item->employee?->nik,
                $item->period?->period_name
            ) === null;
        });

        $rows->push([
            'Nama Penilai' => 'Penilai tidak terpetakan',
            'Kategori/Jabatan' => 'NIK tidak ditemukan / bukan periode 2026',
            'Jumlah Penilaian' => $unmapped->count(),
            'Jumlah Karyawan' => $unmapped->pluck('user_id')->unique()->count(),
            'Rata-rata Nilai KPI' => $unmapped->isNotEmpty()
                ? round((float) $unmapped->avg('total_score'), 2)
                : 0,
            'Jumlah sebagai Verifikator' => 0,
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Nama Penilai',
            'Kategori/Jabatan',
            'Jumlah Penilaian',
            'Jumlah Karyawan',
            'Rata-rata Nilai KPI',
            'Jumlah sebagai Verifikator',
        ];
    }

    public function title(): string
    {
        return 'Rekap Section Head';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 34,
            'B' => 38,
            'C' => 22,
            'D' => 22,
            'E' => 24,
            'F' => 28,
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

                $sheet->mergeCells('A1:F1');
                $sheet->setCellValue('A1', 'LAPORAN REKAP PENILAI KPI');

                $sheet->mergeCells('A2:F2');
                $sheet->setCellValue('A2', 'DEPARTEMEN KENDALI DAN PENGUKURAN');

                $sheet->mergeCells('A3:F3');
                $sheet->setCellValue('A3', 'Periode KPI: ' . $periodName);

                $sheet->mergeCells('A4:F4');
                $sheet->setCellValue('A4', 'Tanggal Ekspor: ' . now()->format('d-m-Y H:i'));

                $sheet->mergeCells('A5:F5');
                $sheet->setCellValue(
                    'A5',
                    'Sumber atribusi penilai: Laporan KPI Personal 2026. '
                    . 'Pemetaan hanya berlaku untuk periode 2026 dan NIK yang tersedia.'
                );

                $sheet->getStyle('A1:F1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '172B4D']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                $sheet->getStyle('A2:F2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => '172B4D']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A3:F4')->applyFromArray([
                    'font' => ['size' => 10, 'color' => ['rgb' => '475569']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A5:F5')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '9A3412']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FFF7ED']],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(32);
                $sheet->getRowDimension(2)->setRowHeight(25);
                $sheet->getRowDimension(3)->setRowHeight(21);
                $sheet->getRowDimension(4)->setRowHeight(21);
                $sheet->getRowDimension(5)->setRowHeight(34);
                $sheet->getRowDimension(6)->setRowHeight(38);

                $sheet->freezePane('A7');

                $lastRow = max($sheet->getHighestRow(), 6);
                $sheet->setAutoFilter("A6:F{$lastRow}");

                if ($lastRow >= 7) {
                    $sheet->getStyle("C7:D{$lastRow}")
                        ->getNumberFormat()->setFormatCode('#,##0');

                    $sheet->getStyle("E7:E{$lastRow}")
                        ->getNumberFormat()->setFormatCode('#,##0.00');

                    $sheet->getStyle("F7:F{$lastRow}")
                        ->getNumberFormat()->setFormatCode('#,##0');

                    $sheet->getStyle("C7:F{$lastRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $sheet->getStyle("A6:F{$lastRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()->setRGB('D9E2F3');
            },
        ];
    }
}