<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiPeriod;
use App\Models\KpiAssessment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KpiPeriodController extends Controller
{
    /**
     * Menampilkan daftar periode KPI.
     */
    public function index()
    {
        $periods = KpiPeriod::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(12);

        $statistics = [
            'total' => KpiPeriod::count(),
            'draft' => KpiPeriod::where('status', 'draft')->count(),
            'open' => KpiPeriod::where('status', 'open')->count(),
            'published' => KpiPeriod::where('status', 'published')->count(),
            'closed' => KpiPeriod::where('status', 'closed')->count(),
        ];

        return view('admin.kpi-periods.index', compact(
            'periods',
            'statistics'
        ));
    }

            /**
         * Menampilkan detail periode KPI.
         */
        public function show(int $id)
        {
            $period = KpiPeriod::withCount([
                'participants',
                'assessments',
            ])->findOrFail($id);

            // Jumlah karyawan aktif yang terdaftar sebagai peserta.
            $totalEmployees = $period->participants()
                ->whereHas('employee', function ($query) {
                    $query->where('role', 'employee')
                        ->where('employment_status', 'active');
                })
                ->count();

            // Ringkasan penilaian pada periode ini.
            $assessmentStatistics = [
                'total' => $period->assessments()->count(),

                'draft' => $period->assessments()
                    ->where('status', 'draft')
                    ->count(),

                'verified' => $period->assessments()
                    ->where('status', 'verified')
                    ->count(),

                'published' => $period->assessments()
                    ->where('status', 'published')
                    ->count(),
            ];

            return view('admin.kpi-periods.show', compact(
                'period',
                'totalEmployees',
                'assessmentStatistics'
            ));
        }

    /**
     * Membuat periode KPI baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => [
                'required',
                'integer',
                'between:1,12',
                Rule::unique('kpi_periods')
                    ->where('year', $request->year),
            ],
            'year' => [
                'required',
                'integer',
                'between:2020,2100',
            ],
        ], [
            'month.required' => 'Bulan wajib dipilih.',
            'month.between' => 'Bulan tidak valid.',
            'month.unique' => 'Periode bulan dan tahun tersebut sudah tersedia.',
            'year.required' => 'Tahun wajib diisi.',
            'year.between' => 'Tahun tidak valid.',
        ]);

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        KpiPeriod::create([
            'period_name' => $monthNames[$validated['month']]
                . ' ' . $validated['year'],
            'month' => $validated['month'],
            'year' => $validated['year'],
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.kpi-periods.index')
            ->with('success', 'Periode KPI berhasil dibuat.');
    }
    /**
 * Mengubah status periode KPI.
 */
public function updateStatus(Request $request, int $id)
{
    $period = KpiPeriod::findOrFail($id);

    $validated = $request->validate([
        'status' => [
            'required',
            Rule::in(['draft', 'open', 'published', 'closed']),
        ],
    ], [
        'status.required' => 'Status periode wajib dipilih.',
        'status.in' => 'Status periode tidak valid.',
    ]);

    $newStatus = $validated['status'];
    $currentStatus = $period->status;

    // Periode yang sudah ditutup tidak dapat dibuka kembali.
    if ($currentStatus === 'closed') {
        return back()->with(
            'error',
            'Periode yang sudah ditutup tidak dapat diubah kembali.'
        );
    }

    // Periode hanya dapat dibuka dari status Draft.
    if ($newStatus === 'open' && $currentStatus !== 'draft') {
        return back()->with(
            'error',
            'Periode hanya dapat dibuka dari status Draft.'
        );
    }

    // Publikasi hanya dapat dilakukan dari status Open.
    if ($newStatus === 'published' && $currentStatus !== 'open') {
        return back()->with(
            'error',
            'Periode harus berstatus Dibuka sebelum dipublikasikan.'
        );
    }

    // Penutupan hanya dapat dilakukan setelah publikasi.
    if ($newStatus === 'closed' && $currentStatus !== 'published') {
        return back()->with(
            'error',
            'Periode harus dipublikasikan sebelum ditutup.'
        );
    }

    $period->update([
        'status' => $newStatus,
    ]);

    return redirect()
        ->route('admin.kpi-periods.show', $period->id)
        ->with('success', 'Status periode berhasil diperbarui.');
}
}
