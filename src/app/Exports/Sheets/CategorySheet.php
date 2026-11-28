<?php

namespace App\Exports\Sheets;

use App\Models\KpiPointRequest;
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

    public function collection(): Collection
    {
        $query = KpiPointRequest::query()
            ->join(
                'kpi_point_rules',
                'kpi_point_requests.kpi_point_rule_id',
                '=',
                'kpi_point_rules.id'
            )
            ->where('kpi_point_requests.status', 'approved')
            ->whereNotNull('kpi_point_requests.approved_points');

        if ($this->periodId) {
            $query->where('kpi_point_requests.kpi_period_id', $this->periodId);
        }

        return $query
            ->select('kpi_point_rules.rule_name')
            ->selectRaw('COUNT(kpi_point_requests.id) as total_requests')
            ->selectRaw('SUM(kpi_point_requests.approved_points) as total_points')
            ->groupBy(
                'kpi_point_rules.id',
                'kpi_point_rules.rule_name'
            )
            ->orderByDesc('total_points')
            ->get()
            ->map(function ($item) {
                return [
                    'Kategori Kegiatan' => $item->rule_name,
                    'Jumlah Pengajuan' => (int) $item->total_requests,
                    'Total Point' => (float) $item->total_points,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Kategori Kegiatan',
            'Jumlah Pengajuan',
            'Total Point',
        ];
    }

    public function title(): string
    {
        return 'Per Kategori';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 42,
            'B' => 22,
            'C' => 20,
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

                // Sisipkan ruang identitas laporan
                $sheet->insertNewRowBefore(1, 4);

                // Ambil periode KPI
                $periodName = 'Semua Periode';

                if ($this->periodId) {
                    $period = KpiPeriod::find($this->periodId);
                    $periodName = $period?->period_name ?? 'Periode tidak ditemukan';
                }

                // Judul laporan
                $sheet->mergeCells('A1:C1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN MONITORING PENAMBAHAN POINT KPI'
                );

                // Nama departemen
                $sheet->mergeCells('A2:C2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode
                $sheet->mergeCells('A3:C3');
                $sheet->setCellValue('A3', 'Periode KPI: ' . $periodName);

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

                // Styling periode dan tanggal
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

                // Tinggi baris identitas
                $sheet->getRowDimension(1)->setRowHeight(32);
                $sheet->getRowDimension(2)->setRowHeight(25);
                $sheet->getRowDimension(3)->setRowHeight(21);
                $sheet->getRowDimension(4)->setRowHeight(21);
                $sheet->getRowDimension(5)->setRowHeight(28);

                // Freeze header
                $sheet->freezePane('A6');

                // Filter tabel
                $sheet->setAutoFilter('A5:C' . max($sheet->getHighestRow(), 5));

                $lastRow = max($sheet->getHighestRow(), 5);

                if ($lastRow >= 6) {
                    // Format jumlah pengajuan
                    $sheet->getStyle("B6:B{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Format total point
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
