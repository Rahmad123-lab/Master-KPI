<?php

use App\Exports\Support\KpiAssessorMap;

$tests = [
    ['nik' => '28B04250068', 'year' => 2025, 'month' => 12],
    ['nik' => '28B04250068', 'year' => 2026, 'month' => 1],
    ['nik' => '28B04250068', 'year' => 2026, 'month' => 11],
    ['nik' => '28B04250068', 'year' => 2026, 'month' => 12],
    ['nik' => '28B04250068', 'year' => 2027, 'month' => 1],
];

foreach ($tests as $test) {
    echo sprintf(
        "%04d-%02d => %s\n",
        $test['year'],
        $test['month'],
        KpiAssessorMap::resolveForPeriod(
            $test['nik'],
            $test['year'],
            $test['month']
        ) ?? 'Tidak menggunakan pemetaan historis'
    );
}