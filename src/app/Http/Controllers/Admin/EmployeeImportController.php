<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EmployeeCredentialService;
use App\Services\EmployeeExcelImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class EmployeeImportController extends Controller
{
    public function __construct(
        private EmployeeExcelImportService $importService,
        private EmployeeCredentialService $credentialService
    ) {}

    /**
     * Menampilkan halaman import karyawan.
     */
    public function index()
    {
        return view('admin.employees.import');
    }

    /**
     * Upload Excel dan tampilkan preview.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:10240',
            ],
        ], [
            'file.required' => 'Silakan pilih file Excel.',
            'file.mimes' => 'Format file harus XLSX atau XLS.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $file = $request->file('file');

        $fileName = Str::uuid()
            . '.'
            . $file->getClientOriginalExtension();

        $filePath = $file->storeAs(
            'employee-imports',
            $fileName,
            'local'
        );

        try {
            $preview = $this->importService->preview(
                Storage::disk('local')->path($filePath)
            );

            // Hapus preview sebelumnya jika ada.
            $oldImport = $request->session()->get('employee_import');

            if (! empty($oldImport['file_path'])) {
                Storage::disk('local')->delete(
                    $oldImport['file_path']
                );
            }

            $request->session()->put('employee_import', [
                'file_path' => $filePath,
                'file_name' => $file->getClientOriginalName(),
                'preview' => $preview,
            ]);

            return view('admin.employees.import-preview', [
                'preview' => $preview,
            ]);

        } catch (Throwable $exception) {
            Storage::disk('local')->delete($filePath);

            report($exception);

            return back()->withErrors([
                'file' => 'File Excel gagal diproses. Periksa format dan isi file.',
            ]);
        }
    }

    /**
     * Konfirmasi dan jalankan import karyawan.
     */
    public function import(Request $request)
    {
        $importData = $request->session()->get('employee_import');

        if (
            ! $importData ||
            empty($importData['file_path'])
        ) {
            throw ValidationException::withMessages([
                'file' => 'Sesi preview tidak ditemukan. Silakan upload ulang file.',
            ]);
        }

        $filePath = Storage::disk('local')->path(
            $importData['file_path']
        );

        if (! is_file($filePath)) {
            $request->session()->forget('employee_import');

            throw ValidationException::withMessages([
                'file' => 'File Excel sudah tidak tersedia. Silakan upload ulang.',
            ]);
        }

        try {
            // Baca ulang Excel agar tidak hanya mengandalkan data sesi.
            $preview = $this->importService->preview($filePath);

            if (! $preview['can_import']) {
                throw ValidationException::withMessages([
                    'file' => 'Data Excel tidak valid. Periksa kembali preview.',
                ]);
            }

            $result = $this->importService->import($preview);

            // Import berhasil: hapus file Excel sementara.
            Storage::disk('local')->delete(
                $importData['file_path']
            );

            $request->session()->forget('employee_import');

           // Bersihkan kredensial lama yang belum diunduh.
            $oldCredentialFile = $request->session()->get(
                'employee_credential_file'
            );

            if ($oldCredentialFile) {
                $this->credentialService->delete($oldCredentialFile);
            }

            // Simpan file kredensial baru.
            if (! empty($result['credential_file'])) {
                $request->session()->put(
                    'employee_credential_file',
                    $result['credential_file']
                );
            } else {
                $request->session()->forget(
                    'employee_credential_file'
                );
            }

            return redirect()
                ->route('admin.employees.import')
                ->with('import_result', $result);

        } catch (Throwable $exception) {
            report($exception);

            throw $exception;
        }
    }

    /**
     * Membatalkan preview import.
     */
    public function cancel(Request $request)
    {
        $importData = $request->session()->get('employee_import');

        if (! empty($importData['file_path'])) {
            Storage::disk('local')->delete(
                $importData['file_path']
            );
        }

        $request->session()->forget('employee_import');

        return redirect()
            ->route('admin.employees.import')
            ->with('success', 'Preview import dibatalkan.');
    }
}
