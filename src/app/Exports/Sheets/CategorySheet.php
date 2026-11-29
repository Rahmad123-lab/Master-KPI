<?php

namespace App\Exports\Sheets;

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

class CategorySheet implements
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
            ->visibleToDeputy();

        if ($this->periodId !== null) {
            $query->where('kpi_period_id', $this->periodId);
        }

        return $query;
    }

    public function collection(): Collection
    {
        return $this->publishedQuery()
            ->get(['grade', 'total_score'])
            ->groupBy(fn ($item) => $item->grade ?: 'Belum ada predikat')
            ->map(function ($items, $grade) {
                return [
                    'Predikat KPI' => $grade,
                    'Jumlah Penilaian' => $items->count(),
                    'Rata-rata Nilai' => round(
                        (float) $items->avg('total_score'),
                        2
                    ),
                ];
            })
            ->sortBy('Predikat KPI')
            ->values();
    }

    public function headings(): array
    {
        return [
            'Predikat KPI',
            'Jumlah Penilaian',
            'Rata-rata Nilai',
        ];
    }

    public function title(): string
    {
        return 'Distribusi Predikat';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,
            'B' => 24,
            'C' => 22,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '172B4D'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Ruang identitas laporan
                $sheet->insertNewRowBefore(1, 4);

                $periodName = 'Semua Periode';

                if ($this->periodId !== null) {
                    $period = KpiPeriod::find($this->periodId);
                    $periodName = $period?->period_name
                        ?? 'Periode tidak ditemukan';
                }

                // Judul laporan
                $sheet->mergeCells('A1:C1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN DISTRIBUSI PREDIKAT KPI'
                );

                // Identitas departemen
                $sheet->mergeCells('A2:C2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode
                $sheet->mergeCells('A3:C3');
                $sheet->setCellValue(
                    'A3',
                    'Periode KPI: ' . $periodName
                );

                // Tanggal ekspor
                $sheet->mergeCells('A4:C4');
                $sheet->setCellValue(
                    'A4',
                    'Tanggal Ekspor: ' . now()->format('d-m-Y H:i')
                );

                // Styling judul
                $sheet->getStyle('A1:C1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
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

                // Styling departemen
                $sheet->getStyle('A2:C2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => '172B4D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Styling informasi periode
                $sheet->getStyle('A3:C4')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '475569'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Tinggi baris
                $sheet->getRowDimension(1)->setRowHeight(32);
                $sheet->getRowDimension(2)->setRowHeight(25);
                $sheet->getRowDimension(3)->setRowHeight(21);
                $sheet->getRowDimension(4)->setRowHeight(21);
                $sheet->getRowDimension(5)->setRowHeight(28);

                // Freeze dan filter
                $sheet->freezePane('A6');

                $lastRow = max($sheet->getHighestRow(), 5);

                $sheet->setAutoFilter('A5:C' . $lastRow);

                if ($lastRow >= 6) {
                    // Format jumlah penilaian
                    $sheet->getStyle("B6:B{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Format rata-rata nilai
                    $sheet->getStyle("C6:C{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    // Alignment angka
                    $sheet->getStyle("B6:C{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("A6:C{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    for ($row = 6; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(23);
                    }
                }

                // Border tabel
                $sheet->getStyle("A5:C{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');
            },
        ];
    }
}
