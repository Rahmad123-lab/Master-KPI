<?php

namespace App\Http\Controllers;

use App\Exports\MonitoringKpiExport;
use App\Models\KpiAssessment;
use App\Models\KpiPeriod;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class MonitoringKpiController extends Controller
{
    private function authorizeDeputy(): void
    {
        abort_unless(
            Auth::user()?->isKpiDeputyApprover(),
            403,
            'Anda tidak memiliki akses ke Monitoring KPI.'
        );
    }

    private function validatedPeriodId(Request $request): ?int
    {
        $validated = $request->validate([
            'period_id' => ['nullable', 'integer', 'exists:kpi_periods,id'],
        ]);

        return isset($validated['period_id'])
            ? (int) $validated['period_id']
            : null;
    }

    private function publishedAssessmentsQuery(?int $periodId = null)
    {
        $query = KpiAssessment::query()
            ->published()
            ->visibleToDeputy()
            ->with([
                'period',
                'employee',
                'assessor',
                'publisher',
            ]);

        if ($periodId) {
            $query->where('kpi_period_id', $periodId);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $this->authorizeDeputy();

        $periodId = $this->validatedPeriodId($request);

        $periods = KpiPeriod::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $assessments = $this->publishedAssessmentsQuery($periodId)
            ->orderByDesc('published_at')
            ->get();

        // Statistik utama
        $totalAssessments = $assessments->count();

        $totalEmployees = $assessments
            ->pluck('user_id')
            ->unique()
            ->count();

        $averageScore = $assessments->avg('total_score') ?? 0;

        $highestScore = $assessments->max('total_score') ?? 0;

        // Tren penilaian berdasarkan periode KPI
        $monthlyTrend = $assessments
            ->groupBy('kpi_period_id')
            ->map(function ($items) {
                $period = $items->first()->period;

                return (object) [
                    'period_id' => $period?->id,
                    'month_label' => $period?->period_name ?? '-',
                    'total_assessments' => $items->count(),
                    'average_score' => round(
                        (float) $items->avg('total_score'),
                        2
                    ),
                ];
            })
            ->sortBy(function ($item) {
                return sprintf(
                    '%04d-%02d',
                    $item->period_id
                        ? KpiPeriod::find($item->period_id)?->year ?? 0
                        : 0,
                    $item->period_id
                        ? KpiPeriod::find($item->period_id)?->month ?? 0
                        : 0
                );
            })
            ->values();

        // Distribusi predikat
        $gradeSummary = $assessments
            ->groupBy(fn ($item) => $item->grade ?: 'Belum ada predikat')
            ->map(function ($items, $grade) {
                return (object) [
                    'grade' => $grade,
                    'total_assessments' => $items->count(),
                    'average_score' => round(
                        (float) $items->avg('total_score'),
                        2
                    ),
                ];
            })
            ->sortBy('grade')
            ->values();

        // Rekap berdasarkan Section Head / assessor
        $sectionHeadSummary = $assessments
            ->groupBy('assessor_id')
            ->map(function ($items) {
                $assessor = $items->first()->assessor;

                return (object) [
                    'name' => $assessor?->name ?? 'Assessor tidak ditemukan',
                    'total_assessments' => $items->count(),
                    'total_employees' => $items
                        ->pluck('user_id')
                        ->unique()
                        ->count(),
                    'average_score' => round(
                        (float) $items->avg('total_score'),
                        2
                    ),
                ];
            })
            ->sortByDesc('total_assessments')
            ->values();

        // Ranking hasil penilaian karyawan
        $employeeSummary = $assessments
            ->groupBy('user_id')
            ->map(function ($items) {
                $employee = $items->first()->employee;

                return (object) [
                    'user_id' => $employee?->id,
                    'name' => $employee?->name ?? 'Karyawan tidak ditemukan',
                    'nik' => $employee?->nik ?? '-',
                    'position' => $employee?->position ?? '-',
                    'department' => $employee?->department ?? '-',
                    'total_assessments' => $items->count(),
                    'average_score' => round(
                        (float) $items->avg('total_score'),
                        2
                    ),
                    'latest_grade' => $items
                        ->sortByDesc('published_at')
                        ->first()
                        ?->grade,
                ];
            })
            ->sortByDesc('average_score')
            ->values();

        // Riwayat publikasi, 15 data per halaman
        $latestCollection = $assessments
            ->sortByDesc('published_at')
            ->values();

        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $latestAssessments = new LengthAwarePaginator(
            $latestCollection->forPage($currentPage, $perPage)->values(),
            $latestCollection->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $selectedPeriod = $periodId;

        return view('monitoring-kpi.index', compact(
            'periods',
            'selectedPeriod',
            'totalAssessments',
            'totalEmployees',
            'averageScore',
            'highestScore',
            'monthlyTrend',
            'gradeSummary',
            'sectionHeadSummary',
            'employeeSummary',
            'latestAssessments'
        ));
    }

    public function export(Request $request)
    {
        $this->authorizeDeputy();

        $periodId = $this->validatedPeriodId($request);

        $filename = 'Laporan_Monitoring_KPI_' .
            now()->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new MonitoringKpiExport($periodId),
            $filename
        );
    }
}
