<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EmployeeCredentialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmployeeCredentialController extends Controller
{
    /**
     * Download kredensial karyawan.
     *
     * File hanya dapat diunduh oleh admin yang membuatnya
     * melalui session yang sama.
     */
    public function download(
        Request $request,
        string $filename,
        EmployeeCredentialService $credentialService
    ) {
        // Pastikan pengguna adalah admin.
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // Validasi nama file.
        if (
            basename($filename) !== $filename ||
            ! preg_match(
                '/^employee-credentials-\d{8}-\d{6}-[a-f0-9-]+\.enc$/i',
                $filename
            )
        ) {
            abort(404, 'File kredensial tidak ditemukan.');
        }

        // Pastikan file merupakan hasil proses milik session ini.
        $sessionFilename = $request->session()->get(
            'employee_credential_file'
        );

        if (
            ! is_string($sessionFilename) ||
            ! hash_equals($sessionFilename, $filename)
        ) {
            abort(403, 'Akses file kredensial ditolak.');
        }

        $filePath = storage_path(
            'app/private/employee-credentials/' . $filename
        );

        if (! is_file($filePath)) {
            $request->session()->forget('employee_credential_file');

            abort(404, 'File kredensial sudah tidak tersedia.');
        }

        try {
            // Baca dan dekripsi file.
            $encrypted = file_get_contents($filePath);

            if ($encrypted === false) {
                throw new \RuntimeException(
                    'File kredensial gagal dibaca.'
                );
            }

            $decrypted = Crypt::decryptString($encrypted);

            $credentials = json_decode(
                $decrypted,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (! is_array($credentials) || empty($credentials)) {
                throw new \RuntimeException(
                    'Data kredensial tidak valid.'
                );
            }

            // Siapkan CSV di memori.
            $stream = fopen('php://temp', 'r+');

            if ($stream === false) {
                throw new \RuntimeException(
                    'CSV tidak dapat dibuat.'
                );
            }

            fputcsv(
                $stream,
                ['NIK', 'Nama Karyawan', 'Password Awal'],
                ',',
                '"',
                '\\'
            );

            foreach ($credentials as $credential) {
                if (
                    ! is_array($credential) ||
                    ! isset(
                        $credential['nik'],
                        $credential['name'],
                        $credential['initial_password']
                    )
                ) {
                    continue;
                }

                fputcsv(
                    $stream,
                    [
                        $this->safeCsvValue($credential['nik']),
                        $this->safeCsvValue($credential['name']),
                        $this->safeCsvValue(
                            $credential['initial_password']
                        ),
                    ],
                    ',',
                    '"',
                    '\\'
                );
            }

            rewind($stream);

            $csvContent = stream_get_contents($stream);

            fclose($stream);

            if ($csvContent === false || $csvContent === '') {
                throw new \RuntimeException(
                    'Isi CSV kosong atau gagal dibuat.'
                );
            }

            // Hapus file terenkripsi setelah CSV berhasil disiapkan.
            $credentialService->delete($filename);

            // Download hanya dapat dilakukan satu kali.
            $request->session()->forget('employee_credential_file');

            $downloadName = 'employee-credentials-'
                . now()->format('Ymd-His')
                . '.csv';

            return response($csvContent, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'
                    . $downloadName . '"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ]);

        } catch (Throwable $exception) {
            Log::error('Gagal mengunduh kredensial karyawan.', [
                'filename' => $filename,
                'message' => $exception->getMessage(),
            ]);

            abort(500, 'File kredensial gagal diproses. Silakan hubungi administrator.');
        }
    }

    /**
     * Mencegah formula injection ketika CSV dibuka di spreadsheet.
     */
    private function safeCsvValue($value): string
    {
        $value = (string) $value;

        if (preg_match('/^[\s]*[=+\-@]/u', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}
