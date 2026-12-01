<?php

namespace App\Http\Controllers;

use App\Exports\Support\KpiAssessorMap;
use App\Models\KpiPointRequest;
use App\Models\KpiPointRule;
use App\Models\KpiPeriod;
use App\Models\KpiPointEvidence;
use App\Models\KpiPointRequestLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class KpiPointRequestController extends Controller
{
    /**
     * Memeriksa apakah pengguna adalah Section Head
     * yang aktif dan memiliki kewenangan KPI.
     */
    private function isSectionHead(User $user): bool
    {
        return $user->isKpiSectionHead();
    }

    /**
     * Memeriksa apakah pengguna adalah Deputy yang berwenang.
     */
    private function isDeputyApprover(User $user): bool
    {
        return $user->isKpiDeputyApprover()
            && $user->nik === '28B09140472';
    }

    /**
     * Memeriksa apakah pengguna adalah administrator.
     */
    private function isAdmin(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Query karyawan penerima point KPI.
     */
    private function eligibleEmployees()
    {
        return User::query()
            ->where('department', 'Kendali & Pengukuran')
            ->where('division', 'Power Station')
            ->where('employment_status', 'active')
            ->whereNotIn('position', [
                'Section Head',
                'Deputy Department Head',
            ]);
    }

    /**
     * Memeriksa tanggung jawab Section Head terhadap karyawan
     * berdasarkan periode KPI.
     *
     * Siklus historis Desember 2025 - November 2026:
     * menggunakan KpiAssessorMap.
     *
     * Periode di luar siklus historis:
     * menggunakan kpi_supervisor_id.
     */
    private function isResponsibleForEmployee(
        User $sectionHead,
        User $employee,
        KpiPeriod $period
    ): bool {
        if (!$this->isSectionHead($sectionHead)) {
            return false;
        }

        $mappedAssessor = KpiAssessorMap::resolveForPeriod(
            $employee->nik,
            (int) $period->year,
            (int) $period->month
        );

        // Periode historis menggunakan mapping tetap.
        if ($mappedAssessor !== null) {
            return Str::lower(trim($mappedAssessor))
                === Str::lower(trim($sectionHead->name));
        }

        // Periode baru menggunakan supervisor pada master karyawan.
        return (int) $employee->kpi_supervisor_id
            === (int) $sectionHead->id;
    }

    /**
     * Menampilkan daftar pengajuan.
     */
    public function index()
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $query = KpiPointRequest::with([
            'period',
            'rule',
            'employee',
            'submitter',
            'reviewer',
        ])->latest();

        if ($this->isSectionHead($user)) {
            // Section Head hanya melihat pengajuan miliknya.
            $query->where('submitted_by', $user->id);

        } elseif ($this->isDeputyApprover($user)) {
            // Deputy dapat melihat seluruh pengajuan.

        } elseif ($this->isAdmin($user)) {
            // Admin dapat memantau seluruh pengajuan.

        } else {
            // Karyawan hanya melihat pengajuan miliknya
            // yang sudah disetujui.
            $query->where('employee_id', $user->id)
                ->where('status', 'approved');
        }

        $requests = $query
            ->paginate(15)
            ->withQueryString();

        $isSectionHead = $this->isSectionHead($user);
        $isDeputy = $this->isDeputyApprover($user);
        $isAdmin = $this->isAdmin($user);

        return view('kpi-point-requests.index', compact(
            'requests',
            'isSectionHead',
            'isDeputy',
            'isAdmin'
        ));
    }

    /**
     * Form pembuatan pengajuan point.
     */
    public function create()
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $this->isSectionHead($user),
            403,
            'Hanya Section Head yang dapat membuat pengajuan.'
        );

        $rules = KpiPointRule::query()
            ->active()
            ->orderBy('sort_order')
            ->get();

        $periods = KpiPeriod::query()
            ->whereIn('status', ['draft', 'open'])
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        /*
         * Ambil seluruh karyawan yang memenuhi kriteria penerima.
         */
        $employeePool = $this->eligibleEmployees()
            ->get([
                'id',
                'nik',
                'name',
                'position',
                'kpi_supervisor_id',
            ]);

        /*
         * Tampilkan hanya karyawan yang menjadi tanggung jawab
         * Section Head pada minimal satu periode yang tersedia.
         */
        $eligibleEmployeeIds = $employeePool
            ->filter(function (User $employee) use ($user, $periods) {
                return $periods->contains(
                    function (KpiPeriod $period) use ($user, $employee) {
                        return $this->isResponsibleForEmployee(
                            $user,
                            $employee,
                            $period
                        );
                    }
                );
            })
            ->pluck('id');

        /*
         * Ambil data karyawan untuk dropdown form.
         */
        $employees = $this->eligibleEmployees()
            ->whereIn('id', $eligibleEmployeeIds)
            ->orderBy('name')
            ->get([
                'id',
                'nik',
                'name',
                'position',
            ]);

        return view('kpi-point-requests.create', compact(
            'rules',
            'periods',
            'employees'
        ));
    }

    /**
     * Menyimpan pengajuan sebagai Draft.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $this->isSectionHead($user),
            403,
            'Hanya Section Head yang dapat membuat pengajuan.'
        );

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'kpi_period_id' => [
                'required',
                'integer',
                'exists:kpi_periods,id',
            ],

            'kpi_point_rule_id' => [
                'required',
                'integer',
                'exists:kpi_point_rules,id',
            ],

            'event_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'proposed_points' => [
                'required',
                'numeric',
                'min:0.01',
                'max:100',
            ],

            'evidences' => [
                'nullable',
                'array',
                'max:10',
            ],

            'evidences.*' => [
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx,xlsx',
                'max:5120',
            ],
        ]);

        /*
         * Validasi ulang karyawan penerima.
         * Tidak hanya mengandalkan employee_id dari form.
         */
        $employee = $this->eligibleEmployees()
            ->whereKey($validated['employee_id'])
            ->first();

        if (!$employee) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Karyawan penerima tidak valid atau tidak aktif.'
                );
        }

        /*
         * Pastikan periode masih menerima pengajuan.
         */
        $period = KpiPeriod::findOrFail(
            $validated['kpi_period_id']
        );

        if (!in_array($period->status, ['draft', 'open'], true)) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Periode KPI tidak menerima pengajuan.'
                );
        }

        /*
         * Pastikan karyawan merupakan tanggung jawab
         * Section Head untuk periode yang dipilih.
         */
        if (!$this->isResponsibleForEmployee(
            $user,
            $employee,
            $period
        )) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Anda tidak memiliki kewenangan mengajukan point KPI untuk karyawan ini pada periode tersebut.'
                );
        }

        /*
         * Pastikan aturan point masih aktif.
         */
        $rule = KpiPointRule::query()
            ->active()
            ->find($validated['kpi_point_rule_id']);

        if (!$rule) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Aturan point KPI tidak ditemukan atau sudah tidak aktif.'
                );
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $user,
                $employee,
                $period,
                $rule,
                $validated,
                &$uploadedFiles
            ) {
                $pointRequest = KpiPointRequest::create([
                    'request_number' => 'PPK-'
                        . now()->format('Ymd')
                        . '-'
                        . strtoupper(Str::random(6)),

                    'kpi_period_id' => $period->id,
                    'kpi_point_rule_id' => $rule->id,

                    // Karyawan penerima point.
                    'employee_id' => $employee->id,

                    // Section Head pengaju.
                    'submitted_by' => $user->id,

                    'event_date' => $validated['event_date'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'proposed_points' => $validated['proposed_points'],

                    'approved_points' => null,
                    'status' => 'draft',
                    'submitted_at' => null,
                ]);

                /*
                 * Simpan bukti pendukung.
                 */
                foreach ($request->file('evidences', []) as $file) {
                    $path = $file->store(
                        'kpi-point-evidences/' . $pointRequest->id,
                        'local'
                    );

                    $uploadedFiles[] = $path;

                    KpiPointEvidence::create([
                        'kpi_point_request_id' => $pointRequest->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by' => $user->id,
                    ]);
                }

                /*
                 * Catat aktivitas pembuatan pengajuan.
                 */
                KpiPointRequestLog::create([
                    'kpi_point_request_id' => $pointRequest->id,
                    'old_status' => null,
                    'new_status' => 'draft',
                    'action_by' => $user->id,
                    'notes' => 'Pengajuan dibuat oleh Section Head untuk karyawan: '
                        . $employee->name,
                ]);
            });

            return redirect()
                ->route('kpi-point-requests.index')
                ->with(
                    'success',
                    'Pengajuan penambahan point berhasil disimpan sebagai Draft.'
                );

        } catch (\Throwable $e) {
            /*
             * Hapus file jika transaksi gagal.
             */
            foreach ($uploadedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan pengajuan. Silakan periksa kembali data Anda.'
                );
        }
    }

    /**
     * Detail pengajuan.
     */
    public function show($id)
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $pointRequest = KpiPointRequest::with([
            'period',
            'rule',
            'employee',
            'submitter',
            'reviewer',
            'evidences.uploader',
            'logs.actor',
        ])->findOrFail($id);

        $isSectionHead = $this->isSectionHead($user);
        $isDeputy = $this->isDeputyApprover($user);
        $isAdmin = $this->isAdmin($user);

        /*
         * Section Head hanya dapat melihat pengajuan sendiri.
         */
        if (
            $isSectionHead &&
            (int) $pointRequest->submitted_by !== (int) $user->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        /*
         * Karyawan hanya dapat melihat point miliknya
         * yang sudah disetujui.
         */
        if (
            !$isSectionHead &&
            !$isDeputy &&
            !$isAdmin &&
            (
                (int) $pointRequest->employee_id !== (int) $user->id ||
                $pointRequest->status !== 'approved'
            )
        ) {
            abort(403, 'Anda tidak memiliki akses ke riwayat point ini.');
        }

        $canReview = $isDeputy
            && $pointRequest->status === 'submitted';

        $canSubmit = $isSectionHead
            && (int) $pointRequest->submitted_by === (int) $user->id
            && $pointRequest->status === 'draft';

        return view('kpi-point-requests.show', compact(
            'pointRequest',
            'canReview',
            'canSubmit'
        ));
    }

    /**
     * Mengirim pengajuan kepada Deputy Department Head.
     */
    public function submit($id)
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $pointRequest = KpiPointRequest::findOrFail($id);

        if (
            !$this->isSectionHead($user) ||
            (int) $pointRequest->submitted_by !== (int) $user->id
        ) {
            abort(
                403,
                'Anda tidak memiliki hak untuk mengirim pengajuan ini.'
            );
        }

        if ($pointRequest->status !== 'draft') {
            return back()->with(
                'error',
                'Hanya pengajuan dengan status Draft yang dapat dikirim.'
            );
        }

        DB::transaction(function () use ($pointRequest, $user) {
            $lockedRequest = KpiPointRequest::query()
                ->whereKey($pointRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'draft') {
                abort(422, 'Pengajuan sudah diproses.');
            }

            /*
             * Periksa kembali penanggung jawab sebelum pengajuan dikirim.
             */
            $employee = User::findOrFail(
                $lockedRequest->employee_id
            );

            $period = KpiPeriod::findOrFail(
                $lockedRequest->kpi_period_id
            );

            abort_unless(
                $this->isResponsibleForEmployee(
                    $user,
                    $employee,
                    $period
                ),
                403,
                'Anda tidak lagi memiliki kewenangan mengirim pengajuan untuk karyawan ini.'
            );

            $lockedRequest->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            KpiPointRequestLog::create([
                'kpi_point_request_id' => $lockedRequest->id,
                'old_status' => 'draft',
                'new_status' => 'submitted',
                'action_by' => $user->id,
                'notes' => 'Pengajuan dikirim oleh Section Head untuk proses persetujuan Deputy Department Head.',
            ]);
        });

        return redirect()
            ->route('kpi-point-requests.index')
            ->with(
                'success',
                'Pengajuan berhasil dikirim untuk ditinjau Deputy.'
            );
    }

    /**
     * Menyetujui pengajuan.
     */
    public function approve(Request $request, $id)
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $this->isDeputyApprover($user),
            403,
            'Anda tidak memiliki wewenang menyetujui pengajuan.'
        );

        $validated = $request->validate([
            'approved_points' => [
                'required',
                'numeric',
                'min:0.01',
                'max:100',
            ],

            'review_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $result = DB::transaction(function () use (
            $id,
            $user,
            $validated
        ) {
            $pointRequest = KpiPointRequest::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pointRequest->status !== 'submitted') {
                return 'invalid_status';
            }

            /*
             * Pengaju tidak boleh menyetujui pengajuannya sendiri.
             */
            if (
                (int) $pointRequest->submitted_by === (int) $user->id
            ) {
                return 'self_approval';
            }

            $pointRequest->update([
                'status' => 'approved',
                'approved_points' => $validated['approved_points'],
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'] ?? null,
            ]);

            KpiPointRequestLog::create([
                'kpi_point_request_id' => $pointRequest->id,
                'old_status' => 'submitted',
                'new_status' => 'approved',
                'action_by' => $user->id,
                'notes' => $validated['review_notes']
                    ?? 'Pengajuan disetujui oleh Deputy Department Head.',
            ]);

            return 'approved';
        });

        if ($result === 'invalid_status') {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses atau belum dikirim.'
            );
        }

        if ($result === 'self_approval') {
            return back()->with(
                'error',
                'Anda tidak dapat menyetujui pengajuan sendiri.'
            );
        }

        return redirect()
            ->route('kpi-point-requests.index')
            ->with(
                'success',
                'Pengajuan berhasil disetujui.'
            );
    }

    /**
     * Menolak pengajuan.
     */
    public function reject(Request $request, $id)
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $this->isDeputyApprover($user),
            403,
            'Anda tidak memiliki wewenang menolak pengajuan.'
        );

        $validated = $request->validate([
            'review_notes' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $result = DB::transaction(function () use (
            $id,
            $user,
            $validated
        ) {
            $pointRequest = KpiPointRequest::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pointRequest->status !== 'submitted') {
                return 'invalid_status';
            }

            /*
             * Pengaju tidak boleh menolak pengajuannya sendiri.
             */
            if (
                (int) $pointRequest->submitted_by === (int) $user->id
            ) {
                return 'self_rejection';
            }

            $pointRequest->update([
                'status' => 'rejected',
                'approved_points' => null,
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'],
            ]);

            KpiPointRequestLog::create([
                'kpi_point_request_id' => $pointRequest->id,
                'old_status' => 'submitted',
                'new_status' => 'rejected',
                'action_by' => $user->id,
                'notes' => $validated['review_notes'],
            ]);

            return 'rejected';
        });

        if ($result === 'invalid_status') {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses atau belum dikirim.'
            );
        }

        if ($result === 'self_rejection') {
            return back()->with(
                'error',
                'Anda tidak dapat menolak pengajuan sendiri.'
            );
        }

        return redirect()
            ->route('kpi-point-requests.index')
            ->with(
                'success',
                'Pengajuan berhasil ditolak.'
            );
    }

    /**
     * Download bukti pendukung.
     */
    public function downloadEvidence($id, $evidenceId)
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $pointRequest = KpiPointRequest::findOrFail($id);

        $isSectionHead = $this->isSectionHead($user);
        $isDeputy = $this->isDeputyApprover($user);
        $isAdmin = $this->isAdmin($user);

        /*
         * Section Head hanya dapat mengakses bukti
         * dari pengajuan yang dibuatnya sendiri.
         */
        if (
            $isSectionHead &&
            (int) $pointRequest->submitted_by !== (int) $user->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke bukti ini.');
        }

        /*
         * Karyawan hanya dapat mengakses bukti
         * dari pengajuan miliknya yang telah disetujui.
         */
        if (
            !$isSectionHead &&
            !$isDeputy &&
            !$isAdmin &&
            (
                (int) $pointRequest->employee_id !== (int) $user->id ||
                $pointRequest->status !== 'approved'
            )
        ) {
            abort(403, 'Anda tidak memiliki akses ke bukti ini.');
        }

        $evidence = KpiPointEvidence::query()
            ->where('kpi_point_request_id', $pointRequest->id)
            ->findOrFail($evidenceId);

        if (
            !Storage::disk('local')->exists($evidence->file_path)
        ) {
            abort(404, 'File bukti tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $evidence->file_path,
            $evidence->file_name
        );
    }

public function test_section_head_can_upload_multiple_valid_evidence_files(): void
{
    $files = [
        UploadedFile::fake()->image('evidence.jpg'),
        UploadedFile::fake()->image('evidence.png'),
        UploadedFile::fake()->create(
            'evidence.pdf',
            100,
            'application/pdf'
        ),
    ];

    $payload = array_merge(
        $this->requestPayload($this->employee),
        ['evidences' => $files]
    );

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertRedirect('/kpi-point-requests')
        ->assertSessionHasNoErrors();

    $request = KpiPointRequest::where(
        'submitted_by',
        $this->dede->id
    )->latest('id')->firstOrFail();

    $evidences = KpiPointEvidence::where(
        'kpi_point_request_id',
        $request->id
    )->get();

    $this->assertCount(3, $evidences);

    foreach ($evidences as $evidence) {
        Storage::disk('local')->assertExists($evidence->file_path);

        $this->assertEquals($this->dede->id, $evidence->uploaded_by);
    }
}

public function test_upload_rejects_disallowed_file_format(): void
{
    $payload = array_merge(
        $this->requestPayload($this->employee),
        [
            'evidences' => [
                UploadedFile::fake()->create(
                    'malicious.txt',
                    100,
                    'text/plain'
                ),
            ],
        ]
    );

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasErrors('evidences.0');

    $this->assertDatabaseMissing('kpi_point_requests', [
        'submitted_by' => $this->dede->id,
    ]);
}

public function test_upload_rejects_more_than_ten_files(): void
{
    $files = [];

    for ($i = 1; $i <= 11; $i++) {
        $files[] = UploadedFile::fake()->image(
            "evidence-{$i}.jpg"
        );
    }

    $payload = array_merge(
        $this->requestPayload($this->employee),
        ['evidences' => $files]
    );

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasErrors('evidences');

    $this->assertDatabaseMissing('kpi_point_requests', [
        'submitted_by' => $this->dede->id,
    ]);
}

public function test_upload_rejects_file_larger_than_five_mb(): void
{
    $payload = array_merge(
        $this->requestPayload($this->employee),
        [
            'evidences' => [
                UploadedFile::fake()->create(
                    'large-evidence.pdf',
                    5121,
                    'application/pdf'
                ),
            ],
        ]
    );

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasErrors('evidences.0');

    $this->assertDatabaseMissing('kpi_point_requests', [
        'submitted_by' => $this->dede->id,
    ]);
}

}
