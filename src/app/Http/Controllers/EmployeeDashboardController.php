<?php

namespace App\Http\Controllers;

use App\Models\KpiAssessment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    private const DEPARTMENT = 'Kendali & Pengukuran';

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

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY KPI
        |--------------------------------------------------------------------------
        */

        $assessmentQuery = KpiAssessment::query()
            ->with([
                'employee:id,name,nik,position,department,kpi_supervisor_id',
                'period:id,period_name',
            ])
            ->whereHas('employee', function ($query) {
                $query->where(
                    'department',
                    self::DEPARTMENT
                );
            });

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD DEPUTY DEPARTMENT HEAD
        |--------------------------------------------------------------------------
        */

        if ($isDeputy) {

            $statistics = [
                'total' => (clone $assessmentQuery)->count(),

                'draft' => (clone $assessmentQuery)
                    ->where('status', 'draft')
                    ->count(),

                'pending_approval' => (clone $assessmentQuery)
                    ->where('status', 'verified')
                    ->count(),

                'published' => (clone $assessmentQuery)
                    ->where('status', 'published')
                    ->count(),
            ];

            // Daftar penilaian yang menunggu persetujuan akhir.
            $latestAssessments = (clone $assessmentQuery)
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

            // Hanya penilaian untuk karyawan yang menjadi bawahan Section Head.
            $sectionHeadQuery = (clone $assessmentQuery)
                ->whereHas('employee', function ($query) use ($user) {
                    $query->where(
                        'kpi_supervisor_id',
                        $user->id
                    );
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

            // Prioritaskan penilaian draft untuk ditindaklanjuti.
            $latestAssessments = (clone $sectionHeadQuery)
                ->with('employee:id,name,nik,position')
                ->orderByRaw("
                    CASE
                        WHEN status = 'draft' THEN 1
                        WHEN status = 'verified' THEN 2
                        WHEN status = 'published' THEN 3
                        ELSE 4
                    END
                ")
                ->orderByDesc('created_at')
                ->take(8)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD KARYAWAN
        |--------------------------------------------------------------------------
        */

        else {

            // Penilaian terbaru milik karyawan.
            // Status boleh ditampilkan, tetapi nilai hanya boleh dibaca
            // dari penilaian yang sudah dipublikasikan.
            $latestEmployeeAssessment = KpiAssessment::query()
                ->with('period:id,period_name')
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            // KPI terakhir yang sudah dipublikasikan.
            $latestKpi = KpiAssessment::query()
                ->with([
                    'period:id,period_name',
                    'publisher:id,name',
                ])
                ->where('user_id', $user->id)
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->first();

            $publishedKpiCount = KpiAssessment::query()
                ->where('user_id', $user->id)
                ->where('status', 'published')
                ->count();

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
            'publishedKpiCount'
        ));
    }
}
