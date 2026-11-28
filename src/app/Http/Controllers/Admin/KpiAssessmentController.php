<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiAssessment;
use App\Models\KpiAssessmentReview;
use App\Models\KpiPeriod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KpiAssessmentController extends Controller
{
    private const DEPARTMENT = 'Kendali & Pengukuran';

    private const STATUSES = [
        'draft',
        'verified',
        'revision',
        'published',
    ];

    /**
     * Memastikan pengguna memiliki akses ke modul KPI.
     */
    private function authorizeViewer(): User
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && (
                $user->isAdmin()
                || $user->isKpiSectionHead()
                || $user->isKpiDeputyApprover()
            ),
            403,
            'Anda tidak memiliki akses ke halaman penilaian KPI.'
        );

        return $user;
    }

    /**
     * Query penilaian berdasarkan kewenangan pengguna.
     *
     * Admin:
     * Melihat seluruh assessment.
     *
     * Section Head:
     * Hanya melihat assessment dengan assessor_id miliknya.
     *
     * Deputy:
     * Melihat seluruh assessment departemen.
     */
    private function accessibleAssessments(User $user)
    {
        $query = KpiAssessment::query();

        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isKpiSectionHead()) {
            return $query->where('assessor_id', $user->id);
        }

        if ($user->isKpiDeputyApprover()) {
            return $query->whereHas(
                'employee',
                function ($employeeQuery) {
                    $employeeQuery->where(
                        'department',
                        self::DEPARTMENT
                    );
                }
            );
        }

        abort(
            403,
            'Anda tidak memiliki akses ke penilaian ini.'
        );
    }

    /**
     * Mengambil assessment sesuai cakupan akses pengguna.
     */
    private function findAccessibleAssessment(
        User $user,
        int $id,
        bool $lock = false
    ): KpiAssessment {
        $query = $this->accessibleAssessments($user)
            ->whereKey($id);

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->firstOrFail();
    }

    /**
     * Query karyawan aktif yang dapat dipilih Section Head.
     */
    private function eligibleEmployees(User $user)
    {
        return User::query()
            ->where('role', 'employee')
            ->where('department', self::DEPARTMENT)
            ->where('employment_status', 'active')
            ->where('id', '!=', $user->id)
            ->orderBy('name');
    }

    /**
     * Menampilkan halaman pemilihan karyawan.
     */
    public function create()
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && $user->isKpiSectionHead(),
            403,
            'Hanya Section Head yang dapat membuat penilaian KPI.'
        );

        $periods = KpiPeriod::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $employees = $this->eligibleEmployees($user)
            ->get();

        return view(
            'admin.kpi-assessments.create',
            compact('periods', 'employees')
        );
    }

    /**
     * Membuat assessment untuk beberapa karyawan sekaligus.
     *
     * Setiap karyawan hanya boleh memiliki satu assessment
     * dalam satu periode.
     *
     * Section Head yang pertama membuat assessment
     * menjadi assessor/penanggung jawabnya.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && $user->isKpiSectionHead(),
            403,
            'Hanya Section Head yang dapat membuat penilaian KPI.'
        );

        $validated = $request->validate([
            'period_id' => [
                'required',
                'integer',
                'exists:kpi_periods,id',
            ],

            'employee_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'employee_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ], [
            'period_id.required' => 'Periode KPI wajib dipilih.',
            'period_id.exists' => 'Periode KPI tidak ditemukan.',

            'employee_ids.required' => 'Pilih minimal satu karyawan.',
            'employee_ids.min' => 'Pilih minimal satu karyawan.',

            'employee_ids.*.distinct' =>
                'Terdapat karyawan yang dipilih lebih dari sekali.',

            'employee_ids.*.exists' =>
                'Data karyawan tidak ditemukan.',
        ]);

        $employeeIds = array_map(
            'intval',
            $validated['employee_ids']
        );

        /*
         * Validasi ulang di server.
         * Tidak cukup hanya mengandalkan checkbox pada halaman.
         */
        $eligibleIds = $this->eligibleEmployees($user)
            ->whereIn('id', $employeeIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        abort_unless(
            count($eligibleIds) === count($employeeIds),
            422,
            'Terdapat karyawan yang tidak aktif atau bukan anggota departemen Kendali & Pengukuran.'
        );

        $createdCount = 0;
        $existingCount = 0;

        DB::transaction(function () use (
            $validated,
            $eligibleIds,
            $user,
            &$createdCount,
            &$existingCount
        ) {
            foreach ($eligibleIds as $employeeId) {
                /*
                 * firstOrCreate tidak mengubah assessment
                 * yang sudah ada.
                 *
                 * assessor_id hanya diisi saat assessment
                 * benar-benar baru dibuat.
                 */
                $assessment = KpiAssessment::firstOrCreate(
                    [
                        'kpi_period_id' => $validated['period_id'],
                        'user_id' => $employeeId,
                    ],
                    [
                        'assessor_id' => $user->id,
                        'base_score' => 100,
                        'total_score' => 100,
                        'status' => 'draft',
                        'created_by' => $user->id,
                    ]
                );

                if ($assessment->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $existingCount++;
                }
            }
        }, 3);

        $message = "{$createdCount} assessment berhasil dibuat.";

        if ($existingCount > 0) {
            $message .= " {$existingCount} assessment dilewati karena sudah tersedia pada periode tersebut.";
        }

        return redirect()
            ->route('kpi-assessments.index')
            ->with('success', $message);
    }

    /**
     * Menampilkan daftar penilaian KPI.
     */
    public function index(Request $request)
    {
        $user = $this->authorizeViewer();

        $validated = $request->validate([
            'period_id' => [
                'nullable',
                'integer',
                'exists:kpi_periods,id',
            ],

            'status' => [
                'nullable',
                'string',
                Rule::in(self::STATUSES),
            ],

            'grade' => [
                'nullable',
                'string',
                'max:50',
            ],

            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $query = $this->accessibleAssessments($user)
            ->with([
                'period',
                'employee',
                'assessor',
            ]);

        if (!empty($validated['period_id'])) {
            $query->where(
                'kpi_period_id',
                $validated['period_id']
            );
        }

        if (!empty($validated['status'])) {
            $query->where(
                'status',
                $validated['status']
            );
        }

        if (!empty($validated['grade'])) {
            $query->where(
                'grade',
                $validated['grade']
            );
        }

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->whereHas(
                'employee',
                function ($employeeQuery) use ($search) {
                    $employeeQuery->where(
                        function ($q) use ($search) {
                            $q->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )->orWhere(
                                'nik',
                                'like',
                                "%{$search}%"
                            );
                        }
                    );
                }
            );
        }

        /*
         * Statistik mengikuti filter dan cakupan akses pengguna.
         */
        $statistics = [
            'total' => (clone $query)->count(),

            'draft' => (clone $query)
                ->where('status', 'draft')
                ->count(),

            'verified' => (clone $query)
                ->where('status', 'verified')
                ->count(),

            'revision' => (clone $query)
                ->where('status', 'revision')
                ->count(),

            'published' => (clone $query)
                ->where('status', 'published')
                ->count(),
        ];

        $assessments = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $periods = KpiPeriod::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view(
            'admin.kpi-assessments.index',
            compact(
                'assessments',
                'periods',
                'statistics'
            )
        );
    }

    /**
     * Menampilkan detail penilaian KPI.
     */
    public function show(int $id)
    {
        $user = $this->authorizeViewer();

        $assessment = $this->findAccessibleAssessment(
            $user,
            $id
        );

        $assessment->load([
            'period',
            'employee',
            'assessor',

            'details' => function ($query) {
                $query->orderBy('sort_order')
                    ->orderBy('id');
            },

            'details.indicator',
            'details.changes.actor',

            'verifier',
            'publisher',
            'returnedBy',

            'reviews.actor',
        ]);

        return view(
            'admin.kpi-assessments.show',
            compact('assessment')
        );
    }

    /**
     * Section Head mengajukan penilaian kepada Deputy.
     *
     * Draft -> Verified
     * Revision -> Verified
     */
    public function verify(int $id)
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && $user->isKpiSectionHead(),
            403,
            'Hanya Section Head yang dapat mengajukan penilaian KPI.'
        );

        DB::transaction(function () use ($id, $user) {
            $assessment = $this->findAccessibleAssessment(
                $user,
                $id,
                true
            );

            abort_unless(
                in_array(
                    $assessment->status,
                    ['draft', 'revision'],
                    true
                ),
                422,
                'Penilaian hanya dapat diajukan jika berstatus Draft atau Revision.'
            );

            $isResubmission = $assessment->status === 'revision';

            $assessment->update([
                'status' => 'verified',

                'verified_by' => $user->id,
                'verified_at' => now(),

                'revision_reason' => null,
                'returned_by' => null,
                'returned_at' => null,
            ]);

            KpiAssessmentReview::create([
                'kpi_assessment_id' => $assessment->id,
                'actor_id' => $user->id,

                'action' => $isResubmission
                    ? 'resubmitted'
                    : 'submitted',

                'notes' => $isResubmission
                    ? 'Penilaian diajukan ulang setelah revisi.'
                    : 'Penilaian diajukan kepada Deputy Department Head.',
            ]);
        }, 3);

        return redirect()
            ->back()
            ->with(
                'success',
                'Penilaian KPI berhasil diajukan kepada Deputy Department Head.'
            );
    }

    /**
     * Deputy mengembalikan penilaian untuk revisi.
     *
     * Verified -> Revision
     */
    public function returnForRevision(
        Request $request,
        int $id
    ) {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && $user->isKpiDeputyApprover(),
            403,
            'Hanya Deputy Department Head yang dapat mengembalikan penilaian.'
        );

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
        ], [
            'reason.required' => 'Alasan revisi wajib diisi.',
            'reason.min' => 'Alasan revisi minimal 5 karakter.',
            'reason.max' => 'Alasan revisi maksimal 5000 karakter.',
        ]);

        DB::transaction(function () use (
            $id,
            $user,
            $validated
        ) {
            $assessment = $this->findAccessibleAssessment(
                $user,
                $id,
                true
            );

            abort_unless(
                $assessment->status === 'verified',
                422,
                'Hanya penilaian berstatus Verified yang dapat dikembalikan.'
            );

            $assessment->update([
                'status' => 'revision',

                'revision_reason' => $validated['reason'],
                'returned_by' => $user->id,
                'returned_at' => now(),
            ]);

            KpiAssessmentReview::create([
                'kpi_assessment_id' => $assessment->id,
                'actor_id' => $user->id,
                'action' => 'returned',
                'notes' => $validated['reason'],
            ]);
        }, 3);

        return redirect()
            ->back()
            ->with(
                'success',
                'Penilaian KPI berhasil dikembalikan kepada Section Head untuk revisi.'
            );
    }

    /**
     * Deputy Department Head memublikasikan hasil KPI.
     *
     * Verified -> Published
     */
    public function publish(int $id)
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && $user->isKpiDeputyApprover(),
            403,
            'Hanya Deputy Department Head yang dapat memublikasikan KPI.'
        );

        DB::transaction(function () use ($id, $user) {
            $assessment = $this->findAccessibleAssessment(
                $user,
                $id,
                true
            );

            abort_unless(
                $assessment->status === 'verified',
                422,
                'Hanya penilaian berstatus Verified yang dapat dipublikasikan.'
            );

            $assessment->update([
                'status' => 'published',
                'published_by' => $user->id,
                'published_at' => now(),
            ]);

            KpiAssessmentReview::create([
                'kpi_assessment_id' => $assessment->id,
                'actor_id' => $user->id,
                'action' => 'approved',
                'notes' => 'Penilaian KPI disetujui dan dipublikasikan.',
            ]);
        }, 3);

        return redirect()
            ->back()
            ->with(
                'success',
                'Penilaian KPI berhasil dipublikasikan kepada karyawan.'
            );
    }
}
