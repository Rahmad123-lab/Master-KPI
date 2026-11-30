<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Support\KpiAssessorMap;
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
    private const DEPARTMENT = 'Kendali dan Pengukuran';

    private const STATUSES = [
        'draft',
        'verified',
        'revision',
        'published',
    ];

    /**
     * Memastikan pengguna memiliki akses ke modul KPI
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
     * Menentukan penanggung jawab KPI karyawan berdasarkan periode.
     *
     * Siklus historis:
     * Desember 2025 - November 2026 menggunakan pemetaan NIK.
     *
     * Periode selanjutnya:
     * Menggunakan kpi_supervisor_id.
     */
    private function resolveAssessor(
        User $employee,
        KpiPeriod $period
    ): ?User {
        $assessorName = KpiAssessorMap::resolveForPeriod(
            $employee->nik,
            (int) $period->year,
            (int) $period->month
        );

        /*
         * Periode historis berdasarkan NIK.
         */
        if ($assessorName !== null) {
            $query = User::query()
                ->where('name', $assessorName)
                ->where('role', 'employee')
                ->where('is_kpi_assessor', true)
                ->where('employment_status', 'active');

            if ($assessorName === 'Ellyas Muda Christian Siahaan') {
                $query->where('position', 'Deputy Department Head');
            } else {
                $query->where('position', 'Section Head');
            }

            return $query->first();
        }

        /*
         * Periode baru menggunakan supervisor karyawan.
         */
        if (!$employee->kpi_supervisor_id) {
            return null;
        }

        return User::query()
            ->whereKey($employee->kpi_supervisor_id)
            ->where('role', 'employee')
            ->where('is_kpi_assessor', true)
            ->where('position', 'Section Head')
            ->where('employment_status', 'active')
            ->first();
    }

    /**
     * Query karyawan aktif yang dapat menjadi objek penilaian.
     *
     * Section Head dan Deputy tidak dimasukkan dalam daftar ini.
     */
    private function eligibleEmployees(User $user)
    {
        return User::query()
            ->where('role', 'employee')
            ->whereIn('department', [
                self::DEPARTMENT,
                'Kendali & Pengukuran',
            ])
            ->where('employment_status', 'active')
            ->whereNotIn('position', [
                'Section Head',
                'Deputy Department Head',
            ])
            ->where('id', '!=', $user->id)
            ->orderBy('name');
    }

    /**
     * Query assessment berdasarkan kewenangan pengguna.
     *
     * Admin:
     * Monitoring seluruh assessment.
     *
     * Section Head:
     * Assessment karyawan sesuai penanggung jawab pada periode.
     *
     * Deputy:
     * Assessment sesuai cakupan visibleToDeputy().
     */
    private function accessibleAssessments(User $user)
    {
        $query = KpiAssessment::query();

        /*
         * Admin hanya dapat melihat.
         */
        if ($user->isAdmin()) {
            return $query;
        }

        /*
         * Deputy melihat cakupan assessment miliknya.
         */
        if ($user->isKpiDeputyApprover()) {
            return $query->visibleToDeputy();
        }

        /*
         * Section Head:
         * Jangan hanya mengandalkan assessor_id.
         * Data historis mungkin memiliki assessor_id NULL.
         */
        if ($user->isKpiSectionHead()) {
            $assessments = KpiAssessment::query()
                ->with([
                    'employee:id,nik,kpi_supervisor_id',
                    'period:id,year,month,period_name',
                ])
                ->get();

            $accessibleIds = $assessments
                ->filter(function (KpiAssessment $assessment) use ($user) {
                    if (
                        !$assessment->employee
                        || !$assessment->period
                    ) {
                        return false;
                    }

                    $assessor = $this->resolveAssessor(
                        $assessment->employee,
                        $assessment->period
                    );

                    return $assessor !== null
                        && (int) $assessor->id === (int) $user->id;
                })
                ->pluck('id')
                ->all();

            return $query->whereIn('id', $accessibleIds);
        }

        abort(
            403,
            'Anda tidak memiliki akses ke penilaian ini.'
        );
    }

    /**
     * Mengambil satu assessment sesuai cakupan akses pengguna.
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

        $candidates = $this->eligibleEmployees($user)->get();

        /*
         * Menyimpan daftar periode yang dapat diakses
         * oleh setiap karyawan.
         */
        $eligiblePeriodIds = [];
        $employees = collect();

        foreach ($candidates as $employee) {
            foreach ($periods as $period) {
                $assessor = $this->resolveAssessor(
                    $employee,
                    $period
                );

                if (
                    $assessor !== null
                    && (int) $assessor->id === (int) $user->id
                ) {
                    $eligiblePeriodIds[$employee->id][] = $period->id;
                }
            }

            if (!empty($eligiblePeriodIds[$employee->id])) {
                $employees->push($employee);
            }
        }

        return view(
            'admin.kpi-assessments.create',
            compact(
                'periods',
                'employees',
                'eligiblePeriodIds'
            )
        );
    }

    /**
     * Membuat assessment untuk beberapa karyawan sekaligus.
     *
     * Pemeriksaan tanggung jawab dilakukan kembali di server.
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

    $period = KpiPeriod::query()
        ->findOrFail($validated['period_id']);

    /*
     * Pembuatan assessment manual hanya berlaku
     * untuk siklus KPI Desember 2026 dan seterusnya.
     *
     * Data historis tetap melalui impor Excel.
     */
    $is2027Cycle = (
        (int) $period->year > 2026 ||
        (
            (int) $period->year === 2026
            && (int) $period->month >= 12
        )
    );

    if (!$is2027Cycle) {
        return back()->with(
            'error',
            'Pembuatan assessment manual hanya berlaku untuk siklus KPI Desember 2026 dan seterusnya. Data historis harus melalui impor Excel.'
        );
    }

    $employeeIds = array_map(
        'intval',
        $validated['employee_ids']
    );

    /*
     * Pastikan seluruh karyawan aktif dan berasal
     * dari departemen yang diperbolehkan.
     */
    $employees = $this->eligibleEmployees($user)
        ->whereIn('id', $employeeIds)
        ->get();

    abort_unless(
        $employees->count() === count($employeeIds),
        422,
        'Terdapat karyawan yang tidak aktif atau bukan anggota departemen Kendali dan Pengukuran.'
    );

    /*
     * Validasi tanggung jawab berdasarkan periode.
     */
    foreach ($employees as $employee) {
        $assessor = $this->resolveAssessor(
            $employee,
            $period
        );

        abort_unless(
            $assessor !== null
            && (int) $assessor->id === (int) $user->id,
            403,
            "Anda tidak memiliki kewenangan menilai {$employee->name} pada periode {$period->period_name}."
        );
    }

    $createdCount = 0;
    $existingCount = 0;

    DB::transaction(function () use (
        $period,
        $employees,
        $user,
        &$createdCount,
        &$existingCount
    ) {
        /*
         * Ambil pengaturan periode dan kunci selama transaksi.
         */
        $setting = $period->setting()
            ->lockForUpdate()
            ->first();

        if (!$setting) {
            throw new \RuntimeException(
                "Pengaturan KPI periode {$period->period_name} belum tersedia. Silakan atur pengaturan periode terlebih dahulu."
            );
        }

        /*
         * Ambil nilai dasar dari pengaturan periode.
         */
        $baseScore = $setting->base_score;

        /*
         * Snapshot menyimpan konfigurasi yang digunakan
         * ketika assessment dibuat.
         */
        $settingSnapshot = [
            'base_score' => $baseScore,
            'minimum_score' => $setting->minimum_score,
            'maximum_score' => $setting->maximum_score,
            'rounding_precision' => $setting->rounding_precision,
            'rounding_mode' => $setting->rounding_mode,
            'allow_score_above_base' => $setting->allow_score_above_base,
            'formula_version' => $setting->formula_version,
            'captured_at' => now()->toIso8601String(),
        ];

        foreach ($employees as $employee) {
            /*
             * Assessment lama tidak ditimpa.
             */
            $assessment = KpiAssessment::firstOrCreate(
                [
                    'kpi_period_id' => $period->id,
                    'user_id' => $employee->id,
                ],
                [
                    'assessor_id' => $user->id,
                    'base_score' => $baseScore,
                    'total_score' => $baseScore,
                    'setting_snapshot' => $settingSnapshot,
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
                    $employeeQuery->where(function ($q) use ($search) {
                        $q->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )->orWhere(
                            'nik',
                            'like',
                            "%{$search}%"
                        );
                    });
                }
            );
        }

        /*
         * Statistik mengikuti filter dan cakupan akses.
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