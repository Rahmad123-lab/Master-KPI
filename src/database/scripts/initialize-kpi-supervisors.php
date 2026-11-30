<?php

use App\Models\User;
use App\Exports\Support\KpiAssessorMap;
use Illuminate\Support\Facades\DB;
use RuntimeException;

DB::transaction(function () {
    $supervisors = User::query()
        ->whereIn('name', ['Dede Irawan', 'Fajar Gumilang'])
        ->where('role', 'employee')
        ->where('position', 'Section Head')
        ->where('is_kpi_assessor', true)
        ->where('employment_status', 'active')
        ->get()
        ->keyBy('name');

    if ($supervisors->count() !== 2) {
        throw new RuntimeException(
            'Supervisor Dede dan Fajar tidak ditemukan atau tidak valid. Transaksi dibatalkan.'
        );
    }

    $employees = User::query()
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
        ->whereNull('kpi_supervisor_id')
        ->lockForUpdate()
        ->orderBy('id')
        ->get();

    if ($employees->count() !== 42) {
        throw new RuntimeException(
            'Jumlah karyawan yang akan diproses bukan 42. Transaksi dibatalkan. Jumlah ditemukan: '
            . $employees->count()
        );
    }

    $updates = [];

    foreach ($employees as $employee) {
        $assessorName = KpiAssessorMap::resolve(
            $employee->nik,
            'Januari 2026'
        );

        $supervisor = $assessorName
            ? $supervisors->get($assessorName)
            : null;

        if (!$supervisor) {
            throw new RuntimeException(
                'Pemetaan supervisor tidak valid untuk NIK '
                . $employee->nik . ' - ' . $employee->name
            );
        }

        $updates[] = [
            'employee' => $employee,
            'supervisor' => $supervisor,
        ];
    }

    foreach ($updates as $item) {
        $item['employee']->kpi_supervisor_id = $item['supervisor']->id;
        $item['employee']->save();
    }

    echo "Berhasil mengisi supervisor untuk " . count($updates) . " karyawan.\n";
    echo "Dede Irawan: "
        . collect($updates)->where('supervisor.name', 'Dede Irawan')->count()
        . " karyawan.\n";
    echo "Fajar Gumilang: "
        . collect($updates)->where('supervisor.name', 'Fajar Gumilang')->count()
        . " karyawan.\n";
});