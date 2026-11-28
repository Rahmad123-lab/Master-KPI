<?php

namespace App\Services;

use App\Models\KpiAssessment;
use App\Models\KpiAssessmentDetail;
use App\Models\KpiPeriod;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use RuntimeException;

class KpiExcelImportService
{
    private const DEPARTMENT = 'Kendali & Pengukuran';

    /**
     * Preview import KPI historis.
     *
     * Identifikasi karyawan:
     * 1. NIK Summary -> NIK master.
     * 2. Nama Summary -> nama master.
     * 3. Nama Summary -> alias master.
     *
     * Identifikasi sheet:
     * 1. Ekstrak NIK dari teks A1.
     * 2. Jika NIK sheet duplikat, gunakan nama tab sheet.
     * 3. Jika NIK tidak ditemukan, gunakan nama tab sheet
     *    hanya jika hasilnya unik.
     *
     * Preview tidak menyimpan data ke database.
     */
    public function preview(string $filePath, KpiPeriod $period): array
    {
        if (!is_file($filePath)) {
            throw new RuntimeException('File Excel tidak ditemukan.');
        }

        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);

        $sheetNames = $reader->listWorksheetNames($filePath);

        if (!in_array('Summary', $sheetNames, true)) {
            throw new RuntimeException(
                'Sheet Summary tidak ditemukan dalam file Excel.'
            );
        }

        /*
         * 1. Baca Summary.
         */
        $reader->setLoadSheetsOnly(['Summary']);
        $spreadsheet = $reader->load($filePath);

        try {
            $summary = $spreadsheet->getSheetByName('Summary');

            if (!$summary) {
                throw new RuntimeException(
                    'Sheet Summary tidak dapat dibaca.'
                );
            }

            $summaryRows = $this->readSummaryRows($summary);
        } finally {
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        }

        if (empty($summaryRows)) {
            throw new RuntimeException(
                'Tidak ditemukan data karyawan pada sheet Summary.'
            );
        }

        /*
         * 2. Ambil master karyawan.
         *
         * NIK dicari pada seluruh master agar data historis
         * tetap bisa ditemukan meskipun departemen saat ini
         * berbeda dari departemen pada periode historis.
         *
         * Tidak ada perubahan pada data master.
         */
        $employees = User::query()
            ->where('role', 'employee')
            ->get();

        $employeesByNik = $employees
            ->filter(fn ($employee) => !empty($employee->nik))
            ->groupBy(
                fn ($employee) => $this->normalizeNik($employee->nik)
            );

        // Pencocokan nama biasa dibatasi pada departemen target.
        $departmentEmployees = $employees
            ->filter(
                fn ($employee) =>
                    $employee->department === self::DEPARTMENT
            )
            ->values();

        $employeesByName = $departmentEmployees->groupBy(
            fn ($employee) => $this->normalizeName($employee->name)
        );

        /*
         * 3. Ambil alias nama.
         */
        $aliasesByName = collect();

        if (DB::getSchemaBuilder()->hasTable('employee_name_aliases')) {
            $aliases = DB::table('employee_name_aliases as a')
                ->join('users as u', 'u.id', '=', 'a.user_id')
                ->where('u.role', 'employee')
                ->where('u.department', self::DEPARTMENT)
                ->get([
                    'a.normalized_alias',
                    'a.alias_name',
                    'a.user_id',
                ]);

            $aliasesByName = $aliases->keyBy(
                fn ($alias) => $this->normalizeName(
                    $alias->normalized_alias
                )
            );
        }

        /*
         * 4. Baca seluruh sheet individu.
         *
         * Penting:
         * A1 berisi kalimat identitas, bukan hanya NIK.
         *
         * Contoh:
         * "Nama yang dinilai: Fajar Gumilang / 28B09140474"
         *
         * Karena itu NIK harus diekstrak dari teks A1.
         */
        $sheetRecords = [];

        foreach ($sheetNames as $sheetName) {
            if ($sheetName === 'Summary') {
                continue;
            }

            $reader->setLoadSheetsOnly([$sheetName]);
            $individualSpreadsheet = $reader->load($filePath);

            try {
                $sheet = $individualSpreadsheet->getSheet(0);

                $identityText = $sheet
                    ->getCell('A1')
                    ->getFormattedValue();

                $sheetNik = $this->extractNikFromText($identityText);

                $sheetRecords[] = [
                    'sheet_name' => $sheetName,
                    'normalized_sheet_name' =>
                        $this->normalizeName($sheetName),

                    'identity_text' => (string) $identityText,
                    'nik' => $sheetNik,

                    'details' => $this->readEmployeeDetails($sheet),

                    'total' => $this->numericValue(
                        $sheet->getCell('E24')->getCalculatedValue()
                    ),

                    'grade' => $this->normalizeGrade(
                        $sheet->getCell('D25')->getCalculatedValue()
                    ),
                ];
            } finally {
                $individualSpreadsheet->disconnectWorksheets();
                unset($individualSpreadsheet);
            }
        }

        /*
         * 5. Cocokkan setiap Summary dengan sheet individu.
         *
         * Contoh:
         *
         * Sheet Luthfi:
         * NIK 28B05220336
         *
         * Sheet Joko:
         * NIK 28B05220336 (salah, seharusnya NIK Rahmad)
         *
         * Summary Luthfi:
         * NIK 28B05220336, nama Muhammad Luthfi
         *
         * Summary Rahmad:
         * NIK 28B04250068, nama Rahmad Joko S. Situmorang
         *
         * Sistem akan menggunakan nama tab untuk membedakan
         * sheet Luthfi dan Joko ketika NIK A1 duplikat.
         */
        $rows = [];
        $warnings = [];
        $matchedEmployeeIds = [];
        $usedSheetNames = [];

        foreach ($summaryRows as $row) {
            $nik = $row['nik'];
            $name = $row['name'];
            $normalizedName = $this->normalizeName($name);

            $messages = [];
            $status = 'valid';

            /*
             * 5A. Cocokkan karyawan dengan master.
             */
            $employee = null;
            $matchMethod = null;

            // Prioritas pertama: NIK.
            $nikEmployees = $employeesByNik->get($nik, collect());

            if ($nikEmployees->count() === 1) {
                $employee = $nikEmployees->first();
                $matchMethod = 'nik';
            } elseif ($nikEmployees->count() > 1) {
                $status = 'invalid';
                $messages[] =
                    'NIK ditemukan pada lebih dari satu akun master.';
            }

            // Prioritas kedua: nama asli.
            if (!$employee && $status === 'valid') {
                $matchedNames = $employeesByName->get(
                    $normalizedName,
                    collect()
                );

                if ($matchedNames->count() === 1) {
                    $employee = $matchedNames->first();
                    $matchMethod = 'exact_name';

                    $messages[] =
                        'Karyawan ditemukan berdasarkan nama master.';
                } elseif ($matchedNames->count() > 1) {
                    $status = 'invalid';
                    $messages[] =
                        'Nama ditemukan pada lebih dari satu akun master.';
                }
            }

            // Prioritas ketiga: alias.
            if (!$employee && $status === 'valid') {
                $alias = $aliasesByName->get($normalizedName);

                if ($alias) {
                    $employee = $departmentEmployees->firstWhere(
                        'id',
                        $alias->user_id
                    );

                    if ($employee) {
                        $matchMethod = 'alias';

                        $messages[] =
                            'Karyawan ditemukan melalui alias nama.';
                    }
                }
            }

            if (!$employee && $status === 'valid') {
                $status = 'invalid';

                $messages[] =
                    'NIK dan nama karyawan tidak ditemukan dalam master maupun tabel alias.';
            }

            // Informasi historis untuk karyawan lintas departemen.
            if (
                $employee &&
                $employee->department !== self::DEPARTMENT
            ) {
                $messages[] =
                    'Data diproses sebagai riwayat KPI Kendali & Pengukuran. '
                    . 'Departemen master saat ini: '
                    . ($employee->department ?? '-')
                    . '. Data master tidak diubah.';
            }

            /*
             * 5B. Cegah satu karyawan muncul dua kali.
             */
            if ($employee && $status === 'valid') {
                if (isset($matchedEmployeeIds[$employee->id])) {
                    $status = 'invalid';

                    $messages[] =
                        'Karyawan yang sama muncul lebih dari satu kali dalam Summary.';
                } else {
                    $matchedEmployeeIds[$employee->id] = $nik;
                }
            }

            /*
             * 5C. Cari sheet individu.
             */
            $sheetMatch = $this->findEmployeeSheet(
                $nik,
                $name,
                $sheetRecords
            );

            $individual = $sheetMatch['record'];

            if ($sheetMatch['error']) {
                $status = 'invalid';
                $messages[] = $sheetMatch['error'];
            }

            if (!$individual) {
                $messages[] =
                    'Sheet individu untuk karyawan ini tidak ditemukan.';
                
                if ($status === 'valid') {
                    $status = 'invalid';
                }
            } else {
                $employeeSheet = $individual['sheet_name'];

                // Satu sheet hanya boleh dipakai satu karyawan.
                if (isset($usedSheetNames[$employeeSheet])) {
                    $status = 'invalid';

                    $messages[] =
                        'Sheet individu sudah digunakan oleh karyawan lain.';
                } else {
                    $usedSheetNames[$employeeSheet] = $nik;
                }

                if ($individual['total'] === null) {
                    $status = 'invalid';

                    $messages[] =
                        'Total Score pada sel E24 tidak valid.';
                }

                if (!$individual['grade']) {
                    $status = 'invalid';

                    $messages[] =
                        'Grade pada sel D25 tidak valid.';
                }

                // Informasikan bila NIK pada sheet tidak sesuai.
                if (
                    $individual['nik'] !== '' &&
                    $individual['nik'] !== $nik
                ) {
                    $messages[] =
                        'NIK pada identitas sheet berbeda dengan NIK Summary. Sheet dipilih berdasarkan nama tab.';
                }
            }

            /*
             * 5D. Cek assessment yang sudah tersedia.
             *
             * Hanya dilakukan jika karyawan dan sheet
             * sudah berhasil diidentifikasi.
             */
            if (
                $employee &&
                $individual &&
                $status === 'valid'
            ) {
                $existingAssessment = KpiAssessment::query()
                    ->where('kpi_period_id', $period->id)
                    ->where('user_id', $employee->id)
                    ->exists();

                if ($existingAssessment) {
                    $status = 'duplicate';

                    $messages[] =
                        'Assessment karyawan untuk periode ini sudah tersedia. Data lama tidak akan ditimpa.';
                }
            }

            /*
             * 5E. Ambil nilai Summary dan detail individu.
             */
            $details = $individual['details'] ?? [];

            $individualTotal = $individual['total'] ?? null;
            $individualGrade = $individual['grade'] ?? null;
            $employeeSheet = $individual['sheet_name'] ?? null;

            $summaryScore = $row['score'] ?? $individualTotal;
            $summaryGrade = $row['grade'] ?? $individualGrade;

            // Catat perbedaan nilai Summary dan sheet individu.
            if (
                $individual &&
                $individualTotal !== null &&
                $summaryScore !== null &&
                abs($individualTotal - $summaryScore) > 0.01
            ) {
                $warnings[] = [
                    'nik' => $nik,
                    'name' => $name,
                    'message' =>
                        'Nilai Summary berbeda dengan Total Score sheet individu.',
                ];
            }

            if (
                $individual &&
                $individualGrade &&
                $summaryGrade &&
                $individualGrade !== $summaryGrade
            ) {
                $warnings[] = [
                    'nik' => $nik,
                    'name' => $name,
                    'message' =>
                        'Grade Summary berbeda dengan grade sheet individu.',
                ];
            }

            /*
             * 5F. Susun hasil preview.
             */
            $rows[] = [
                'nik' => $nik,
                'name' => $name,

                'level' => $row['level'],
                'category' => $row['category'],

                'score' => $summaryScore,
                'grade' => $summaryGrade,

                'individual_total' => $individualTotal,
                'individual_grade' => $individualGrade,

                'employee_id' => $employee?->id,
                'employee_name' => $employee?->name,
                'employee_master_nik' => $employee?->nik,

                'match_method' => $matchMethod,
                'employee_sheet' => $employeeSheet,

                'details' => $details,

                'status' => $status,
                'messages' => $messages,
            ];
        }

        /*
         * 6. Hitung hasil preview.
         */
        $validRows = collect($rows)
            ->where('status', 'valid')
            ->count();

        $invalidRows = collect($rows)
            ->where('status', 'invalid')
            ->count();

        $duplicateRows = collect($rows)
            ->where('status', 'duplicate')
            ->count();

        return [
            'file_name' => basename($filePath),
            'period_id' => $period->id,
            'period_name' => $period->period_name,

            'total_rows' => count($rows),
            'valid_rows' => $validRows,
            'invalid_rows' => $invalidRows,
            'duplicate_rows' => $duplicateRows,
            'warning_count' => count($warnings),

            // Duplikat tidak menghalangi import baris valid.
            // Baris invalid tetap harus diperiksa.
            'can_import' => (
                $validRows > 0 &&
                $invalidRows === 0
            ),

            'rows' => $rows,
            'warnings' => $warnings,
        ];
    }

    /**
     * Cari sheet individu untuk seorang karyawan.
     *
     * NIK digunakan sebagai identitas utama.
     * Nama tab digunakan untuk menyelesaikan NIK duplikat
     * atau sebagai fallback jika NIK tidak ditemukan.
     */
    private function findEmployeeSheet(
        string $nik,
        string $employeeName,
        array $sheetRecords
    ): array {
        $normalizedEmployeeName = $this->normalizeName($employeeName);

        $nikCandidates = collect($sheetRecords)
            ->filter(
                fn ($record) =>
                    $record['nik'] !== '' &&
                    $record['nik'] === $nik
            )
            ->values();

        /*
         * NIK hanya cocok dengan satu sheet.
         * NIK menjadi identitas utama.
         */
        if ($nikCandidates->count() === 1) {
            return [
                'record' => $nikCandidates->first(),
                'error' => null,
            ];
        }

        /*
         * NIK duplikat:
         * gunakan nama tab untuk membedakan.
         */
        if ($nikCandidates->count() > 1) {
            $matchedByName = $nikCandidates
                ->filter(
                    fn ($record) =>
                        $this->sheetNameMatchesEmployee(
                            $record['normalized_sheet_name'],
                            $normalizedEmployeeName
                        )
                )
                ->values();

            if ($matchedByName->count() === 1) {
                return [
                    'record' => $matchedByName->first(),
                    'error' => null,
                ];
            }

            return [
                'record' => null,
                'error' =>
                    'Ditemukan beberapa sheet dengan NIK yang sama dan nama tab tidak dapat membedakannya secara unik.',
            ];
        }

        /*
         * NIK tidak ditemukan:
         * cari nama tab yang cocok dengan nama Summary.
         */
        $nameCandidates = collect($sheetRecords)
            ->filter(
                fn ($record) =>
                    $this->sheetNameMatchesEmployee(
                        $record['normalized_sheet_name'],
                        $normalizedEmployeeName
                    )
            )
            ->values();

        if ($nameCandidates->count() === 1) {
            return [
                'record' => $nameCandidates->first(),
                'error' => null,
            ];
        }

        if ($nameCandidates->count() > 1) {
            return [
                'record' => null,
                'error' =>
                    'Lebih dari satu nama sheet cocok dengan nama karyawan. Perlu pemeriksaan manual.',
            ];
        }

        return [
            'record' => null,
            'error' => null,
        ];
    }

    /**
     * Periksa apakah nama tab sheet merupakan bagian
     * dari nama karyawan.
     *
     * Contoh:
     * Sheet "Joko"
     * Nama "Rahmad Joko S. Situmorang"
     *
     * Hasil: cocok.
     *
     * Sheet "Luthfi"
     * Nama "Muhammad Luthfi"
     *
     * Hasil: cocok.
     */
    private function sheetNameMatchesEmployee(
        string $normalizedSheetName,
        string $normalizedEmployeeName
    ): bool {
        if (
            $normalizedSheetName === '' ||
            $normalizedEmployeeName === ''
        ) {
            return false;
        }

        $pattern = '/(?:^|\s)'
            . preg_quote($normalizedSheetName, '/')
            . '(?:\s|$)/u';

        return preg_match($pattern, $normalizedEmployeeName) === 1;
    }

    /**
     * Ekstrak NIK dari teks identitas sel A1.
     *
     * Contoh:
     * "Nama yang dinilai: Fajar Gumilang / 28B09140474"
     *
     * Hasil:
     * "28B09140474"
     */
    private function extractNikFromText(mixed $value): string
    {
        $text = strtoupper(trim((string) $value));

        if (preg_match('/\b(28B\d{8})\b/', $text, $matches)) {
            return $matches[1];
        }

        return '';
    }

    /**
     * Membaca data Summary KPI bulanan.
     *
     * C = NIK
     * D = Nama
     * E = Level
     * F = Kategori
     * G = Point AVG
     * H = Grade
     *
     * Header: baris 7
     * Data: mulai baris 8
     */
    private function readSummaryRows(Worksheet $sheet): array
    {
        $rows = [];

        for (
            $row = 8;
            $row <= $sheet->getHighestRow();
            $row++
        ) {
            $nik = $this->normalizeNik(
                $sheet->getCell("C{$row}")->getFormattedValue()
            );

            $name = trim(
                (string) $sheet->getCell("D{$row}")->getFormattedValue()
            );

            if ($nik === '' || $name === '') {
                continue;
            }

            $rows[] = [
                'nik' => $nik,
                'name' => $name,

                'level' => $sheet
                    ->getCell("E{$row}")
                    ->getCalculatedValue(),

                'category' => trim(
                    (string) $sheet
                        ->getCell("F{$row}")
                        ->getFormattedValue()
                ),

                'score' => $this->numericValue(
                    $sheet
                        ->getCell("G{$row}")
                        ->getCalculatedValue()
                ),

                'grade' => $this->normalizeGrade(
                    $sheet
                        ->getCell("H{$row}")
                        ->getCalculatedValue()
                ),

                'excel_row' => $row,
            ];
        }

        return $rows;
    }

    /**
     * Membaca rincian indikator karyawan.
     *
     * A = Kategori
     * B = Nama indikator
     * C = Metode dan poin penilaian
     * D = Ketentuan pencapaian
     * E = Pencapaian / perubahan poin
     */
    private function readEmployeeDetails(Worksheet $sheet): array
    {
        $details = [];
        $currentCategory = null;

        for ($row = 4; $row <= 18; $row++) {
            $category = trim(
                (string) $sheet
                    ->getCell("A{$row}")
                    ->getFormattedValue()
            );

            if ($category !== '') {
                $currentCategory = $category;
            }

            $indicatorName = trim(
                (string) $sheet
                    ->getCell("B{$row}")
                    ->getFormattedValue()
            );

            $description = trim(
                (string) $sheet
                    ->getCell("C{$row}")
                    ->getFormattedValue()
            );

            $scoringInstruction = trim(
                (string) $sheet
                    ->getCell("D{$row}")
                    ->getFormattedValue()
            );

            $actualValue = $this->numericValue(
                $sheet
                    ->getCell("E{$row}")
                    ->getCalculatedValue()
            );

            if ($indicatorName === '' && $description === '') {
                continue;
            }

            $details[] = [
                'excel_row' => $row,
                'category' => $currentCategory,
                'indicator_name' => $indicatorName,
                'description' => $description,
                'scoring_instruction' => $scoringInstruction,
                'actual_value' => $actualValue,
            ];
        }

        return $details;
    }

    /**
     * Import hanya baris valid.
     *
     * Data disimpan dalam satu transaksi.
     * assessor_id historis tidak diisi karena tidak diketahui.
     */
    public function import(
        string $filePath,
        KpiPeriod $period,
        ?int $createdBy = null
    ): array {
        $preview = $this->preview($filePath, $period);

        if (!$preview['can_import']) {
            throw new RuntimeException(
                'Import dibatalkan karena masih terdapat data invalid.'
            );
        }

        return DB::transaction(function () use (
            $preview,
            $period,
            $createdBy
        ) {
            $imported = 0;
            $detailCount = 0;
            $participantCount = 0;
            $skippedDuplicates = 0;

            foreach ($preview['rows'] as $row) {
                if ($row['status'] === 'duplicate') {
                    $skippedDuplicates++;
                    continue;
                }

                if (
                    $row['status'] !== 'valid' ||
                    empty($row['employee_id'])
                ) {
                    continue;
                }

                /*
                 * Periksa ulang assessment sebelum insert.
                 */
                $existingAssessment = KpiAssessment::query()
                    ->where('kpi_period_id', $period->id)
                    ->where('user_id', $row['employee_id'])
                    ->lockForUpdate()
                    ->first();

                if ($existingAssessment) {
                    $skippedDuplicates++;
                    continue;
                }

                /*
                 * Daftarkan peserta periode.
                 */
                $inserted = DB::table('kpi_period_participants')
                    ->insertOrIgnore([
                        'kpi_period_id' => $period->id,
                        'user_id' => $row['employee_id'],
                        'added_by' => $createdBy,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                if ($inserted > 0) {
                    $participantCount++;
                }

                /*
                 * Simpan assessment historis.
                 *
                 * assessor_id sengaja tidak diisi.
                 */
                $assessment = KpiAssessment::create([
                    'kpi_period_id' => $period->id,
                    'user_id' => $row['employee_id'],

                    'base_score' => $row['score'],
                    'total_score' => $row['individual_total'],
                    'grade' => $row['individual_grade'],

                    'status' => 'draft',
                    'created_by' => $createdBy,
                ]);

                /*
                 * Simpan detail KPI.
                 */
                foreach ($row['details'] as $index => $detail) {
                    $indicatorName = trim(
                        (string) ($detail['indicator_name'] ?? '')
                    );

                    $description = trim(
                        (string) ($detail['description'] ?? '')
                    );

                    $scoringInstruction = trim(
                        (string) ($detail['scoring_instruction'] ?? '')
                    );

                    if ($indicatorName === '') {
                        $indicatorName = $description !== ''
                            ? $description
                            : 'Indikator Excel ' .
                                ($detail['excel_row'] ?? ($index + 1));
                    }

                    $notes = implode("\n\n", array_filter(
                        [
                            $description,
                            $scoringInstruction,
                        ],
                        fn ($value) => $value !== ''
                    ));

                    KpiAssessmentDetail::create([
                        'kpi_assessment_id' => $assessment->id,
                        'kpi_indicator_id' => null,
                        'indicator_code' => null,

                        'indicator_name' => $indicatorName,
                        'category' => $detail['category'] ?? null,

                        'target_value' => null,
                        'actual_value' => $detail['actual_value'] ?? null,
                        'unit' => null,
                        'weight' => null,
                        'score' => null,

                        'notes' => $notes !== '' ? $notes : null,
                        'sort_order' => $index + 1,
                    ]);

                    $detailCount++;
                }

                $imported++;
            }

            return [
                'imported_rows' => $imported,
                'detail_rows' => $detailCount,
                'participant_rows' => $participantCount,
                'skipped_duplicate_rows' => $skippedDuplicates,
                'period_id' => $period->id,
            ];
        });
    }

    /**
     * Normalisasi NIK.
     */
    private function normalizeNik(mixed $value): string
    {
        return strtoupper(
            preg_replace(
                '/\s+/',
                '',
                trim((string) $value)
            )
        );
    }

    /**
     * Normalisasi nama.
     * Konsisten dengan normalisasi alias.
     */
    private function normalizeName(mixed $value): string
    {
        $name = trim((string) $value);
        $name = Str::ascii($name);
        $name = mb_strtolower($name, 'UTF-8');

        $name = preg_replace(
            '/[^a-z0-9]+/',
            ' ',
            $name
        );

        return trim(
            preg_replace('/\s+/', ' ', $name)
        );
    }

    /**
     * Konversi nilai Excel ke angka.
     */
    private function numericValue(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        return null;
    }

    /**
     * Normalisasi grade KPI.
     */
    private function normalizeGrade(mixed $value): ?string
    {
        $grade = strtoupper(trim((string) $value));

        return in_array($grade, ['A', 'B', 'C', 'K'], true)
            ? $grade
            : null;
    }
}
