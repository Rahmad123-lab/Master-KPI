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
        $currentYear = now()->year;

        // 1. Statistik karyawan
        $totalEmployees = User::query()
            ->where('role', 'employee')
            ->where('employment_status', 'active')
            ->count();

        $totalResigned = User::query()
            ->where('role', 'employee')
            ->where('employment_status', 'resigned')
            ->count();

        
        // 2. Periode KPI aktif atau periode Draft terbaru
        $period = KpiPeriod::query()
            ->whereIn('status', ['open', 'draft'])
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->first();

        $activePeriod = $period?->period_name ?? '-';
        $periodStatus = $period?->status;


        // Default statistik penilaian
        $assessedEmployees = 0;
        $notAssessedEmployees = 0;

        $gradeA = 0;
        $gradeB = 0;
        $gradeC = 0;
        $gradeK = 0;

        $totalGraded = 0;

        // 3. Statistik berdasarkan periode yang sedang dibuka
        if ($period) {
            $participantCount = DB::table('kpi_period_participants')
                ->where('kpi_period_id', $period->id)
                ->count();

            $finalAssessments = DB::table('kpi_assessments')
                ->where('kpi_period_id', $period->id)
                ->whereIn('status', ['verified', 'published']);

            $assessedEmployees = (clone $finalAssessments)
                ->distinct('user_id')
                ->count('user_id');

            $notAssessedEmployees = max(
                0,
                $participantCount - $assessedEmployees
            );

            $grades = (clone $finalAssessments)
                ->whereNotNull('grade')
                ->select('grade', DB::raw('COUNT(*) as total'))
                ->groupBy('grade')
                ->pluck('total', 'grade');

            $gradeA = (int) ($grades['A'] ?? 0);
            $gradeB = (int) ($grades['B'] ?? 0);
            $gradeC = (int) ($grades['C'] ?? 0);
            $gradeK = (int) ($grades['K'] ?? 0);

            $totalGraded = $gradeA + $gradeB + $gradeC + $gradeK;
        }

        // 4. Penilaian terbaru yang sudah diverifikasi atau dipublikasikan
        $recentAssessments = DB::table('kpi_assessments as assessment')
            ->join('users as employee', 'employee.id', '=', 'assessment.user_id')
            ->join('kpi_periods as period', 'period.id', '=', 'assessment.kpi_period_id')
            ->whereIn('assessment.status', ['verified', 'published'])
            ->where('period.year', $currentYear)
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
        
        // Grafik Performa KPI Bulanan
        $monthlyScores = DB::table('kpi_assessments as assessment')
            ->join('kpi_periods as period', 'period.id', '=', 'assessment.kpi_period_id')
            ->whereIn('assessment.status', ['verified', 'published'])
            ->where('period.year', $currentYear)
            ->whereNotNull('assessment.total_score')
            ->select(
                'period.month',
                DB::raw('AVG(assessment.total_score) as average_score')
            )
            ->groupBy('period.month')
            ->pluck('average_score', 'month');

        $monthLabels = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $monthlyPerformance = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyPerformance[] = round(
                (float) ($monthlyScores[$month] ?? 0),
                2
            );
        }


        
        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalResigned',
            'activePeriod',
            'periodStatus',
            'assessedEmployees',
            'notAssessedEmployees',
            'gradeA',
            'gradeB',
            'gradeC',
            'gradeK',
            'totalGraded',
            'recentAssessments',
            'monthLabels',
            'monthlyPerformance'
        ));

    }
}
