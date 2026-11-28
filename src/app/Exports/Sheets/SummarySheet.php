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

class SummarySheet implements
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
            ->where('status', 'approved')
            ->whereNotNull('approved_points');

        if ($this->periodId) {
            $query->where('kpi_period_id', $this->periodId);
        }

        $totalRequests = (clone $query)->count();

        $totalPoints = (clone $query)->sum('approved_points');

        $totalEmployees = (clone $query)
            ->distinct('employee_id')
            ->count('employee_id');

        $totalSectionHeads = (clone $query)
            ->distinct('submitted_by')
            ->count('submitted_by');

        return collect([
            ['Total Point Disetujui', (float) $totalPoints, 'Point'],
            ['Karyawan Penerima', $totalEmployees, 'Karyawan'],
            ['Jumlah Pengajuan Disetujui', $totalRequests, 'Pengajuan'],
            ['Section Head Pengaju', $totalSectionHeads, 'Orang'],
        ]);
    }

    public function headings(): array
    {
        return ['Indikator', 'Jumlah', 'Satuan'];
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 38,
            'B' => 20,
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

                // Sisipkan empat baris untuk identitas laporan
                $sheet->insertNewRowBefore(1, 4);

                // Ambil nama periode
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

                // Identitas departemen
                $sheet->mergeCells('A2:C2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode laporan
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

                // Styling judul utama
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

                // Styling nama departemen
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

                // Styling informasi periode dan tanggal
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

                // Tinggi baris identitas laporan
                $sheet->getRowDimension(1)->setRowHeight(32);
                $sheet->getRowDimension(2)->setRowHeight(25);
                $sheet->getRowDimension(3)->setRowHeight(21);
                $sheet->getRowDimension(4)->setRowHeight(21);

                // Header tabel sekarang berada di baris 5
                $sheet->getRowDimension(5)->setRowHeight(28);

                // Freeze header tabel
                $sheet->freezePane('A6');

                // Filter tabel ringkasan
                $sheet->setAutoFilter('A5:C9');

                // Format total point
                $sheet->getStyle('B6')
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');

                // Format jumlah karyawan dan pengajuan
                $sheet->getStyle('B7:B9')
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                // Alignment angka
                $sheet->getStyle('B6:B9')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Alignment vertikal
                $sheet->getStyle('A6:C9')
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                // Border tabel
                $sheet->getStyle('A5:C9')
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');

                // Tinggi baris data
                for ($row = 6; $row <= 9; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(23);
                }
            },
        ];
    }
}
