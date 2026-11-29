<?php

namespace App\Http\Controllers;

use App\Models\KpiAssessment;
use App\Models\KpiPeriod;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        abort_unless(
            $user
                && $user->isActive()
                && $user->isEmployee(),
            403,
            'Anda tidak memiliki akses ke dashboard karyawan.'
        );

        $isDeputy = $user->isKpiDeputyApprover();
        $isSectionHead = $user->isKpiSectionHead();

        $statistics = [];
        $latestAssessments = collect();
        $latestKpi = null;
        $latestEmployeeAssessment = null;

        $publishedKpiCount = 0;
        $averageKpi = 0;
        $averageKpiCount = 0;

        // Data khusus dashboard karyawan.
        $monthlyChart = [
            'labels' => [],
            'values' => [],
        ];

        $monthlyHistory = collect();
        $chartYears = collect();
        $chartYear = (int) now()->year;

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY
        |--------------------------------------------------------------------------
        */

        $assessmentQuery = KpiAssessment::query()
            ->with([
                'employee:id,name,nik,position,department,kpi_supervisor_id',
                'period:id,period_name,year,month',
            ]);

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD DEPUTY DEPARTMENT HEAD
        |--------------------------------------------------------------------------
        */

        if ($isDeputy) {

            $deputyQuery = (clone $assessmentQuery)
                ->visibleToDeputy();

            $statistics = [
                'total' => (clone $deputyQuery)->count(),

                'draft' => (clone $deputyQuery)
                    ->where('status', 'draft')
                    ->count(),

                'pending_approval' => (clone $deputyQuery)
                    ->where('status', 'verified')
                    ->count(),

                'published' => (clone $deputyQuery)
                    ->where('status', 'published')
                    ->count(),
            ];

            $latestAssessments = (clone $deputyQuery)
                ->where('status', 'verified')
                ->with('verifier:id,name')
                ->orderByDesc('verified_at')
                ->orderByDesc('id')
                ->take(8)
                ->get();

            $publishedKpiCount = $statistics['published'];
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD SECTION HEAD
        |--------------------------------------------------------------------------
        */

        
elseif ($isSectionHead) {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SECTION HEAD
    |--------------------------------------------------------------------------
    | Kedua Section Head memiliki akses penilaian untuk seluruh karyawan
    | Departemen Kendali dan Pengukuran.
    | Tidak menggunakan kpi_supervisor_id sebagai pembatas.
    */

    $sectionHeadQuery = (clone $assessmentQuery)
        ->whereHas('employee', function ($query) {
            $query->whereIn('department', [
                'Kendali dan Pengukuran',
                'Kendali & Pengukuran',
            ]);
        });

    $statistics = [
        'total' => (clone $sectionHeadQuery)->count(),

        'draft' => (clone $sectionHeadQuery)
            ->where('status', 'draft')
            ->count(),

        'verified' => (clone $sectionHeadQuery)
            ->where('status', 'verified')
            ->count(),

        'published' => (clone $sectionHeadQuery)
            ->where('status', 'published')
            ->count(),
    ];

    $latestAssessments = (clone $sectionHeadQuery)
        ->with([
            'employee:id,name,nik,position,department',
            'period:id,period_name,year,month',
        ])
        ->orderByRaw("
            CASE
                WHEN status = 'draft' THEN 1
                WHEN status = 'verified' THEN 2
                WHEN status = 'published' THEN 3
                ELSE 4
            END
        ")
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->take(8)
        ->get();
}


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD KARYAWAN
        |--------------------------------------------------------------------------
        */

        else {

            /*
            |--------------------------------------------------------------------------
            | PENILAIAN TERBARU
            |--------------------------------------------------------------------------
            */

            $latestEmployeeAssessment = KpiAssessment::query()
                ->with('period:id,period_name,year,month')
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            /*
            |--------------------------------------------------------------------------
            | QUERY KPI YANG SUDAH DIPUBLIKASIKAN
            |--------------------------------------------------------------------------
            */

            $publishedQuery = KpiAssessment::query()
                ->where('user_id', $user->id)
                ->where('status', 'published');

            $publishedKpiCount = (clone $publishedQuery)
                ->count();

            $averageKpiCount = (clone $publishedQuery)
                ->whereNotNull('total_score')
                ->count();

            $averageKpi = (float) (
                (clone $publishedQuery)
                    ->whereNotNull('total_score')
                    ->avg('total_score') ?? 0
            );

            /*
            |--------------------------------------------------------------------------
            | KPI TERAKHIR YANG SUDAH DIPUBLIKASIKAN
            |--------------------------------------------------------------------------
            */

            $latestKpi = (clone $publishedQuery)
                ->with([
                    'period:id,period_name,year,month',
                    'publisher:id,name',
                ])
                ->whereHas('period')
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
                ->orderByDesc('kpi_assessments.id')
                ->first();

            /*
            |--------------------------------------------------------------------------
            | TAHUN PENILAIAN DESember - NOVEMBER
            |--------------------------------------------------------------------------
            */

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

            $monthShortNames = [
                12 => 'Des',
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
            ];

            // Ambil periode yang mempunyai penilaian published.
            $availablePeriods = KpiPeriod::query()
                ->whereHas('assessments', function ($query) use ($user) {
                    $query
                        ->where('user_id', $user->id)
                        ->where('status', 'published');
                })
                ->get(['year', 'month']);

            // Tahun penilaian ditentukan dari tahun November.
            // Desember 2025 sampai November 2026 = Tahun 2026.
            $chartYears = $availablePeriods
                ->map(function ($period) {
                    return (int) $period->month === 12
                        ? (int) $period->year + 1
                        : (int) $period->year;
                })
                ->unique()
                ->sortDesc()
                ->values();

            $requestedYear = request()->query('chart_year');

            if (
                $requestedYear !== null
                && ctype_digit((string) $requestedYear)
                && $chartYears->contains((int) $requestedYear)
            ) {
                $chartYear = (int) $requestedYear;
            } else {
                $chartYear = (int) (
                    $chartYears->first() ?? now()->year
                );
            }

            /*
            |--------------------------------------------------------------------------
            | SUSUN 12 BULAN PERIODE
            |--------------------------------------------------------------------------
            */

            $fiscalMonths = [];

            // Desember tahun sebelumnya.
            $fiscalMonths[] = [
                'year' => $chartYear - 1,
                'month' => 12,
            ];

            // Januari sampai November tahun berjalan.
            for ($month = 1; $month <= 11; $month++) {
                $fiscalMonths[] = [
                    'year' => $chartYear,
                    'month' => $month,
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL DATA PENILAIAN PUBLISHED
            |--------------------------------------------------------------------------
            */

            $monthlyAssessments = (clone $publishedQuery)
                ->whereHas('period', function ($query) use ($chartYear) {
                    $query->where(function ($periodQuery) use ($chartYear) {
                        $periodQuery
                            ->where(function ($q) use ($chartYear) {
                                $q->where('year', $chartYear - 1)
                                    ->where('month', 12);
                            })
                            ->orWhere(function ($q) use ($chartYear) {
                                $q->where('year', $chartYear)
                                    ->whereBetween('month', [1, 11]);
                            });
                    });
                })
                ->with('period:id,period_name,year,month')
                ->whereNotNull('total_score')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | KELOMPOKKAN DATA PER TAHUN DAN BULAN
            |--------------------------------------------------------------------------
            */

            $assessmentsByPeriod = $monthlyAssessments
                ->filter(function ($assessment) {
                    return $assessment->period !== null;
                })
                ->groupBy(function ($assessment) {
                    return sprintf(
                        '%04d-%02d',
                        $assessment->period->year,
                        $assessment->period->month
                    );
                });

            /*
            |--------------------------------------------------------------------------
            | SIAPKAN GRAFIK DAN TABEL RIWAYAT
            |--------------------------------------------------------------------------
            */

            $chartLabels = [];
            $chartValues = [];

            $monthlyHistory = collect();

            $previousScore = null;

            foreach ($fiscalMonths as $period) {

                $key = sprintf(
                    '%04d-%02d',
                    $period['year'],
                    $period['month']
                );

                $periodAssessments = $assessmentsByPeriod->get(
                    $key,
                    collect()
                );

                // Jika ada beberapa record dalam periode yang sama,
                // nilai grafik menggunakan rata-rata nilai periode.
                $score = $periodAssessments->isNotEmpty()
                    ? round(
                        (float) $periodAssessments->avg('total_score'),
                        2
                    )
                    : null;

                // Predikat diambil dari hasil penilaian asli.
                // Untuk beberapa record, ambil record terbaru.
                $latestPeriodAssessment = $periodAssessments
                    ->sortByDesc('id')
                    ->first();

                // Perubahan hanya dihitung jika kedua bulan
                // memiliki nilai yang sudah dipublikasikan.
                $difference = (
                    $score !== null
                    && $previousScore !== null
                )
                    ? round($score - $previousScore, 2)
                    : null;

                $chartLabels[] = $monthShortNames[$period['month']];

                $chartValues[] = $score;

                $monthlyHistory->push([
                    'year' => $period['year'],
                    'month' => $period['month'],

                    'label' => $monthNames[$period['month']]
                        . ' ' . $period['year'],

                    'score' => $score,

                    'grade' => $latestPeriodAssessment?->grade,

                    'difference' => $difference,

                    'assessment_id' => $latestPeriodAssessment?->id,
                ]);

                // Bulan kosong tidak menjadi nilai nol.
                $previousScore = $score;
            }

            $monthlyChart = [
                'labels' => $chartLabels,
                'values' => $chartValues,
            ];

            $statistics = [
                'published' => $publishedKpiCount,
                'has_latest' => $latestEmployeeAssessment !== null,
            ];
        }

        return view('employee.dashboard', compact(
            'user',
            'isDeputy',
            'isSectionHead',
            'statistics',
            'latestAssessments',
            'latestKpi',
            'latestEmployeeAssessment',
            'publishedKpiCount',
            'averageKpi',
            'averageKpiCount',
            'monthlyChart',
            'monthlyHistory',
            'chartYears',
            'chartYear'
        ));
    }
}
