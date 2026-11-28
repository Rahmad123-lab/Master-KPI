<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;

class EmployeeCredentialService
{
    /**
     * Simpan kredensial dalam file terenkripsi.
     *
     * @param array<int, array{
     *     nik: string,
     *     name: string,
     *     initial_password: string
     * }> $credentials
     */
    public function store(array $credentials): ?string
    {
        if (empty($credentials)) {
            return null;
        }

        $directory = storage_path(
            'app/private/employee-credentials'
        );

        if (
            ! is_dir($directory) &&
            ! mkdir($directory, 0700, true) &&
            ! is_dir($directory)
        ) {
            throw new RuntimeException(
                'Folder kredensial tidak dapat dibuat.'
            );
        }

        $fileName = 'employee-credentials-'
            . now()->format('Ymd-His')
            . '-'
            . Str::uuid()
            . '.enc';

        $filePath = $directory
            . DIRECTORY_SEPARATOR
            . $fileName;

        $json = json_encode(
            $credentials,
            JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT
        );

        $encrypted = Crypt::encryptString($json);

        $written = file_put_contents(
            $filePath,
            $encrypted,
            LOCK_EX
        );

        if ($written === false) {
            throw new RuntimeException(
                'File kredensial gagal disimpan.'
            );
        }

        @chmod($filePath, 0600);

        return $fileName;
    }

    /**
     * Hapus file kredensial jika proses transaksi gagal.
     */
    public function delete(?string $fileName): void
    {
        if (! $fileName) {
            return;
        }

        $fileName = basename($fileName);

        $filePath = storage_path(
            'app/private/employee-credentials/' . $fileName
        );

        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }
}
