<?php

namespace App\Http\Controllers;

use App\Exports\MonitoringKpiExport;
use App\Models\KpiPeriod;
use App\Models\KpiPointRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MonitoringKpiController extends Controller
{
    /**
     * Memastikan pengguna adalah Deputy Department Head aktif.
     */
    private function authorizeDeputy(): void
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->isKpiDeputyApprover(),
            403,
            'Anda tidak memiliki akses ke Monitoring KPI Departemen.'
        );
    }

    /**
     * Validasi filter periode.
     */
    private function validatedPeriodId(Request $request): ?int
    {
        $validated = $request->validate([
            'period_id' => [
                'nullable',
                'integer',
                'exists:kpi_periods,id',
            ],
        ]);

        return isset($validated['period_id'])
            ? (int) $validated['period_id']
            : null;
    }

    /**
     * Query dasar pengajuan point yang sudah disetujui.
     */
    private function approvedRequestsQuery(?int $periodId = null)
    {
        $query = KpiPointRequest::query()
            ->where('status', 'approved')
            ->whereNotNull('approved_points');

        if ($periodId !== null) {
            $query->where('kpi_period_id', $periodId);
        }

        return $query;
    }

    /**
     * Monitoring penambahan point KPI departemen.
     */
    public function index(Request $request)
    {
        $this->authorizeDeputy();

        $selectedPeriod = $this->validatedPeriodId($request);

        /*
        |--------------------------------------------------------------------------
        | Daftar periode
        |--------------------------------------------------------------------------
        */

        $periods = KpiPeriod::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Query dasar
        |--------------------------------------------------------------------------
        */

        $baseQuery = $this->approvedRequestsQuery($selectedPeriod);

        /*
        |--------------------------------------------------------------------------
        | Statistik utama
        |--------------------------------------------------------------------------
        */

        $totalRequests = (clone $baseQuery)->count();

        $totalApprovedPoints = (clone $baseQuery)
            ->sum('approved_points');

        $totalEmployees = (clone $baseQuery)
            ->distinct()
            ->count('employee_id');

        $totalSectionHeads = (clone $baseQuery)
            ->distinct()
            ->count('submitted_by');

        /*
        |--------------------------------------------------------------------------
        | Grafik tren penambahan point per bulan
        |--------------------------------------------------------------------------
        */

        $monthlyTrend = (clone $baseQuery)
            ->whereNotNull('event_date')
            ->selectRaw("
                YEAR(event_date) AS trend_year,
                MONTH(event_date) AS trend_month,
                DATE_FORMAT(MIN(event_date), '%b %Y') AS month_label
            ")
            ->selectRaw('COUNT(id) AS total_requests')
            ->selectRaw('SUM(approved_points) AS total_points')
            ->groupByRaw('YEAR(event_date), MONTH(event_date)')
            ->orderByRaw('YEAR(event_date) ASC, MONTH(event_date) ASC')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Rekap berdasarkan kategori kegiatan
        |--------------------------------------------------------------------------
        */

        $categorySummary = (clone $baseQuery)
            ->join(
                'kpi_point_rules',
                'kpi_point_requests.kpi_point_rule_id',
                '=',
                'kpi_point_rules.id'
            )
            ->select([
                'kpi_point_rules.id',
                'kpi_point_rules.rule_name',
            ])
            ->selectRaw(
                'COUNT(kpi_point_requests.id) AS total_requests'
            )
            ->selectRaw(
                'SUM(kpi_point_requests.approved_points) AS total_points'
            )
            ->groupBy(
                'kpi_point_rules.id',
                'kpi_point_rules.rule_name'
            )
            ->orderByDesc('total_points')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Rekap berdasarkan Section Head pengaju
        |--------------------------------------------------------------------------
        */

        $sectionHeadSummary = (clone $baseQuery)
            ->join(
                'users',
                'kpi_point_requests.submitted_by',
                '=',
                'users.id'
            )
            ->select([
                'users.id',
                'users.name',
                'users.position',
            ])
            ->selectRaw(
                'COUNT(kpi_point_requests.id) AS total_requests'
            )
            ->selectRaw(
                'SUM(kpi_point_requests.approved_points) AS total_points'
            )
            ->groupBy(
                'users.id',
                'users.name',
                'users.position'
            )
            ->orderByDesc('total_points')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Rekap berdasarkan karyawan penerima
        |--------------------------------------------------------------------------
        */

        $employeeSummary = (clone $baseQuery)
            ->join(
                'users',
                'kpi_point_requests.employee_id',
                '=',
                'users.id'
            )
            ->select([
                'users.id',
                'users.nik',
                'users.name',
                'users.position',
                'users.department',
                'users.division',
            ])
            ->selectRaw(
                'COUNT(kpi_point_requests.id) AS total_requests'
            )
            ->selectRaw(
                'SUM(kpi_point_requests.approved_points) AS total_points'
            )
            ->groupBy(
                'users.id',
                'users.nik',
                'users.name',
                'users.position',
                'users.department',
                'users.division'
            )
            ->orderByDesc('total_points')
            ->orderBy('users.name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Riwayat pengajuan yang disetujui
        |--------------------------------------------------------------------------
        */

        $latestRequests = (clone $baseQuery)
            ->with([
                'employee:id,name,nik,position',
                'submitter:id,name,nik,position',
                'period:id,period_name',
                'rule:id,rule_name',
                'reviewer:id,name,nik,position',
            ])
            ->latest('reviewed_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Tampilkan halaman
        |--------------------------------------------------------------------------
        */

        return view('monitoring-kpi.index', compact(
            'periods',
            'selectedPeriod',
            'totalRequests',
            'totalApprovedPoints',
            'totalEmployees',
            'totalSectionHeads',
            'monthlyTrend',
            'categorySummary',
            'sectionHeadSummary',
            'employeeSummary',
            'latestRequests'
        ));
    }

    /**
     * Ekspor laporan monitoring KPI.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $this->authorizeDeputy();

        $periodId = $this->validatedPeriodId($request);

        $fileName = 'Laporan_Monitoring_KPI_Departemen_'
            . now()->format('Ymd_His')
            . '.xlsx';

        return Excel::download(
            new MonitoringKpiExport($periodId),
            $fileName
        );
    }
}
