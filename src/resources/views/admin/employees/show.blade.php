@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- PAGE HEADING --}}
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('admin.employees.index') }}" class="transition hover:text-blue-600">
                    Data Karyawan
                </a>
                <span>/</span>
                <span class="text-blue-600">Profil Karyawan</span>
            </div>

            <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                Human Resource Management
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Profil Karyawan
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Informasi identitas, kepegawaian, dan akses sistem karyawan.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.employees.edit', $employee->id) }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                Edit Profil
            </a>

            <a href="{{ route('admin.employees.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </div>

    {{-- SUCCESS NOTIFICATION --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            <span class="font-bold">✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- DOWNLOAD INITIAL CREDENTIALS --}}
    @if(session('employee_credential_file'))
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-sm font-bold text-blue-900">
                        Kredensial Awal Berhasil Dibuat
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-blue-800">
                        Unduh file CSV yang berisi NIK dan password awal karyawan.
                        Simpan file dengan aman dan distribusikan melalui saluran yang aman.
                    </p>
                </div>

                <a href="{{ route('admin.employees.credentials.download', [
                    'filename' => session('employee_credential_file')
                ]) }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700">
                    Unduh Kredensial CSV
                </a>
            </div>
        </div>
    @endif

    {{-- TEMPORARY PASSWORD --}}
    @if(session('temporary_password'))
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                    !
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="text-sm font-bold text-amber-900">
                        Password Sementara Berhasil Dibuat
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-amber-800">
                        Salin dan berikan password ini kepada karyawan melalui saluran yang aman.
                        Password hanya ditampilkan pada halaman ini satu kali.
                    </p>

                    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                        <div id="temporaryPassword"
                             class="flex-1 rounded-lg border border-amber-300 bg-white px-4 py-3 font-mono text-sm font-bold tracking-wider text-slate-800">
                            {{ session('temporary_password') }}
                        </div>

                        <button type="button"
                                onclick="copyTemporaryPassword()"
                                class="rounded-lg border border-amber-700 bg-amber-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-amber-700">
                            Salin Password
                        </button>
                    </div>

                    <p id="copyMessage" class="mt-2 hidden text-xs font-semibold text-emerald-700">
                        Password berhasil disalin.
                    </p>

                    <p class="mt-3 text-xs text-amber-800">
                        Karyawan wajib mengganti password sementara setelah login.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- EMPLOYEE IDENTITY --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div style="background:linear-gradient(110deg,#142744 0%,#1D3B63 100%);">
            <div class="flex flex-col gap-5 px-6 py-7 sm:flex-row sm:items-center sm:px-8">

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-blue-500 text-3xl font-bold text-white shadow-lg">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-300">
                        Employee Record
                    </p>

                    <h2 class="mt-1 text-xl font-bold tracking-tight text-white sm:text-2xl">
                        {{ $employee->name }}
                    </h2>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-blue-100">
                        <span>{{ $employee->position ?: 'Jabatan belum diisi' }}</span>
                        <span>NIK: {{ $employee->nik }}</span>
                    </div>
                </div>

                <div class="sm:text-right">
                    @if($employee->employment_status === 'active')
                        <span class="inline-flex items-center gap-2 rounded-md bg-emerald-100 px-3.5 py-2 text-[11px] font-extrabold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                            ACTIVE
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-md bg-red-100 px-3.5 py-2 text-[11px] font-extrabold text-red-700">
                            <span class="h-2 w-2 rounded-full bg-red-600"></span>
                            RESIGNED
                        </span>
                    @endif

                    <p class="mt-3 text-[10px] font-medium uppercase tracking-wider text-blue-200">
                        Employee ID #{{ $employee->id }}
                    </p>
                </div>
            </div>

            <div class="border-t border-white/10 bg-black/10 px-6 py-3 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.15em] text-blue-200">
                        Power Station
                    </span>

                    <span class="text-[10px] font-medium text-blue-200">
                        DEPARTEMEN KENDALI & PENGUKURAN
                    </span>
                </div>
            </div>
        </div>

        {{-- PROFILE BODY --}}
        <div class="space-y-7 p-5 sm:p-7">

            {{-- PERSONAL INFORMATION --}}
            <section>
                <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Informasi Pribadi</h3>
                        <p class="mt-1 text-xs text-slate-400">
                            Identitas dasar dan informasi akun karyawan
                        </p>
                    </div>

                    <span class="text-xs font-semibold text-slate-300">01 / 04</span>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Nama Lengkap</p>
                        <p class="mt-2 break-words text-sm font-semibold text-slate-800">{{ $employee->name }}</p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">NIK Karyawan</p>
                        <p class="mt-2 break-all font-mono text-sm font-semibold text-slate-800">{{ $employee->nik }}</p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Email</p>
                        <p class="mt-2 break-all text-sm font-semibold text-slate-800">{{ $employee->email ?: '-' }}</p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Tanggal Bergabung</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">
                            {{ $employee->join_date?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- EMPLOYMENT INFORMATION --}}
            <section>
                <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Informasi Kepegawaian</h3>
                        <p class="mt-1 text-xs text-slate-400">
                            Penempatan, jabatan, dan klasifikasi karyawan
                        </p>
                    </div>

                    <span class="text-xs font-semibold text-slate-300">02 / 04</span>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-slate-100 bg-white p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Divisi</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">{{ $employee->division ?: '-' }}</p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-white p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Departemen</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">
                            Departemen Kendali dan Pengukuran Jikong
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-white p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Jabatan</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">{{ $employee->position ?: '-' }}</p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-white p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Level / Grade</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">
                            {{ $employee->level ? 'Level '.$employee->level : '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Status Kepegawaian</p>
                        <div class="mt-2">
                            @if($employee->employment_status === 'active')
                                <span class="inline-flex rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex rounded-md bg-red-50 px-2.5 py-1 text-xs font-bold text-red-700">
                                    Resign
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- KPI AUTHORITY --}}
            <section>
                <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Hak Akses KPI</h3>
                        <p class="mt-1 text-xs text-slate-400">
                            Kewenangan dalam proses penilaian KPI
                        </p>
                    </div>

                    <span class="text-xs font-semibold text-slate-300">03 / 04</span>
                </div>

                <div class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Kewenangan Penilai KPI</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Status akses karyawan dalam proses penilaian KPI Departemen.
                        </p>
                    </div>

                    @if($employee->is_kpi_assessor)
                        <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-700">
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            PENILAI KPI
                        </span>
                    @else
                        <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-500">
                            <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                            BUKAN PENILAI KPI
                        </span>
                    @endif
                </div>

                @if($employee->kpiSupervisor)
                    <div class="mt-3 rounded-lg border border-slate-100 bg-white p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                            Atasan Penilai / Section Head
                        </p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">
                            {{ $employee->kpiSupervisor->name }}
                        </p>
                    </div>
                @endif
            </section>

            {{-- ACCOUNT SECURITY --}}
            <section>
                <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Informasi Akun</h3>
                        <p class="mt-1 text-xs text-slate-400">
                            Informasi pembuatan dan keamanan akun
                        </p>
                    </div>

                    <span class="text-xs font-semibold text-slate-300">04 / 04</span>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Akun Dibuat</p>
                        <p class="mt-2 text-sm font-semibold text-slate-700">
                            {{ $employee->created_at?->format('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-100 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Status Password</p>

                        @if($employee->must_change_password)
                            <span class="mt-2 inline-flex rounded-md bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                Menunggu penggantian password
                            </span>
                        @else
                            <span class="mt-2 inline-flex rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                Password telah diperbarui
                            </span>
                        @endif
                    </div>
                </div>
            </section>

            {{-- RESET PASSWORD --}}
            <section>
                <div class="rounded-xl border border-red-100 bg-red-50/50 p-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Reset Password Karyawan</h3>
                            <p class="mt-1 max-w-xl text-xs leading-relaxed text-slate-500">
                                Buat password sementara baru jika karyawan lupa password.
                                Karyawan harus mengganti password tersebut saat login berikutnya.
                            </p>
                        </div>

                        <form action="{{ route('admin.employees.reset-password', $employee->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin mereset password karyawan ini? Password lama tidak dapat digunakan lagi.')">
                            @csrf

                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-lg border border-red-200 bg-white px-5 py-2.5 text-xs font-bold text-red-700 shadow-sm transition hover:bg-red-600 hover:text-white sm:w-auto">
                                Reset Password
                            </button>
                        </form>
                    </div>
                </div>
            </section>

        </div>

        {{-- RECORD FOOTER --}}
        <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
            <div class="flex flex-col justify-between gap-2 text-[11px] text-slate-400 sm:flex-row sm:items-center">
                <span>RECORD ID: #{{ $employee->id }}</span>
                <span>
                    Terakhir diperbarui:
                    {{ $employee->updated_at?->format('d F Y, H:i') ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- PAGE FOOTER --}}
    <div class="flex flex-col items-center justify-between gap-2 pb-2 text-[11px] text-slate-400 sm:flex-row">
        <span>Departemen Kendali dan Pengukuran Jikong</span>
        <span>KPI Management System © {{ date('Y') }}</span>
    </div>

</div>

<script>
    function copyTemporaryPassword() {
        const passwordElement = document.getElementById('temporaryPassword');
        const message = document.getElementById('copyMessage');

        if (!passwordElement || !message) {
            return;
        }

        const password = passwordElement.innerText.trim();

        navigator.clipboard.writeText(password)
            .then(() => {
                message.classList.remove('hidden');
            })
            .catch(() => {
                alert('Gagal menyalin password. Silakan salin secara manual.');
            });
    }
</script>
@endsection
