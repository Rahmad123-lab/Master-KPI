<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiPeriod;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Statistik Karyawan
        |--------------------------------------------------------------------------
        */

        $totalEmployees = User::query()
            ->where('role', 'employee')
            ->where('employment_status', 'active')
            ->count();

        $totalResigned = User::query()
            ->where('role', 'employee')
            ->where('employment_status', 'resigned')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 2. Periode KPI yang Sedang Dikelola
        |--------------------------------------------------------------------------
        |
        | Prioritas:
        | 1. Periode dengan status open.
        | 2. Jika tidak ada, ambil periode draft terbaru.
        |
        | Desember 2026 merupakan awal siklus KPI 2027.
        |
        */

        $period = KpiPeriod::query()
            ->whereIn('status', ['open', 'draft'])
            ->orderByRaw("
                CASE
                    WHEN status = 'open' THEN 0
                    ELSE 1
                END
            ")
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->first();

        $activePeriod = $period?->period_name ?? '-';
        $periodStatus = $period?->status;

        /*
        |--------------------------------------------------------------------------
        | 3. Progres Penilaian Periode yang Dikelola
        |--------------------------------------------------------------------------
        |
        | Hanya menghitung assessment dengan status:
        | - verified
        | - published
        |
        | Data historis tidak dicampurkan dengan progres periode ini.
        |
        */

        $totalParticipants = 0;
        $assessedEmployees = 0;
        $notAssessedEmployees = 0;
        $assessmentProgress = 0;

        if ($period) {
            $totalParticipants = DB::table('kpi_period_participants')
                ->where('kpi_period_id', $period->id)
                ->distinct()
                ->count('user_id');

            $finalAssessments = DB::table('kpi_assessments')
                ->where('kpi_period_id', $period->id)
                ->whereIn('status', ['verified', 'published']);

            $assessedEmployees = (clone $finalAssessments)
                ->distinct()
                ->count('user_id');

            $notAssessedEmployees = max(
                0,
                $totalParticipants - $assessedEmployees
            );

            $assessmentProgress = $totalParticipants > 0
                ? round(
                    ($assessedEmployees / $totalParticipants) * 100,
                    1
                )
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Konfigurasi Siklus Historis KPI 2026
        |--------------------------------------------------------------------------
        |
        | Periode:
        | Desember 2025 - November 2026
        |
        | Hanya assessment verified dan published yang dihitung.
        |
        */

        $cycleYear = 2026;
        $cycleStartYear = $cycleYear - 1;

        /*
         * Filter periode historis agar konsisten digunakan
         * pada distribusi grade dan grafik performa.
         */

        $applyCycleFilter = function ($query) use (
            $cycleYear,
            $cycleStartYear
        ) {
            $query->where(function ($periodQuery) use (
                $cycleYear,
                $cycleStartYear
            ) {
                $periodQuery
                    ->where(function ($q) use ($cycleStartYear) {
                        $q->where('period.year', $cycleStartYear)
                            ->where('period.month', 12);
                    })
                    ->orWhere(function ($q) use ($cycleYear) {
                        $q->where('period.year', $cycleYear)
                            ->whereBetween('period.month', [1, 11]);
                    });
            });
        };

        /*
        |--------------------------------------------------------------------------
        | 5. Distribusi Grade Historis
        |--------------------------------------------------------------------------
        |
        | Tidak menggunakan periode terbaru.
        | Distribusi dihitung dari seluruh siklus KPI 2026.
        |
        */

        $gradeQuery = DB::table('kpi_assessments as assessment')
            ->join(
                'kpi_periods as period',
                'period.id',
                '=',
                'assessment.kpi_period_id'
            )
            ->whereIn('assessment.status', ['verified', 'published'])
            ->whereNotNull('assessment.grade');

        $applyCycleFilter($gradeQuery);

        $grades = $gradeQuery
            ->select(
                'assessment.grade',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('assessment.grade')
            ->pluck('total', 'grade');

        $gradeA = (int) ($grades['A'] ?? 0);
        $gradeB = (int) ($grades['B'] ?? 0);
        $gradeC = (int) ($grades['C'] ?? 0);
        $gradeK = (int) ($grades['K'] ?? 0);

        $totalGraded = $gradeA + $gradeB + $gradeC + $gradeK;

        /*
        |--------------------------------------------------------------------------
        | 6. Sepuluh Penilaian Terbaru
        |--------------------------------------------------------------------------
        |
        | Menampilkan hasil verified dan published.
        | Tidak dibatasi siklus agar riwayat terbaru tetap terlihat.
        |
        */

        $recentAssessments = DB::table('kpi_assessments as assessment')
            ->join(
                'users as employee',
                'employee.id',
                '=',
                'assessment.user_id'
            )
            ->join(
                'kpi_periods as period',
                'period.id',
                '=',
                'assessment.kpi_period_id'
            )
            ->whereIn('assessment.status', ['verified', 'published'])
            ->orderByDesc('period.year')
            ->orderByDesc('period.month')
            ->orderByDesc('assessment.updated_at')
            ->limit(10)
            ->get([
                'employee.nik',
                'employee.name as employee_name',
                'period.period_name as period',
                'assessment.total_score as score',
                'assessment.grade',
                'assessment.status',
            ]);

        /*
        |--------------------------------------------------------------------------
        | 7. Grafik Performa KPI Historis
        |--------------------------------------------------------------------------
        |
        | Menghitung rata-rata total_score per bulan.
        | Bulan tanpa data diberi nilai null, bukan 0.
        |
        */

        $monthlyQuery = DB::table('kpi_assessments as assessment')
            ->join(
                'kpi_periods as period',
                'period.id',
                '=',
                'assessment.kpi_period_id'
            )
            ->whereIn('assessment.status', ['verified', 'published'])
            ->whereNotNull('assessment.total_score');

        $applyCycleFilter($monthlyQuery);

        $monthlyScores = $monthlyQuery
            ->select(
                'period.year',
                'period.month',
                DB::raw('AVG(assessment.total_score) as average_score')
            )
            ->groupBy('period.year', 'period.month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . $item->month;
            });

        $monthLabels = [
            'Des',
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sep',
            'Okt',
            'Nov',
        ];

        $monthlyPerformance = [];

        /*
         * Helper untuk mengambil nilai rata-rata bulanan.
         * Jika tidak ada data, kembalikan null.
         */

        $getMonthlyAverage = function ($key) use ($monthlyScores) {
            if (!isset($monthlyScores[$key])) {
                return null;
            }

            return round(
                (float) $monthlyScores[$key]->average_score,
                2
            );
        };

        // Desember 2025
        $monthlyPerformance[] = $getMonthlyAverage(
            $cycleStartYear . '-12'
        );

        // Januari - November 2026
        for ($month = 1; $month <= 11; $month++) {
            $monthlyPerformance[] = $getMonthlyAverage(
                $cycleYear . '-' . $month
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Kirim Data ke Dashboard
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalResigned',

            'activePeriod',
            'periodStatus',

            'totalParticipants',
            'assessedEmployees',
            'notAssessedEmployees',
            'assessmentProgress',

            'gradeA',
            'gradeB',
            'gradeC',
            'gradeK',
            'totalGraded',

            'recentAssessments',

            'monthLabels',
            'monthlyPerformance',
            'cycleYear'
        ));
    }
}
