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

        $periods = KpiPeriod::query()
            ->whereHas('assessments', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->published();
            })
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $assessmentQuery = $this->publishedAssessments()
            ->with(['period', 'employee']);

        if (!empty($validated['period_id'])) {
            $assessmentQuery->where(
                'kpi_period_id',
                $validated['period_id']
            );
        }

        $assessments = (clone $assessmentQuery)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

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

        $latestAssessment = $latestQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        return view('employee.kpi.index', compact(
            'periods',
            'assessments',
            'latestAssessment'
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

        $query = $this->publishedAssessments()
            ->with(['period', 'employee']);

        if (!empty($validated['year'])) {
            $query->whereHas('period', function ($periodQuery) use ($validated) {
                $periodQuery->where('year', $validated['year']);
            });
        }

        $assessments = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $years = KpiPeriod::query()
            ->whereHas('assessments', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->published();
            })
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('employee.kpi.history', compact(
            'assessments',
            'years'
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
