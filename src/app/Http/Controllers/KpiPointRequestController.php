<?php

namespace App\Http\Controllers;

use App\Models\KpiPointRequest;
use App\Models\KpiPointRule;
use Illuminate\Http\Request;
use App\Models\KpiPeriod;
use App\Models\KpiPointEvidence;
use App\Models\KpiPointRequestLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KpiPointRequestController extends Controller
{
    /**
     * Menampilkan daftar pengajuan point.
     */
    
        public function index()
        {
            $user = auth()->user();

            $query = KpiPointRequest::with([
                'period',
                'rule',
                'employee',
                'submitter',
                'reviewer',
            ])->latest();

            if ($user->position === 'Section Head') {

                // Section Head hanya melihat pengajuan yang dibuatnya.
                $query->where('submitted_by', $user->id);

            } elseif ($user->position === 'Deputy Department Head') {

                // Deputy dapat melihat seluruh pengajuan.
                // Tidak perlu filter tambahan.

            } elseif ($user->role === 'admin') {

                // Administrator dapat melihat seluruh data,
                // tetapi tidak otomatis memiliki hak persetujuan.

            } else {

                // Karyawan hanya melihat point KPI miliknya
                // yang sudah disetujui.
                $query->where('employee_id', $user->id)
                    ->where('status', 'approved');
            }

            $requests = $query->paginate(15);

            return view('kpi-point-requests.index', compact('requests'));
        }


        
        public function create()
        {
            $user = auth()->user();

            // Hanya Section Head yang dapat membuat pengajuan.
            if ($user->position !== 'Section Head') {
                abort(403, 'Hanya Section Head yang dapat membuat pengajuan.');
            }

            $rules = KpiPointRule::active()
                ->orderBy('sort_order')
                ->get();

            $periods = KpiPeriod::query()
                ->whereIn('status', ['draft', 'open'])
                ->orderByDesc('year')
                ->orderByDesc('month')
                ->get();

            // Semua karyawan aktif dalam departemen Kendali & Pengukuran.
            $employees = \App\Models\User::query()
                ->where('department', 'Kendali & Pengukuran')
                ->where('division', 'Power Station')
                ->where('employment_status', 'active')
                ->whereNotIn('position', [
                    'Section Head',
                    'Deputy Department Head',
                ])
                ->orderBy('name')
                ->get(['id', 'nik', 'name', 'position']);

            return view('kpi-point-requests.create', compact(
                'rules',
                'periods',
                'employees'
            ));
        }


            /**
             * Menyimpan pengajuan point.
             */
            
public function store(Request $request)
{
    $user = auth()->user();

    // Hanya Section Head yang boleh mengajukan.
    if ($user->position !== 'Section Head') {
        abort(403, 'Hanya Section Head yang dapat membuat pengajuan.');
    }

    $validated = $request->validate([
        'employee_id' => [
            'required',
            'integer',
            'exists:users,id',
        ],
        'kpi_period_id' => [
            'required',
            'exists:kpi_periods,id',
        ],
        'kpi_point_rule_id' => [
            'required',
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

    // Pastikan penerima adalah karyawan aktif di departemen yang sama.
    $employee = \App\Models\User::query()
        ->where('id', $validated['employee_id'])
        ->where('department', 'Kendali & Pengukuran')
        ->where('division', 'Power Station')
        ->where('employment_status', 'active')
        ->whereNotIn('position', [
            'Section Head',
            'Deputy Department Head',
        ])
        ->first();

    if (!$employee) {
        return back()
            ->withInput()
            ->with('error', 'Karyawan penerima tidak valid atau tidak aktif.');
    }

    $period = KpiPeriod::findOrFail($validated['kpi_period_id']);

    if (!in_array($period->status, ['draft', 'open'])) {
        return back()
            ->withInput()
            ->with('error', 'Periode KPI tidak menerima pengajuan.');
    }

    $rule = KpiPointRule::active()
        ->findOrFail($validated['kpi_point_rule_id']);

    $uploadedFiles = [];

    DB::beginTransaction();

    try {
        $pointRequest = KpiPointRequest::create([
            'request_number' => 'PPK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'kpi_period_id' => $period->id,
            'kpi_point_rule_id' => $rule->id,

            // Karyawan yang menerima point.
            'employee_id' => $employee->id,

            // Section Head yang mengajukan.
            'submitted_by' => $user->id,

            'event_date' => $validated['event_date'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'proposed_points' => $validated['proposed_points'],
            'approved_points' => null,
            'status' => 'draft',
            'submitted_at' => null,
        ]);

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

        KpiPointRequestLog::create([
            'kpi_point_request_id' => $pointRequest->id,
            'old_status' => null,
            'new_status' => 'draft',
            'action_by' => $user->id,
            'notes' => 'Pengajuan dibuat oleh Section Head untuk karyawan: ' . $employee->name,
        ]);

        DB::commit();

        return redirect()
            ->route('kpi-point-requests.index')
            ->with('success', 'Pengajuan penambahan point berhasil disimpan sebagai draft.');

    } catch (\Throwable $e) {
        DB::rollBack();

        foreach ($uploadedFiles as $path) {
            Storage::disk('local')->delete($path);
        }

        report($e);

        return back()
            ->withInput()
            ->with('error', 'Gagal menyimpan pengajuan. Silakan periksa kembali data Anda.');
    }
}


    /**
     * Menampilkan detail pengajuan.
     */
    
public function show($id)
{
    $user = auth()->user();

    $pointRequest = KpiPointRequest::with([
        'period',
        'rule',
        'employee',
        'submitter',
        'reviewer',
        'evidences.uploader',
        'logs.actor',
    ])->findOrFail($id);

    $isSectionHead = $user->position === 'Section Head';
    $isDeputy = $user->position === 'Deputy Department Head';
    $isAdmin = $user->role === 'admin';

    // Section Head hanya melihat pengajuan yang dibuatnya.
    if (
        $isSectionHead &&
        (int) $pointRequest->submitted_by !== (int) $user->id
    ) {
        abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
    }

    // Deputy dan Administrator dapat melihat seluruh pengajuan.
    // Karyawan hanya dapat melihat point miliknya yang disetujui.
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

    // Hanya Deputy Department Head yang dapat melakukan review.
    $canReview = $isDeputy
        && $pointRequest->status === 'submitted';

    // Hanya Section Head pembuat pengajuan yang dapat mengirimnya.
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
     * Mengirim pengajuan untuk ditinjau.
     */
    
public function submit($id)
{
    $pointRequest = KpiPointRequest::findOrFail($id);
    $user = auth()->user();

    // Hanya Section Head yang membuat pengajuan dapat mengirimkannya.
    if (
        $user->position !== 'Section Head' ||
        (int) $pointRequest->submitted_by !== (int) $user->id
    ) {
        abort(403, 'Anda tidak memiliki hak untuk mengirim pengajuan ini.');
    }

    if ($pointRequest->status !== 'draft') {
        return back()->with(
            'error',
            'Hanya pengajuan dengan status Draft yang dapat dikirim.'
        );
    }

    DB::beginTransaction();

    try {
        $pointRequest->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        KpiPointRequestLog::create([
            'kpi_point_request_id' => $pointRequest->id,
            'old_status' => 'draft',
            'new_status' => 'submitted',
            'action_by' => $user->id,
            'notes' => 'Pengajuan dikirim oleh Section Head untuk proses persetujuan Deputy Department Head.',
        ]);

        DB::commit();

        return redirect()
            ->route('kpi-point-requests.index')
            ->with('success', 'Pengajuan berhasil dikirim untuk ditinjau.');

    } catch (\Throwable $e) {
        DB::rollBack();

        report($e);

        return back()->with(
            'error',
            'Gagal mengirim pengajuan. Silakan coba kembali.'
        );
    }
}


    /**
     * Menyetujui pengajuan.
     */
    

public function approve(Request $request, $id)
{
    $user = auth()->user();

    // Hanya Deputy Department Head yang berwenang.
    if (
        $user->position !== 'Deputy Department Head' ||
        $user->nik !== '28B09140472'
    ) {
        abort(403, 'Anda tidak memiliki wewenang menyetujui pengajuan.');
    }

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

    $result = DB::transaction(function () use ($id, $user, $validated) {

        $pointRequest = KpiPointRequest::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($pointRequest->status !== 'submitted') {
            return 'invalid_status';
        }

        if ((int) $pointRequest->submitted_by === (int) $user->id) {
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
        ->with('success', 'Pengajuan berhasil disetujui.');
}


    /**
     * Menolak pengajuan.
     */
    

public function reject(Request $request, $id)
{
    $user = auth()->user();

    // Hanya Deputy Department Head yang berwenang.
    if (
        $user->position !== 'Deputy Department Head' ||
        $user->nik !== '28B09140472'
    ) {
        abort(403, 'Anda tidak memiliki wewenang menolak pengajuan.');
    }

    $validated = $request->validate([
        'review_notes' => [
            'required',
            'string',
            'max:2000',
        ],
    ]);

    $result = DB::transaction(function () use ($id, $user, $validated) {

        $pointRequest = KpiPointRequest::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($pointRequest->status !== 'submitted') {
            return 'invalid_status';
        }

        if ((int) $pointRequest->submitted_by === (int) $user->id) {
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
        ->with('success', 'Pengajuan berhasil ditolak.');
}


    
    public function downloadEvidence($id, $evidenceId)
{
    $user = auth()->user();

    $pointRequest = KpiPointRequest::findOrFail($id);

    $isSectionHead = $user->position === 'Section Head';
    $isDeputy = $user->position === 'Deputy Department Head';
    $isAdmin = $user->role === 'admin';

    // Section Head hanya dapat mengakses bukti pengajuannya sendiri.
    if (
        $isSectionHead &&
        (int) $pointRequest->submitted_by !== (int) $user->id
    ) {
        abort(403, 'Anda tidak memiliki akses ke bukti ini.');
    }

    // Karyawan hanya dapat mengakses bukti miliknya
    // setelah pengajuan disetujui.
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

    $evidence = KpiPointEvidence::where(
        'kpi_point_request_id',
        $pointRequest->id
    )->findOrFail($evidenceId);

    if (!Storage::disk('local')->exists($evidence->file_path)) {
        abort(404, 'File bukti tidak ditemukan.');
    }

    return Storage::disk('local')->download(
        $evidence->file_path,
        $evidence->file_name
    );
}

}