<?php

namespace App\Http\Controllers;

use App\Models\KpiAssessment;
use App\Models\KpiPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployeeKpiController extends Controller
{
    /**
     * Pastikan pengguna adalah karyawan aktif.
     */
    private function authorizeEmployee(): void
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->isActive() && $user->isEmployee(),
            403,
            'Anda tidak memiliki akses ke halaman penilaian KPI.'
        );
    }

    /**
     * Query penilaian yang sudah dipublikasikan
     * dan hanya milik pengguna yang sedang login.
     */
    private function publishedAssessments()
    {
        return KpiAssessment::query()
            ->where('user_id', Auth::id())
            ->published();
    }

    /**
     * Urutkan penilaian berdasarkan tahun dan bulan periode,
     * dari periode terbaru ke periode terlama.
     */
    private function orderByLatestPeriod($query)
    {
        return $query
            ->orderByDesc(
                KpiPeriod::query()
                    ->select('year')
                    ->whereColumn(
                        'kpi_periods.id',
                        'kpi_assessments.kpi_period_id'
                    )
                    ->limit(1)
            )
            ->orderByDesc(
                KpiPeriod::query()
                    ->select('month')
                    ->whereColumn(
                        'kpi_periods.id',
                        'kpi_assessments.kpi_period_id'
                    )
                    ->limit(1)
            )
            ->orderByDesc('kpi_assessments.id');
    }

    /**
     * Membuat data grafik KPI bulanan untuk satu tahun.
     *
     * Bulan tanpa penilaian menggunakan null,
     * sehingga grafik tidak turun ke angka nol.
     */
    private function monthlyChartData(int $year): array
    {
        $monthLabels = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $monthlyAssessments = $this->publishedAssessments()
            ->whereHas('period', function ($query) use ($year) {
                $query->where('year', $year);
            })
            ->with('period')
            ->whereNotNull('total_score')
            ->get();

        /*
         * Ambil nilai berdasarkan bulan.
         * Jika terdapat lebih dari satu penilaian dalam bulan
         * yang sama, gunakan rata-ratanya.
         */
        $monthlyScores = $monthlyAssessments
            ->groupBy(function ($assessment) {
                return (int) $assessment->period->month;
            })
            ->map(function ($assessments) {
                return round(
                    (float) $assessments->avg('total_score'),
                    2
                );
            });

        $labels = [];
        $values = [];

        foreach ($monthLabels as $month => $label) {
            $labels[] = $label;

            $values[] = $monthlyScores->has($month)
                ? (float) $monthlyScores->get($month)
                : null;
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'year' => $year,
        ];
    }

    /**
     * Halaman Penilaian Saya.
     */
    public function index(Request $request): View
    {
        $this->authorizeEmployee();

        $validated = $request->validate([
            'period_id' => [
                'nullable',
                'integer',
                'exists:kpi_periods,id',
            ],
        ]);

        $userId = Auth::id();

        // Daftar periode yang sudah memiliki penilaian terpublikasi.
        $periods = KpiPeriod::query()
            ->whereHas('assessments', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->published();
            })
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        // Query penilaian berdasarkan filter periode.
        $assessmentQuery = $this->publishedAssessments()
            ->with(['period', 'employee']);

        if (!empty($validated['period_id'])) {
            $assessmentQuery->where(
                'kpi_period_id',
                $validated['period_id']
            );
        }

        $assessments = $this->orderByLatestPeriod(
            clone $assessmentQuery
        )
            ->paginate(10)
            ->withQueryString();

        // Ambil penilaian terbaru berdasarkan periode KPI.
        $latestQuery = $this->publishedAssessments()
            ->with([
                'period',
                'details' => function ($query) {
                    $query->orderBy('sort_order')
                        ->orderBy('id');
                },
            ]);

        if (!empty($validated['period_id'])) {
            $latestQuery->where(
                'kpi_period_id',
                $validated['period_id']
            );
        }

        $latestAssessment = $this->orderByLatestPeriod(
            $latestQuery
        )->first();

        // Rata-rata nilai berdasarkan filter periode jika dipilih.
        $averageScore = (clone $assessmentQuery)
            ->whereNotNull('total_score')
            ->avg('total_score');

        $averageCount = (clone $assessmentQuery)
            ->whereNotNull('total_score')
            ->count();

        return view('employee.kpi.index', compact(
            'periods',
            'assessments',
            'latestAssessment',
            'averageScore',
            'averageCount'
        ));
    }

    /**
     * Halaman Riwayat KPI.
     */
    public function history(Request $request): View
    {
        $this->authorizeEmployee();

        $validated = $request->validate([
            'year' => [
                'nullable',
                'integer',
                'min:2000',
                'max:2100',
            ],
        ]);

        $userId = Auth::id();

        // Daftar tahun yang tersedia untuk filter.
        $years = KpiPeriod::query()
            ->whereHas('assessments', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->published();
            })
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        // Tentukan tahun grafik:
        // gunakan tahun filter atau tahun terbaru yang tersedia.
        $chartYear = !empty($validated['year'])
            ? (int) $validated['year']
            : (int) ($years->first() ?? now()->year);

        // Query dasar penilaian yang sudah dipublikasikan.
        $query = $this->publishedAssessments()
            ->with(['period', 'employee']);

        // Terapkan filter tahun pada tabel riwayat.
        if (!empty($validated['year'])) {
            $query->whereHas('period', function ($periodQuery) use ($validated) {
                $periodQuery->where('year', $validated['year']);
            });
        }

        // Hitung rata-rata dari nilai yang sudah dipublikasikan.
        // Bulan tanpa nilai tidak dihitung sebagai nol.
        $averageScore = (clone $query)
            ->whereNotNull('total_score')
            ->avg('total_score');

        $averageCount = (clone $query)
            ->whereNotNull('total_score')
            ->count();

        // Urutkan berdasarkan tahun dan bulan KPI,
        // bukan berdasarkan tanggal publikasi.
        $assessments = $this->orderByLatestPeriod(
            clone $query
        )
            ->paginate(12)
            ->withQueryString();

        // Data grafik bulanan berdasarkan tahun yang dipilih.
        $monthlyChart = $this->monthlyChartData($chartYear);

        return view('employee.kpi.history', compact(
            'assessments',
            'years',
            'averageScore',
            'averageCount',
            'monthlyChart',
            'chartYear'
        ));
    }

    /**
     * Detail penilaian KPI.
     */
    public function show(int $id): View
    {
        $this->authorizeEmployee();

        $assessment = $this->publishedAssessments()
            ->with([
                'period',
                'employee',
                'details' => function ($query) {
                    $query->orderBy('sort_order')
                        ->orderBy('id');
                },
                'details.indicator',
                'publisher',
                'verifier',
            ])
            ->findOrFail($id);

        return view('employee.kpi.show', compact('assessment'));
    }
}
