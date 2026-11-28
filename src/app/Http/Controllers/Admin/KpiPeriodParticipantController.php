<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiPeriod;
use App\Models\KpiPeriodParticipant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KpiPeriodParticipantController extends Controller
{
    /**
     * Menampilkan peserta dan karyawan yang tersedia.
     */
    public function index(Request $request, int $periodId)
    {
        $period = KpiPeriod::findOrFail($periodId);

        $search = $request->input('search');
        $department = $request->input('department');

        $participants = User::query()
            ->where('role', 'employee')
            ->whereHas('kpiPeriodParticipants', function ($query) use ($period) {
                $query->where('kpi_period_id', $period->id);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->when($department, function ($query, $department) {
                $query->where('department', $department);
            })
            ->orderBy('department')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $availableEmployees = User::query()
            ->where('role', 'employee')
            ->where('employment_status', 'active')
            ->whereDoesntHave('kpiPeriodParticipants', function ($query) use ($period) {
                $query->where('kpi_period_id', $period->id);
            })
            ->when($department, function ($query, $department) {
                $query->where('department', $department);
            })
            ->orderBy('department')
            ->orderBy('name')
            ->get(['id', 'nik', 'name', 'department', 'position']);

        $statistics = [
            'total' => $period->participants()->count(),
            'kendali' => $period->participants()
                ->whereHas('employee', function ($query) {
                    $query->where('department', 'Kendali & Pengukuran');
                })->count(),
            'maintenance' => $period->participants()
                ->whereHas('employee', function ($query) {
                    $query->where('department', 'Maintenance Listrik');
                })->count(),
            'available' => User::query()
                ->where('role', 'employee')
                ->where('employment_status', 'active')
                ->whereDoesntHave('kpiPeriodParticipants', function ($query) use ($period) {
                    $query->where('kpi_period_id', $period->id);
                })
                ->count(),
        ];

        return view('admin.kpi-periods.participants', compact(
            'period',
            'participants',
            'availableEmployees',
            'statistics',
            'search',
            'department'
        ));
    }

    /**
     * Menambahkan satu atau beberapa peserta.
     */
    public function store(Request $request, int $periodId)
    {
        $period = KpiPeriod::findOrFail($periodId);

        if ($period->status !== 'draft') {
            return back()->with('error', 'Peserta hanya dapat diubah saat periode berstatus Draft.');
        }

        $validated = $request->validate([
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);

        $employees = User::query()
            ->whereIn('id', $validated['employee_ids'])
            ->where('role', 'employee')
            ->where('employment_status', 'active')
            ->pluck('id');

        if ($employees->count() !== count($validated['employee_ids'])) {
            return back()->with('error', 'Beberapa karyawan tidak valid atau sudah tidak aktif.');
        }

        $added = 0;

        DB::transaction(function () use ($period, $employees, &$added) {
            foreach ($employees as $employeeId) {
                $participant = KpiPeriodParticipant::firstOrCreate(
                    [
                        'kpi_period_id' => $period->id,
                        'user_id' => $employeeId,
                    ],
                    [
                        'added_by' => auth()->id(),
                    ]
                );

                if ($participant->wasRecentlyCreated) {
                    $added++;
                }
            }
        });

        return back()->with(
            'success',
            "{$added} karyawan berhasil ditambahkan sebagai peserta KPI."
        );
    }

    /**
     * Menghapus peserta dari periode.
     */
    public function destroy(int $periodId, int $participantId)
    {
        $period = KpiPeriod::findOrFail($periodId);

        if ($period->status !== 'draft') {
            return back()->with('error', 'Peserta hanya dapat diubah saat periode berstatus Draft.');
        }

        $participant = KpiPeriodParticipant::query()
            ->where('kpi_period_id', $period->id)
            ->findOrFail($participantId);

        $hasAssessment = $period->assessments()
            ->where('user_id', $participant->user_id)
            ->exists();

        if ($hasAssessment) {
            return back()->with(
                'error',
                'Peserta tidak dapat dihapus karena sudah memiliki data penilaian.'
            );
        }

        $participant->delete();

        return back()->with('success', 'Peserta berhasil dihapus dari periode KPI.');
    }
}
