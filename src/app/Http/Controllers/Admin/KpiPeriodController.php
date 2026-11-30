<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiAssessment;
use App\Models\KpiPeriod;
use App\Models\KpiPeriodSetting;
use App\Models\KpiSettingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KpiPeriodController extends Controller
{
    /**
     * Menampilkan daftar periode KPI.
     */
    public function index()
    {
        $periods = KpiPeriod::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(12);

        $statistics = [
            'total' => KpiPeriod::count(),
            'draft' => KpiPeriod::where('status', 'draft')->count(),
            'open' => KpiPeriod::where('status', 'open')->count(),
            'published' => KpiPeriod::where('status', 'published')->count(),
            'closed' => KpiPeriod::where('status', 'closed')->count(),
        ];

        return view('admin.kpi-periods.index', compact(
            'periods',
            'statistics'
        ));
    }

    /**
     * Menampilkan detail periode KPI.
     */
    public function show(int $id)
    {
        $period = KpiPeriod::withCount([
            'participants',
            'assessments',
        ])->findOrFail($id);

        // Jumlah karyawan aktif yang terdaftar sebagai peserta.
        $totalEmployees = $period->participants()
            ->whereHas('employee', function ($query) {
                $query->where('role', 'employee')
                    ->where('employment_status', 'active');
            })
            ->count();

        // Ringkasan penilaian pada periode ini.
        $assessmentStatistics = [
            'total' => $period->assessments()->count(),

            'draft' => $period->assessments()
                ->where('status', 'draft')
                ->count(),

            'verified' => $period->assessments()
                ->where('status', 'verified')
                ->count(),

            'published' => $period->assessments()
                ->where('status', 'published')
                ->count(),
        ];

        // Pengaturan perhitungan periode.
        $setting = $period->setting;

        // Riwayat perubahan konfigurasi.
        $settingHistories = $period->settingHistories()
            ->with('actor')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.kpi-periods.show', compact(
            'period',
            'totalEmployees',
            'assessmentStatistics',
            'setting',
            'settingHistories'
        ));
    }

    /**
     * Membuat periode KPI baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => [
                'required',
                'integer',
                'between:1,12',
                Rule::unique('kpi_periods')
                    ->where('year', $request->year),
            ],

            'year' => [
                'required',
                'integer',
                'between:2020,2100',
            ],
        ], [
            'month.required' => 'Bulan wajib dipilih.',
            'month.between' => 'Bulan tidak valid.',
            'month.unique' => 'Periode bulan dan tahun tersebut sudah tersedia.',
            'year.required' => 'Tahun wajib diisi.',
            'year.between' => 'Tahun tidak valid.',
        ]);

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        KpiPeriod::create([
            'period_name' => $monthNames[$validated['month']]
                . ' ' . $validated['year'],
            'month' => $validated['month'],
            'year' => $validated['year'],
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.kpi-periods.index')
            ->with('success', 'Periode KPI berhasil dibuat.');
    }

    /**
     * Mengubah status periode KPI.
     */
    public function updateStatus(Request $request, int $id)
    {
        $period = KpiPeriod::findOrFail($id);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['draft', 'open', 'published', 'closed']),
            ],
        ], [
            'status.required' => 'Status periode wajib dipilih.',
            'status.in' => 'Status periode tidak valid.',
        ]);

        $newStatus = $validated['status'];
        $currentStatus = $period->status;

        // Periode yang sudah ditutup tidak dapat dibuka kembali.
        if ($currentStatus === 'closed') {
            return back()->with(
                'error',
                'Periode yang sudah ditutup tidak dapat diubah kembali.'
            );
        }

        // Periode hanya dapat dibuka dari status Draft.
        if ($newStatus === 'open' && $currentStatus !== 'draft') {
            return back()->with(
                'error',
                'Periode hanya dapat dibuka dari status Draft.'
            );
        }

        // Publikasi hanya dapat dilakukan dari status Open.
        if ($newStatus === 'published' && $currentStatus !== 'open') {
            return back()->with(
                'error',
                'Periode harus berstatus Dibuka sebelum dipublikasikan.'
            );
        }

        // Penutupan hanya dapat dilakukan setelah publikasi.
        if ($newStatus === 'closed' && $currentStatus !== 'published') {
            return back()->with(
                'error',
                'Periode harus dipublikasikan sebelum ditutup.'
            );
        }

        $period->update([
            'status' => $newStatus,
        ]);

        return redirect()
            ->route('admin.kpi-periods.show', $period->id)
            ->with('success', 'Status periode berhasil diperbarui.');
    }

    /**
     * Memperbarui pengaturan perhitungan KPI suatu periode.
     */
    public function updateSetting(Request $request, int $id)
{
    $period = KpiPeriod::findOrFail($id);

    // Siklus KPI 2027 dimulai dari Desember 2026.
    $is2027Cycle = (
        (int) $period->year > 2026 ||
        (
            (int) $period->year === 2026 &&
            (int) $period->month >= 12
        )
    );

    if (!$is2027Cycle) {
        return back()->with(
            'error',
            'Pengaturan perhitungan hanya berlaku untuk siklus KPI 2027 dan seterusnya.'
        );
    }

        // Lindungi penilaian yang sudah dibuat.
        // Pembatasan berlaku sampai snapshot konfigurasi diterapkan.
        if ($period->assessments()->exists()) {
            return back()->with(
                'error',
                'Pengaturan tidak dapat diubah karena periode sudah memiliki data penilaian. Fitur snapshot konfigurasi perlu diterapkan terlebih dahulu.'
            );
        }

        $validated = $request->validate([
            'base_score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'minimum_score' => [
                'nullable',
                'numeric',
                'min:0',
                'max:1000',
            ],

            'maximum_score' => [
                'nullable',
                'numeric',
                'min:0',
                'max:1000',
            ],

            'rounding_precision' => [
                'required',
                'integer',
                'between:0,4',
            ],

            'rounding_mode' => [
                'required',
                Rule::in([
                    'half_up',
                    'half_down',
                    'half_even',
                    'up',
                    'down',
                ]),
            ],

            'allow_score_above_base' => [
                'nullable',
                'boolean',
            ],

            'reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'base_score.required' => 'Nilai dasar wajib diisi.',
            'base_score.min' => 'Nilai dasar minimal 0.',
            'base_score.max' => 'Nilai dasar maksimal 100.',
            'rounding_precision.between' => 'Presisi pembulatan harus antara 0 sampai 4.',
            'reason.required' => 'Alasan perubahan konfigurasi wajib diisi.',
        ]);

        $minimumScore = $validated['minimum_score'] ?? null;
        $maximumScore = $validated['maximum_score'] ?? null;

        // Pastikan nilai minimum tidak melebihi maksimum.
        if (
            $minimumScore !== null &&
            $maximumScore !== null &&
            (float) $minimumScore > (float) $maximumScore
        ) {
            return back()
                ->withErrors([
                    'maximum_score' => 'Nilai maksimum tidak boleh lebih kecil dari nilai minimum.',
                ])
                ->withInput();
        }

        $allowAboveBase = $request->boolean('allow_score_above_base');

        // Jika nilai di atas nilai dasar tidak diizinkan,
        // maksimum tidak boleh melebihi nilai dasar.
        if (
            !$allowAboveBase &&
            $maximumScore !== null &&
            (float) $maximumScore > (float) $validated['base_score']
        ) {
            return back()
                ->withErrors([
                    'maximum_score' => 'Jika nilai di atas nilai dasar tidak diizinkan, nilai maksimum tidak boleh melebihi nilai dasar.',
                ])
                ->withInput();
        }

        DB::transaction(function () use (
            $period,
            $validated,
            $allowAboveBase
        ) {
            $setting = KpiPeriodSetting::where(
                'kpi_period_id',
                $period->id
            )->lockForUpdate()->first();

            $isNew = !$setting;

            // Simpan konfigurasi lama untuk audit trail.
            $oldValues = $setting
                ? $setting->only([
                    'base_score',
                    'minimum_score',
                    'maximum_score',
                    'rounding_precision',
                    'rounding_mode',
                    'allow_score_above_base',
                    'formula_version',
                ])
                : null;

            // Konfigurasi baru.
            $newValues = [
                'base_score' => $validated['base_score'],
                'minimum_score' => $validated['minimum_score'] ?? null,
                'maximum_score' => $validated['maximum_score'] ?? null,
                'rounding_precision' => $validated['rounding_precision'],
                'rounding_mode' => $validated['rounding_mode'],
                'allow_score_above_base' => $allowAboveBase,
                'formula_version' => 'base-minus-deductions-plus-additions-v1',
            ];

            if ($isNew) {
                $setting = KpiPeriodSetting::create(array_merge(
                    $newValues,
                    [
                        'kpi_period_id' => $period->id,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]
                ));
            } else {
                $setting->update(array_merge(
                    $newValues,
                    [
                        'updated_by' => auth()->id(),
                    ]
                ));
            }

            // Catat perubahan konfigurasi.
            KpiSettingHistory::create([
                'kpi_period_id' => $period->id,
                'actor_id' => auth()->id(),
                'action' => $isNew ? 'created' : 'updated',
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'reason' => $validated['reason'],
            ]);
        });

        return redirect()
            ->route('admin.kpi-periods.show', $period->id)
            ->with('success', 'Pengaturan perhitungan KPI berhasil disimpan.');
    }
}