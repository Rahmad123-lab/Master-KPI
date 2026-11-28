<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiPeriod;
use App\Services\KpiExcelImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class KpiImportController extends Controller
{
    /**
     * Menampilkan halaman upload KPI.
     */
    public function index(int $periodId)
    {
        $period = KpiPeriod::findOrFail($periodId);

        return view('admin.kpi-periods.import', compact('period'));
    }

    /**
     * Upload dan preview file Excel KPI.
     */
    public function preview(
        Request $request,
        int $periodId,
        KpiExcelImportService $importService
    ) {
        $period = KpiPeriod::findOrFail($periodId);

        if ($period->status !== 'draft') {
            return back()->with(
                'error',
                'Import hanya dapat dilakukan pada periode berstatus Draft.'
            );
        }

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:20480',
            ],
        ], [
            'file.required' => 'Silakan pilih file Excel KPI.',
            'file.mimes' => 'Format file harus XLSX atau XLS.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $path = $request->file('file')->store(
            'kpi-imports',
            'local'
        );

        $absolutePath = Storage::disk('local')->path($path);

        try {
            $preview = $importService->preview(
                $absolutePath,
                $period
            );

            session([
                'kpi_import_preview_path' => $path,
                'kpi_import_preview_period' => $period->id,
            ]);

            return view(
                'admin.kpi-periods.import-preview',
                compact('period', 'preview')
            );
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            report($exception);

            return back()->with(
                'error',
                'Gagal membaca file Excel: ' . $exception->getMessage()
            );
        }
    }


    /**
     * Memproses dan menyimpan hasil import KPI.
     */
    public function process(
        int $periodId,
        KpiExcelImportService $importService
    ) {
        $period = KpiPeriod::findOrFail($periodId);

        if ($period->status !== 'draft') {
            return redirect()
                ->route('admin.kpi-import.index', $period->id)
                ->with('error', 'Import hanya dapat dilakukan pada periode Draft.');
        }

        $path = session('kpi_import_preview_path');
        $previewPeriod = session('kpi_import_preview_period');

        if (!$path || $previewPeriod != $period->id) {
            return redirect()
                ->route('admin.kpi-import.index', $period->id)
                ->with('error', 'Sesi preview tidak ditemukan. Silakan upload ulang file Excel.');
        }

        if (!Storage::disk('local')->exists($path)) {
            session()->forget([
                'kpi_import_preview_path',
                'kpi_import_preview_period',
            ]);

            return redirect()
                ->route('admin.kpi-import.index', $period->id)
                ->with('error', 'File sementara tidak ditemukan. Silakan upload ulang.');
        }

        try {
            $result = $importService->import(
                Storage::disk('local')->path($path),
                $period,
                auth()->id()
            );

            Storage::disk('local')->delete($path);

            session()->forget([
                'kpi_import_preview_path',
                'kpi_import_preview_period',
            ]);

            return redirect()
                ->route('admin.kpi-periods.show', $period->id)
                ->with(
                    'success',
                    "Import berhasil. {$result['imported_rows']} penilaian dan {$result['detail_rows']} rincian KPI berhasil disimpan."
                );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Import gagal: ' . $exception->getMessage()
            );
        }
    }


    /**
     * Membatalkan preview dan menghapus file sementara.
     */
    public function cancel(int $periodId)
    {
        $period = KpiPeriod::findOrFail($periodId);

        $path = session('kpi_import_preview_path');
        $previewPeriod = session('kpi_import_preview_period');

        if ($previewPeriod == $period->id && $path) {
            Storage::disk('local')->delete($path);

            session()->forget([
                'kpi_import_preview_path',
                'kpi_import_preview_period',
            ]);
        }

        return redirect()
            ->route('admin.kpi-import.index', $period->id)
            ->with('success', 'Preview import dibatalkan.');
    }
}
