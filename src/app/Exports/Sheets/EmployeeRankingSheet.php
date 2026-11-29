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

    private function publishedQuery()
    {
        $query = KpiAssessment::query()
            ->published()
            ->visibleToDeputy()
            ->with('employee');

        if ($this->periodId !== null) {
            $query->where('kpi_period_id', $this->periodId);
        }

        return $query;
    }

    public function collection(): Collection
    {
        return $this->publishedQuery()
            ->get()
            ->groupBy('user_id')
            ->map(function ($items) {
                $employee = $items->first()->employee;

                return [
                    'nik' => $employee?->nik ?? '-',
                    'name' => $employee?->name ?? 'Karyawan tidak ditemukan',
                    'position' => $employee?->position ?? '-',
                    'department' => $employee?->department ?? '-',
                    'division' => $employee?->division ?? '-',
                    'total_assessments' => $items->count(),
                    'average_score' => round(
                        (float) $items->avg('total_score'),
                        2
                    ),
                    'highest_score' => round(
                        (float) $items->max('total_score'),
                        2
                    ),
                    'lowest_score' => round(
                        (float) $items->min('total_score'),
                        2
                    ),
                ];
            })
            ->sort(function ($a, $b) {
                $scoreComparison = $b['average_score']
                    <=> $a['average_score'];

                if ($scoreComparison !== 0) {
                    return $scoreComparison;
                }

                return strcasecmp($a['name'], $b['name']);
            })
            ->values()
            ->map(function ($item, $index) {
                return [
                    'Peringkat' => $index + 1,
                    'NIK' => $item['nik'],
                    'Nama Karyawan' => $item['name'],
                    'Jabatan' => $item['position'],
                    'Departemen' => $item['department'],
                    'Divisi' => $item['division'],
                    'Jumlah Penilaian' => $item['total_assessments'],
                    'Rata-rata Nilai KPI' => $item['average_score'],
                    'Nilai Tertinggi' => $item['highest_score'],
                    'Nilai Terendah' => $item['lowest_score'],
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
            'Jumlah Penilaian',
            'Rata-rata Nilai KPI',
            'Nilai Tertinggi',
            'Nilai Terendah',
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
            'G' => 20,
            'H' => 24,
            'I' => 20,
            'J' => 20,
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

                if ($this->periodId !== null) {
                    $period = KpiPeriod::find($this->periodId);

                    $periodName = $period?->period_name
                        ?? 'Periode tidak ditemukan';
                }

                // Judul laporan
                $sheet->mergeCells('A1:J1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN RANKING HASIL PENILAIAN KPI KARYAWAN'
                );

                // Nama departemen
                $sheet->mergeCells('A2:J2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode KPI
                $sheet->mergeCells('A3:J3');
                $sheet->setCellValue(
                    'A3',
                    'Periode KPI: ' . $periodName
                );

                // Tanggal ekspor
                $sheet->mergeCells('A4:J4');
                $sheet->setCellValue(
                    'A4',
                    'Tanggal Ekspor: ' . now()->format('d-m-Y H:i')
                );

                // Styling judul utama
                $sheet->getStyle('A1:J1')->applyFromArray([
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
                $sheet->getStyle('A2:J2')->applyFromArray([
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
                $sheet->getStyle('A3:J4')->applyFromArray([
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
                $sheet->getRowDimension(5)->setRowHeight(36);

                // Freeze kolom identitas dan header
                $sheet->freezePane('C6');

                $lastRow = max($sheet->getHighestRow(), 5);

                // Filter tabel
                $sheet->setAutoFilter("A5:J{$lastRow}");

                if ($lastRow >= 6) {
                    // Format peringkat
                    $sheet->getStyle("A6:A{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0');

                    // Format jumlah penilaian
                    $sheet->getStyle("G6:G{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Format nilai KPI
                    $sheet->getStyle("H6:J{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    // Alignment angka
                    $sheet->getStyle("A6:B{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("G6:J{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("A6:J{$lastRow}")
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
                            $sheet->getStyle("A{$row}:J{$row}")
                                ->getFill()
                                ->setFillType('solid');

                            $sheet->getStyle("A{$row}:J{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB($color);

                            $sheet->getStyle("A{$row}:J{$row}")
                                ->getFont()
                                ->setBold(true);
                        }
                    }

                    for ($row = 6; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(23);
                    }
                }

                // Border tabel
                $sheet->getStyle("A5:J{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');
            },
        ];
    }
}
