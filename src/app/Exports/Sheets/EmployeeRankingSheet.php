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

class EmployeeRankingSheet implements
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
                'kpi_point_requests.employee_id',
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
                'users.id',
                'users.name',
                'users.nik',
                'users.position',
                'users.department',
                'users.division'
            )
            ->selectRaw('COUNT(kpi_point_requests.id) as total_requests')
            ->selectRaw('SUM(kpi_point_requests.approved_points) as total_points')
            ->groupBy(
                'users.id',
                'users.name',
                'users.nik',
                'users.position',
                'users.department',
                'users.division'
            )
            ->orderByDesc('total_points')
            ->orderBy('users.name')
            ->get()
            ->values()
            ->map(function ($item, $index) {
                return [
                    'Peringkat' => $index + 1,
                    'NIK' => $item->nik,
                    'Nama Karyawan' => $item->name,
                    'Jabatan' => $item->position,
                    'Departemen' => $item->department,
                    'Divisi' => $item->division,
                    'Jumlah Pengajuan Disetujui' => (int) $item->total_requests,
                    'Total Point' => (float) $item->total_points,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Peringkat',
            'NIK',
            'Nama Karyawan',
            'Jabatan',
            'Departemen',
            'Divisi',
            'Jumlah Pengajuan Disetujui',
            'Total Point',
        ];
    }

    public function title(): string
    {
        return 'Ranking Karyawan';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 18,
            'C' => 30,
            'D' => 28,
            'E' => 28,
            'F' => 22,
            'G' => 32,
            'H' => 18,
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

                // Sisipkan empat baris identitas laporan
                $sheet->insertNewRowBefore(1, 4);

                // Ambil periode KPI
                $periodName = 'Semua Periode';

                if ($this->periodId) {
                    $period = KpiPeriod::find($this->periodId);
                    $periodName = $period?->period_name ?? 'Periode tidak ditemukan';
                }

                // Judul laporan
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN MONITORING PENAMBAHAN POINT KPI'
                );

                // Nama departemen
                $sheet->mergeCells('A2:H2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode KPI
                $sheet->mergeCells('A3:H3');
                $sheet->setCellValue('A3', 'Periode KPI: ' . $periodName);

                // Tanggal ekspor
                $sheet->mergeCells('A4:H4');
                $sheet->setCellValue(
                    'A4',
                    'Tanggal Ekspor: ' . now()->format('d-m-Y H:i')
                );

                // Styling judul utama
                $sheet->getStyle('A1:H1')->applyFromArray([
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
                $sheet->getStyle('A2:H2')->applyFromArray([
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
                $sheet->getStyle('A3:H4')->applyFromArray([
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
                $sheet->getRowDimension(5)->setRowHeight(34);

                // Freeze header dan kolom identitas
                $sheet->freezePane('C6');

                $lastRow = max($sheet->getHighestRow(), 5);

                // Filter tabel
                $sheet->setAutoFilter("A5:H{$lastRow}");

                if ($lastRow >= 6) {
                    // Format peringkat
                    $sheet->getStyle("A6:A{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0');

                    // Format jumlah pengajuan
                    $sheet->getStyle("G6:G{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Format total point
                    $sheet->getStyle("H6:H{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    // Alignment angka
                    $sheet->getStyle("A6:B{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("G6:H{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("A6:H{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    // Highlight tiga peringkat teratas
                    $topRanks = [
                        6 => 'FFF2CC',
                        7 => 'E7E6E6',
                        8 => 'FCE4D6',
                    ];

                    foreach ($topRanks as $row => $color) {
                        if ($row <= $lastRow) {
                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->setFillType('solid');

                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB($color);

                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFont()
                                ->setBold(true);
                        }
                    }

                    for ($row = 6; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(23);
                    }
                }

                // Border tabel
                $sheet->getStyle("A5:H{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');
            },
        ];
    }
}
