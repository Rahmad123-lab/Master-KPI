<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmployeeCredentialService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class EmployeeController extends Controller
{
    /**
     * Departemen tetap untuk seluruh karyawan.
     */
    private const DEPARTMENT = 'Kendali & Pengukuran';

    /**
     * Daftar Section Head aktif yang berwenang menilai KPI.
     */
    private function getSectionHeads()
    {
        return User::query()
            ->where('role', 'employee')
            ->where('position', 'Section Head')
            ->where('is_kpi_assessor', true)
            ->where('employment_status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'nik']);
    }

    /**
     * Daftar seluruh karyawan.
     */
    public function index(Request $request): View
    {
        $query = User::query()
            ->where('role', 'employee')
            ->where('department', self::DEPARTMENT);

        // Pencarian NIK atau nama.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Filter departemen dipertahankan untuk kompatibilitas.
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where('employment_status', $request->status);
        }

        // Filter level.
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $employees = $query
            ->with('kpiSupervisor:id,name,nik')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        // Statistik karyawan.
        $statistics = [
            'total' => User::where('role', 'employee')
                ->where('department', self::DEPARTMENT)
                ->count(),

            'active' => User::where('role', 'employee')
                ->where('department', self::DEPARTMENT)
                ->where('employment_status', 'active')
                ->count(),

            'resigned' => User::where('role', 'employee')
                ->where('department', self::DEPARTMENT)
                ->where('employment_status', 'resigned')
                ->count(),

            'assessors' => User::where('role', 'employee')
                ->where('department', self::DEPARTMENT)
                ->where('employment_status', 'active')
                ->where('is_kpi_assessor', true)
                ->count(),
        ];

        $departments = collect([self::DEPARTMENT]);

        return view('admin.employees.index', compact(
            'employees',
            'statistics',
            'departments'
        ));
    }

    /**
     * Form tambah karyawan.
     */
    public function create(): View
    {
        $sectionHeads = $this->getSectionHeads();

        return view('admin.employees.create', compact(
            'sectionHeads'
        ));
    }

    /**
     * Simpan karyawan baru.
     *
     * Password awal dibuat secara acak.
     * Kredensial disimpan dalam file terenkripsi.
     */
    public function store(
        Request $request,
        EmployeeCredentialService $credentialService
    ): RedirectResponse {
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:30',
                'unique:users,nik',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'division' => [
                'nullable',
                'string',
                'max:100',
            ],

            'position' => [
                'nullable',
                'string',
                'max:100',
            ],

            'level' => [
                'nullable',
                'string',
                'max:50',
            ],

            'join_date' => [
                'nullable',
                'date',
            ],

            'employment_status' => [
                'required',
                Rule::in(['active', 'resigned']),
            ],

            'is_kpi_assessor' => [
                'nullable',
                'boolean',
            ],

            'kpi_supervisor_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'employee')
                    ->where('department', self::DEPARTMENT)
                    ->where('position', 'Section Head')
                    ->where('is_kpi_assessor', true)
                    ->where('employment_status', 'active'),
            ],
        ]);

        $nik = trim($validated['nik']);
        $name = trim($validated['name']);

        // Email otomatis berdasarkan NIK.
        $email = $nik . '@kpi-jikong.local';

        if (User::where('email', $email)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'nik' => 'Email berdasarkan NIK ini sudah digunakan.',
                ]);
        }

        $isActive = $validated['employment_status'] === 'active';

        $position = $validated['position'] ?? null;

        // Jabatan pimpinan otomatis memiliki kewenangan penilaian.
        $isLeadershipAssessor = in_array(
            $position,
            ['Section Head', 'Deputy Department Head'],
            true
        );

        $isAssessor = $isActive && (
            $request->boolean('is_kpi_assessor')
            || $isLeadershipAssessor
        );

        // Supervisor hanya untuk karyawan aktif non-pimpinan.
        $supervisorId = $validated['kpi_supervisor_id'] ?? null;

        if (
            ! $isActive ||
            in_array($position, [
                'Section Head',
                'Deputy Department Head',
            ], true)
        ) {
            $supervisorId = null;
        }

        // Password awal acak.
        $initialPassword = Str::random(20);

        $credentialFile = null;

        try {
            $employee = DB::transaction(function () use (
                $validated,
                $nik,
                $name,
                $email,
                $isAssessor,
                $supervisorId,
                $initialPassword,
                $credentialService,
                &$credentialFile
            ) {
                // Buat akun karyawan.
                $employee = User::create([
                    'nik' => $nik,
                    'name' => $name,
                    'email' => $email,
                    'password' => $initialPassword,
                    'role' => 'employee',

                    'division' => $validated['division'] ?? null,

                    // Departemen ditentukan otomatis.
                    'department' => self::DEPARTMENT,

                    'position' => $validated['position'] ?? null,
                    'level' => $validated['level'] ?? null,
                    'join_date' => $validated['join_date'] ?? null,

                    'employment_status' => $validated['employment_status'],
                    'is_kpi_assessor' => $isAssessor,
                    'kpi_supervisor_id' => $supervisorId,

                    'must_change_password' => true,
                ]);

                // Simpan kredensial terenkripsi.
                $credentialFile = $credentialService->store([
                    [
                        'nik' => $employee->nik,
                        'name' => $employee->name,
                        'initial_password' => $initialPassword,
                    ],
                ]);

                if (! $credentialFile) {
                    throw new \RuntimeException(
                        'File kredensial awal gagal dibuat.'
                    );
                }

                return $employee;
            }, 3);

            // Hapus file kredensial lama jika masih tersedia.
            $oldCredentialFile = $request->session()->get(
                'employee_credential_file'
            );

            if ($oldCredentialFile) {
                $credentialService->delete($oldCredentialFile);
            }

            // Simpan file kredensial terbaru ke session admin.
            $request->session()->put(
                'employee_credential_file',
                $credentialFile
            );

            return redirect()
                ->route('admin.employees.show', $employee->id)
                ->with(
                    'success',
                    'Karyawan berhasil ditambahkan. Silakan unduh file kredensial untuk mendapatkan password awal.'
                );

        } catch (Throwable $exception) {
            // Bersihkan file jika proses gagal.
            $credentialService->delete($credentialFile);

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'employee' => 'Karyawan gagal ditambahkan. Silakan coba kembali.',
                ]);
        }
    }

    /**
     * Detail karyawan.
     */
    public function show(int $id): View
    {
        $employee = User::query()
            ->where('role', 'employee')
            ->where('department', self::DEPARTMENT)
            ->with('kpiSupervisor:id,name,nik')
            ->findOrFail($id);

        return view('admin.employees.show', compact(
            'employee'
        ));
    }

    /**
     * Form edit karyawan.
     */
    public function edit(int $id): View
    {
        $employee = User::query()
            ->where('role', 'employee')
            ->where('department', self::DEPARTMENT)
            ->findOrFail($id);

        $sectionHeads = $this->getSectionHeads();

        return view('admin.employees.edit', compact(
            'employee',
            'sectionHeads'
        ));
    }

    /**
     * Simpan perubahan data karyawan.
     */
    public function update(
        Request $request,
        int $id
    ): RedirectResponse {
        $employee = User::query()
            ->where('role', 'employee')
            ->where('department', self::DEPARTMENT)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'division' => [
                'nullable',
                'string',
                'max:100',
            ],

            'position' => [
                'nullable',
                'string',
                'max:100',
            ],

            'level' => [
                'nullable',
                'string',
                'max:50',
            ],

            'join_date' => [
                'nullable',
                'date',
            ],

            'employment_status' => [
                'required',
                Rule::in(['active', 'resigned']),
            ],

            'is_kpi_assessor' => [
                'nullable',
                'boolean',
            ],

            'kpi_supervisor_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'employee')
                    ->where('department', self::DEPARTMENT)
                    ->where('position', 'Section Head')
                    ->where('is_kpi_assessor', true)
                    ->where('employment_status', 'active'),
            ],
        ]);

        $validated['name'] = trim($validated['name']);

        // Pastikan departemen tetap sesuai.
        $validated['department'] = self::DEPARTMENT;

        $isActive = $validated['employment_status'] === 'active';

        $position = $validated['position']
            ?? $employee->position;

        $isLeadershipAssessor = in_array(
            $position,
            ['Section Head', 'Deputy Department Head'],
            true
        );

        // Jabatan pimpinan otomatis memiliki kewenangan penilaian.
        $validated['is_kpi_assessor'] = $isActive && (
            $request->boolean('is_kpi_assessor')
            || $isLeadershipAssessor
        );

        // Karyawan resign tidak menjadi penilai atau bawahan aktif.
        if (! $isActive) {
            $validated['is_kpi_assessor'] = false;
            $validated['kpi_supervisor_id'] = null;
        }

        // Section Head dan Deputy tidak memiliki Section Head atasan.
        if (
            in_array($position, [
                'Section Head',
                'Deputy Department Head',
            ], true)
        ) {
            $validated['kpi_supervisor_id'] = null;
        }

        // Jangan izinkan karyawan menjadi atasan bagi dirinya sendiri.
        if (
            isset($validated['kpi_supervisor_id']) &&
            (int) $validated['kpi_supervisor_id'] === $employee->id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'kpi_supervisor_id' => 'Karyawan tidak dapat menjadi atasan bagi dirinya sendiri.',
                ]);
        }

        // Jika form tidak mengirim supervisor, pertahankan data lama.
        if (! array_key_exists('kpi_supervisor_id', $validated)) {
            unset($validated['kpi_supervisor_id']);
        }

        $employee->update($validated);

        return redirect()
            ->route('admin.employees.show', $employee->id)
            ->with(
                'success',
                'Data karyawan berhasil diperbarui.'
            );
    }


/**
 * Menonaktifkan karyawan tanpa menghapus riwayat KPI.
 */
public function deactivate(int $id): RedirectResponse
{
    $employee = User::query()
        ->where('role', 'employee')
        ->findOrFail($id);

    if ($employee->employment_status === 'resigned') {
        return redirect()
            ->route('admin.employees.index')
            ->with('info', 'Karyawan tersebut sudah berstatus resign.');
    }

    $employee->update([
        'employment_status' => 'resigned',
        'is_kpi_assessor' => false,
        'kpi_supervisor_id' => null,
    ]);

    return redirect()
        ->route('admin.employees.index')
        ->with(
            'success',
            "Karyawan {$employee->name} berhasil dinonaktifkan. Riwayat KPI tetap tersimpan."
        );
}

}
