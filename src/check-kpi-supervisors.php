<?php

$employees = App\Models\User::query()
    ->where('role', 'employee')
    ->whereIn('department', [
        'Kendali dan Pengukuran',
        'Kendali & Pengukuran',
    ])
    ->where('employment_status', 'active')
    ->whereNotIn('position', [
        'Section Head',
        'Deputy Department Head',
    ])
    ->orderBy('name')
    ->get();

$supervisors = App\Models\User::whereIn('name', [
    'Dede Irawan',
    'Fajar Gumilang',
])->get()->keyBy('name');

$mapped = 0;
$unmapped = 0;

foreach ($employees as $employee) {
    $assessorName = App\Exports\Support\KpiAssessorMap::resolve(
        $employee->nik,
        'Januari 2026'
    );

    $supervisor = $assessorName
        ? $supervisors->get($assessorName)
        : null;

    if ($supervisor) {
        $mapped++;
    } else {
        $unmapped++;
    }

    echo json_encode([
        'nik' => $employee->nik,
        'employee' => $employee->name,
        'assessor_2026' => $assessorName ?? 'BELUM TERPETAKAN',
        'supervisor_id_2027' => $supervisor?->id,
        'supervisor_name_2027' => $supervisor?->name,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
}

echo json_encode([
    'total_karyawan' => $employees->count(),
    'mapped' => $mapped,
    'unmapped' => $unmapped,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
