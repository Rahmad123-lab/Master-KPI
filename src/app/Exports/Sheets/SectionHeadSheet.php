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

    public function collection(): Collection
    {
        $query = KpiPointRequest::query()
            ->join(
                'users',
                'kpi_point_requests.submitted_by',
                '=',
                'users.id'
            )
            ->where('kpi_point_requests.status', 'approved')
            ->whereNotNull('kpi_point_requests.approved_points');

        if ($this->periodId) {
            $query->where('kpi_point_requests.kpi_period_id', $this->periodId);
        }

        return $query
            ->select(
                'users.name',
                'users.nik',
                'users.position'
            )
            ->selectRaw('COUNT(kpi_point_requests.id) as total_requests')
            ->selectRaw('SUM(kpi_point_requests.approved_points) as total_points')
            ->groupBy(
                'users.id',
                'users.name',
                'users.nik',
                'users.position'
            )
            ->orderByDesc('total_points')
            ->get()
            ->map(function ($item) {
                return [
                    'Nama Section Head' => $item->name,
                    'NIK' => $item->nik,
                    'Jabatan' => $item->position,
                    'Jumlah Pengajuan Disetujui' => (int) $item->total_requests,
                    'Total Point' => (float) $item->total_points,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Section Head',
            'NIK',
            'Jabatan',
            'Jumlah Pengajuan Disetujui',
            'Total Point',
        ];
    }

    public function title(): string
    {
        return 'Per Section Head';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 18,
            'C' => 28,
            'D' => 32,
            'E' => 18,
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

                // Sisipkan empat baris identitas laporan
                $sheet->insertNewRowBefore(1, 4);

                // Ambil nama periode
                $periodName = 'Semua Periode';

                if ($this->periodId) {
                    $period = KpiPeriod::find($this->periodId);
                    $periodName = $period?->period_name ?? 'Periode tidak ditemukan';
                }

                // Judul laporan
                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN MONITORING PENAMBAHAN POINT KPI'
                );

                // Identitas departemen
                $sheet->mergeCells('A2:E2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode
                $sheet->mergeCells('A3:E3');
                $sheet->setCellValue('A3', 'Periode KPI: ' . $periodName);

                // Tanggal ekspor
                $sheet->mergeCells('A4:E4');
                $sheet->setCellValue(
                    'A4',
                    'Tanggal Ekspor: ' . now()->format('d-m-Y H:i')
                );

                // Styling judul utama
                $sheet->getStyle('A1:E1')->applyFromArray([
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
                $sheet->getStyle('A2:E2')->applyFromArray([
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
                $sheet->getStyle('A3:E4')->applyFromArray([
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
                $sheet->getRowDimension(5)->setRowHeight(32);

                // Freeze header
                $sheet->freezePane('A6');

                $lastRow = max($sheet->getHighestRow(), 5);

                // Filter tabel
                $sheet->setAutoFilter("A5:E{$lastRow}");

                if ($lastRow >= 6) {
                    // Format jumlah pengajuan
                    $sheet->getStyle("D6:D{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Format total point
                    $sheet->getStyle("E6:E{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    // Alignment angka
                    $sheet->getStyle("D6:E{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("A6:E{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    for ($row = 6; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(23);
                    }
                }

                // Border tabel
                $sheet->getStyle("A5:E{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');
            },
        ];
    }
}
