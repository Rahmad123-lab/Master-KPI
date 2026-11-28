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

    public function collection(): Collection
    {
        $query = KpiPointRequest::query()
            ->with([
                'employee:id,name,nik',
                'submitter:id,name,nik',
                'reviewer:id,name',
                'rule:id,rule_name',
                'period:id,period_name',
            ])
            ->where('status', 'approved')
            ->whereNotNull('approved_points');

        if ($this->periodId) {
            $query->where('kpi_period_id', $this->periodId);
        }

        return $query
            ->orderByDesc('reviewed_at')
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) {
                return [
                    'Nomor Pengajuan' => $item->request_number,
                    'Periode KPI' => $item->period?->period_name,
                    'Tanggal Kegiatan' => $item->event_date
                        ? $item->event_date->format('d-m-Y')
                        : null,
                    'Nama Kegiatan' => $item->title,
                    'Nama Karyawan' => $item->employee?->name,
                    'NIK Karyawan' => $item->employee?->nik,
                    'Kategori' => $item->rule?->rule_name,
                    'Section Head Pengaju' => $item->submitter?->name,
                    'Point Disetujui' => (float) $item->approved_points,
                    'Disetujui Oleh' => $item->reviewer?->name,
                    'Tanggal Persetujuan' => $item->reviewed_at
                        ? $item->reviewed_at->format('d-m-Y H:i')
                        : null,
                    'Catatan Review' => $item->review_notes,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nomor Pengajuan',
            'Periode KPI',
            'Tanggal Kegiatan',
            'Nama Kegiatan',
            'Nama Karyawan',
            'NIK Karyawan',
            'Kategori',
            'Section Head Pengaju',
            'Point Disetujui',
            'Disetujui Oleh',
            'Tanggal Persetujuan',
            'Catatan Review',
        ];
    }

    public function title(): string
    {
        return 'Riwayat Persetujuan';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 23,
            'B' => 18,
            'C' => 18,
            'D' => 35,
            'E' => 28,
            'F' => 18,
            'G' => 35,
            'H' => 28,
            'I' => 18,
            'J' => 28,
            'K' => 24,
            'L' => 40,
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
                $sheet->mergeCells('A1:L1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN MONITORING PENAMBAHAN POINT KPI'
                );

                // Nama departemen
                $sheet->mergeCells('A2:L2');
                $sheet->setCellValue(
                    'A2',
                    'DEPARTEMEN KENDALI DAN PENGUKURAN JIKONG'
                );

                // Periode KPI
                $sheet->mergeCells('A3:L3');
                $sheet->setCellValue('A3', 'Periode KPI: ' . $periodName);

                // Tanggal ekspor
                $sheet->mergeCells('A4:L4');
                $sheet->setCellValue(
                    'A4',
                    'Tanggal Ekspor: ' . now()->format('d-m-Y H:i')
                );

                // Styling judul utama
                $sheet->getStyle('A1:L1')->applyFromArray([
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
                $sheet->getStyle('A2:L2')->applyFromArray([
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
                $sheet->getStyle('A3:L4')->applyFromArray([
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

                // Freeze header dan tiga kolom identitas
                $sheet->freezePane('D6');

                $lastRow = max($sheet->getHighestRow(), 5);

                // Filter tabel
                $sheet->setAutoFilter("A5:L{$lastRow}");

                if ($lastRow >= 6) {
                    // Format point
                    $sheet->getStyle("I6:I{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    // Alignment point
                    $sheet->getStyle("I6:I{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Alignment tanggal
                    $sheet->getStyle("C6:C{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("K6:K{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Bungkus teks kolom panjang
                    foreach (['D', 'G', 'L'] as $column) {
                        $sheet->getStyle("{$column}6:{$column}{$lastRow}")
                            ->getAlignment()
                            ->setWrapText(true);
                    }

                    // Alignment vertikal
                    $sheet->getStyle("A6:L{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    for ($row = 6; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(28);
                    }
                }

                // Border tabel
                $sheet->getStyle("A5:L{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('D9E2F3');
            },
        ];
    }
}
