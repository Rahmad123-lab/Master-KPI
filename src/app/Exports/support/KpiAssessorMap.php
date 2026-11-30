<?php

namespace App\Exports\Support;

use Illuminate\Support\Str;

class KpiAssessorMap
{
    /**
     * Sumber: Laporan KPI Personal Dept. Kendali dan Pengukuran 2026.
     * Key: NIK karyawan.
     * Value: nama penilai sesuai kolom "penilai".
     */
    private const ASSESSORS = [
        '28B09140474' => 'Ellyas Muda Christian Siahaan',
        '28B09151169' => 'Ellyas Muda Christian Siahaan',

        '28B07150783' => 'Fajar Gumilang',
        '28B05160600' => 'Fajar Gumilang',
        '28B12140240' => 'Dede Irawan',
        '28B04170185' => 'Dede Irawan',
        '28B07150778' => 'Dede Irawan',

        '28B03160416' => 'Fajar Gumilang',
        '28B11151341' => 'Fajar Gumilang',
        '28B07150776' => 'Fajar Gumilang',
        '28B04180173' => 'Dede Irawan',
        '28B04170179' => 'Fajar Gumilang',
        '28B12190613' => 'Fajar Gumilang',
        '28B05190133' => 'Dede Irawan',
        '28B03220229' => 'Dede Irawan',
        '28B12152129' => 'Dede Irawan',
        '28B07150781' => 'Fajar Gumilang',

        '28B10210198' => 'Fajar Gumilang',
        '28B01200009' => 'Fajar Gumilang',
        '28B05240078' => 'Fajar Gumilang',
        '28B04220279' => 'Fajar Gumilang',
        '28B02230015' => 'Fajar Gumilang',
        '28B04220278' => 'Fajar Gumilang',
        '28B05240076' => 'Fajar Gumilang',
        '28B06260174' => 'Fajar Gumilang',

        '28B05240077' => 'Dede Irawan',
        '28B11240272' => 'Dede Irawan',
        '28B07220405' => 'Fajar Gumilang',
        '28B11190483' => 'Dede Irawan',
        '28B08150969' => 'Dede Irawan',
        '28B02170076' => 'Dede Irawan',
        '28B10210199' => 'Dede Irawan',
        '28B05220336' => 'Dede Irawan',

        '28B10151518' => 'Dede Irawan',
        '28B11240270' => 'Dede Irawan',
        '28B08240178' => 'Dede Irawan',
        '28B10190445' => 'Dede Irawan',
        '28B11240271' => 'Dede Irawan',
        '28B01250002' => 'Dede Irawan',
        '28B09210125' => 'Dede Irawan',
        '28B04250068' => 'Dede Irawan',
        '28B04260100' => 'Dede Irawan',
        '28B05260163' => 'Dede Irawan',
        '28B06260198' => 'Dede Irawan',

        // Tambahan pemetaan berdasarkan konfirmasi
        '28B05240075' => 'Dede Irawan', // Afif Handoyo
        '28B11240269' => 'Fajar Gumilang', // Edo Saputra
        '28B02230019' => 'Dede Irawan', // Hasan Basri
        '28B03170128' => 'Dede Irawan', // Galih Wicaksono
        '28B11190509' => 'Dede Irawan', // Mardenius
        '28B01250001' => 'Fajar Gumilang', // Willi Brodus Andre
        '28B11250258' => 'Dede Irawan', // Sunaria
    ];

    /**
     * Pemetaan hanya berlaku untuk periode KPI tahun 2026.
     */
    public static function resolve(?string $nik, ?string $periodName): ?string
    {
        if (!$nik || !$periodName) {
            return null;
        }

        if (!Str::contains($periodName, '2026')) {
            return null;
        }

        $normalizedNik = strtoupper(
            preg_replace('/\s+/', '', trim($nik))
        );

        return self::ASSESSORS[$normalizedNik] ?? null;
    }

    public static function assessorNames(): array
    {
        return [
            'Dede Irawan',
            'Fajar Gumilang',
            'Ellyas Muda Christian Siahaan',
        ];
    }
    /**
 * Menentukan penilai berdasarkan periode KPI.
 *
 * Siklus historis:
 * Desember 2025 - November 2026.
 *
 * Periode di luar siklus tersebut menggunakan
 * kpi_supervisor_id dari data karyawan.
 */
public static function resolveForPeriod(
    ?string $nik,
    ?int $year,
    ?int $month
): ?string {
    if (!$nik || !$year || !$month) {
        return null;
    }

    $isHistoricalCycle =
        ($year === 2025 && $month === 12) ||
        ($year === 2026 && $month >= 1 && $month <= 11);

    if (!$isHistoricalCycle) {
        return null;
    }

    // Gunakan pemetaan NIK siklus KPI 2026.
    return self::resolve($nik, 'Januari 2026');
}
}