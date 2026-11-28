<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

class EmployeeExcelImportService
{
    public function __construct(
        private EmployeeCredentialService $credentialService
    ) {}

    /**
     * Membaca dan memvalidasi Excel tanpa menyimpan data.
     */
    public function preview(string $filePath): array
    {
        if (! is_file($filePath)) {
            throw new \InvalidArgumentException(
                'File Excel tidak ditemukan.'
            );
        }

        $spreadsheet = IOFactory::load($filePath);

        try {
            $sheet = $spreadsheet->getSheetByName(
                'Kendali & Pengukuran'
            );

            if (! $sheet) {
                throw new \RuntimeException(
                    'Sheet Kendali & Pengukuran tidak ditemukan.'
                );
            }

            $highestRow = $sheet->getHighestDataRow();

            $rows = [];
            $seenNik = [];

            for ($rowNumber = 4; $rowNumber <= $highestRow; $rowNumber++) {
                $nik = trim(
                    (string) $sheet->getCell("B{$rowNumber}")
                        ->getFormattedValue()
                );

                // Lewati baris tanpa NIK.
                if ($nik === '') {
                    continue;
                }

                $name = trim(
                    (string) $sheet->getCell("C{$rowNumber}")
                        ->getFormattedValue()
                );

                $division = trim(
                    (string) $sheet->getCell("D{$rowNumber}")
                        ->getFormattedValue()
                );

                $department = trim(
                    (string) $sheet->getCell("E{$rowNumber}")
                        ->getFormattedValue()
                );

                $level = trim(
                    (string) $sheet->getCell("F{$rowNumber}")
                        ->getFormattedValue()
                );

                $position = trim(
                    (string) $sheet->getCell("G{$rowNumber}")
                        ->getFormattedValue()
                );

                $joinDateValue = $sheet->getCell("H{$rowNumber}")
                    ->getValue();

                $sourceStatus = trim(
                    (string) $sheet->getCell("AH{$rowNumber}")
                        ->getFormattedValue()
                );

                $rowErrors = [];

                // Validasi data wajib.
                if ($name === '') {
                    $rowErrors[] = 'Nama karyawan kosong.';
                }

                if ($division === '') {
                    $rowErrors[] = 'Divisi kosong.';
                }

                if (! in_array($department, [
                    'Kendali & Pengukuran',
                    'Maintenance Listrik',
                ], true)) {
                    $rowErrors[] = 'Departemen tidak dikenali.';
                }

                // Validasi NIK duplikat di Excel.
                if (isset($seenNik[$nik])) {
                    $rowErrors[] = 'NIK duplikat di dalam file Excel.';
                }

                $seenNik[$nik] = true;

                // Penentuan status karyawan dan kewenangan penilai.
                $normalizedStatus = strtolower($sourceStatus);

                $employmentStatus = 'active';
                $isKpiAssessor = false;

                if ($normalizedStatus === 'resign') {
                    $employmentStatus = 'resigned';
                } elseif (
                    $normalizedStatus === 'penilaian oleh pimpinan divisi'
                ) {
                    // Ini penanda kewenangan penilaian,
                    // bukan status kepegawaian.
                    $employmentStatus = 'active';
                    $isKpiAssessor = true;
                } elseif ($sourceStatus !== '') {
                    $rowErrors[] =
                        "Status Excel tidak dikenali: {$sourceStatus}";
                }

                // Jabatan pimpinan yang memiliki kewenangan penilaian.
                if (in_array($position, [
                    'Section Head',
                    'Deputy Department Head',
                ], true)) {
                    $isKpiAssessor = true;
                }

                // Karyawan resign tidak menjadi penilai aktif.
                if ($employmentStatus === 'resigned') {
                    $isKpiAssessor = false;
                }

                // Konversi tanggal bergabung.
                $joinDate = $this->parseJoinDate($joinDateValue);

                if (! $joinDate) {
                    $rowErrors[] =
                        'Tanggal bergabung kosong atau tidak valid.';
                }

                $rows[] = [
                    'excel_row' => $rowNumber,
                    'nik' => $nik,
                    'name' => $name,
                    'division' => $division,
                    'department' => $department,
                    'level' => $level ?: null,
                    'position' => $position ?: null,
                    'join_date' => $joinDate,
                    'source_status' => $sourceStatus ?: null,
                    'employment_status' => $employmentStatus,
                    'is_kpi_assessor' => $isKpiAssessor,
                    'errors' => $rowErrors,
                    'is_valid' => count($rowErrors) === 0,
                ];
            }

            // Periksa NIK yang sudah ada di database.
            $niks = collect($rows)
                ->pluck('nik')
                ->unique()
                ->values();

            $existingUsers = User::whereIn('nik', $niks)
                ->get(['nik', 'role'])
                ->keyBy('nik');

            foreach ($rows as &$employee) {
                $existing = $existingUsers->get($employee['nik']);

                $employee['database_status'] = 'new';

                if ($existing) {
                    if ($existing->role === 'admin') {
                        $employee['errors'][] =
                            'NIK sudah digunakan oleh akun administrator.';

                        $employee['is_valid'] = false;
                        $employee['database_status'] = 'admin_conflict';
                    } else {
                        $employee['database_status'] = 'existing';
                    }
                }
            }

            unset($employee);

            $validRows = collect($rows)->where('is_valid', true);
            $invalidRows = collect($rows)->where('is_valid', false);

            return [
                'file_name' => basename($filePath),
                'total_rows' => count($rows),
                'valid_rows' => $validRows->count(),
                'invalid_rows' => $invalidRows->count(),

                'new_employees' => $validRows
                    ->where('database_status', 'new')
                    ->count(),

                'existing_employees' => $validRows
                    ->where('database_status', 'existing')
                    ->count(),

                'assessors' => $validRows
                    ->where('is_kpi_assessor', true)
                    ->count(),

                'resigned' => $validRows
                    ->where('employment_status', 'resigned')
                    ->count(),

                'rows' => $rows,

                'can_import' => $invalidRows->isEmpty()
                    && $validRows->isNotEmpty(),
            ];

        } finally {
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        }
    }

    /**
     * Mengubah tanggal Excel menjadi format Y-m-d.
     */
    private function parseJoinDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return ExcelDate::excelToDateTimeObject((float) $value)
                    ->format('Y-m-d');
            }

            return Carbon::parse(trim((string) $value))
                ->format('Y-m-d');

        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Menyimpan data karyawan hasil preview.
     *
     * Akun yang sudah ada tidak diperbarui atau dibuat ulang.
     * Password awal akun baru disimpan melalui
     * EmployeeCredentialService.
     */
    public function import(array $preview): array
    {
        if (
            empty($preview['can_import']) ||
            empty($preview['rows']) ||
            ($preview['invalid_rows'] ?? 0) > 0
        ) {
            throw ValidationException::withMessages([
                'file' => 'Preview belum valid. Impor tidak dapat dilakukan.',
            ]);
        }

        $credentials = [];
        $credentialFile = null;

        try {
            $result = DB::transaction(function () use (
                $preview,
                &$credentials,
                &$credentialFile
            ) {
                $created = 0;
                $skipped = 0;

                foreach ($preview['rows'] as $employee) {
                    if (empty($employee['is_valid'])) {
                        throw new \RuntimeException(
                            'Terdapat data karyawan yang tidak valid.'
                        );
                    }

                    $existing = User::where('nik', $employee['nik'])
                        ->lockForUpdate()
                        ->first();

                    if ($existing) {
                        if ($existing->role === 'admin') {
                            throw new \RuntimeException(
                                'NIK bertabrakan dengan akun administrator.'
                            );
                        }

                        // Tidak mengubah akun yang sudah ada.
                        $skipped++;

                        continue;
                    }

                    // Password awal acak.
                    $initialPassword = Str::random(20);

                    $user = User::create([
                        'nik' => $employee['nik'],
                        'name' => $employee['name'],
                        'email' => $employee['nik'] . '@kpi-jikong.local',
                        'password' => $initialPassword,
                        'role' => 'employee',

                        'division' => $employee['division'],
                        'department' => $employee['department'],
                        'level' => $employee['level'],
                        'position' => $employee['position'],
                        'join_date' => $employee['join_date'],

                        'employment_status' => $employee['employment_status'],
                        'is_kpi_assessor' => $employee['is_kpi_assessor'],
                        'must_change_password' => true,
                    ]);

                    $credentials[] = [
                        'nik' => $user->nik,
                        'name' => $user->name,
                        'initial_password' => $initialPassword,
                    ];

                    $created++;
                }

                // Gunakan service yang sama dengan fitur tambah karyawan.
                if ($created > 0) {
                    $credentialFile = $this->credentialService->store(
                        $credentials
                    );

                    if (! $credentialFile) {
                        throw new \RuntimeException(
                            'File kredensial gagal dibuat.'
                        );
                    }
                }

                return [
                    'created' => $created,
                    'skipped_existing' => $skipped,
                    'total_processed' => $created + $skipped,
                ];
            }, 3);

            return array_merge($result, [
                'credential_file' => $credentialFile,
            ]);

        } catch (Throwable $exception) {
            // Jika transaksi gagal, hapus file kredensial.
            $this->credentialService->delete($credentialFile);

            throw $exception;
        }
    }
}
