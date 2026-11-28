@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('admin.employees.index') }}" class="hover:text-blue-600">
                    Data Karyawan
                </a>
                <span>/</span>
                <a href="{{ route('admin.employees.show', $employee->id) }}" class="hover:text-blue-600">
                    Profil Karyawan
                </a>
                <span>/</span>
                <span class="text-blue-600">Edit</span>
            </div>

            <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                Human Resource Management
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Edit Data Karyawan
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Perbarui identitas dan informasi kepegawaian karyawan.
            </p>
        </div>

        <a href="{{ route('admin.employees.show', $employee->id) }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Profil
        </a>
    </div>


    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <div class="flex items-start gap-3">
                <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.2 3.9a2 2 0 00-2.9 0z"/>
                </svg>

                <div>
                    <p class="text-sm font-bold text-red-700">
                        Periksa kembali formulir
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif


    {{-- EMPLOYEE IDENTITY --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div style="background:linear-gradient(110deg,#142744 0%,#1D3B63 100%);">
            <div class="flex flex-col gap-5 px-6 py-6 sm:flex-row sm:items-center sm:px-8">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-blue-500 text-2xl font-bold text-white shadow-lg">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-300">
                        Employee Record
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-white">
                        {{ $employee->name }}
                    </h2>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-blue-100">
                        <span>NIK: {{ $employee->nik }}</span>
                        <span>Departemen Kendali & Pengukuran</span>
                    </div>
                </div>

                <div>
                    @if($employee->employment_status === 'active')
                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-2 text-xs font-bold text-emerald-700">
                            ACTIVE
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-red-100 px-3 py-2 text-xs font-bold text-red-700">
                            RESIGNED
                        </span>
                    @endif
                </div>

            </div>

            <div class="border-t border-white/10 bg-black/10 px-6 py-3 sm:px-8">
                <div class="flex flex-wrap justify-between gap-2 text-[10px] font-semibold uppercase tracking-wider text-blue-200">
                    <span>Power Station</span>
                    <span>Employee ID #{{ $employee->id }}</span>
                </div>
            </div>
        </div>


        {{-- EDIT FORM --}}
        <form method="POST"
              action="{{ route('admin.employees.update', $employee->id) }}">

            @csrf
            @method('PUT')

            <div class="space-y-8 p-5 sm:p-8">

                {{-- SECTION 01: PERSONAL INFORMATION --}}
                <section>
                    <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21v-2a6 6 0 0112 0v2"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-800">
                                    Informasi Pribadi
                                </h3>
                                <p class="mt-1 text-xs text-slate-400">
                                    Identitas dasar karyawan
                                </p>
                            </div>
                        </div>

                        <span class="hidden text-xs font-bold text-slate-300 sm:block">
                            01 / 03
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                        {{-- NAMA --}}
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $employee->name) }}"
                                   required
                                   maxlength="255"
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>

                        {{-- NIK --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Nomor Induk Karyawan
                            </label>

                            <input type="text"
                                   value="{{ $employee->nik }}"
                                   disabled
                                   class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-500">

                            <p class="mt-1.5 text-xs text-slate-400">
                                NIK merupakan identitas tetap dan tidak dapat diubah.
                            </p>
                        </div>

                        {{-- TANGGAL BERGABUNG --}}
                        <div>
                            <label for="join_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                Tanggal Bergabung
                            </label>

                            <input type="date"
                                   id="join_date"
                                   name="join_date"
                                   value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>

                    </div>
                </section>


                {{-- SECTION 02: EMPLOYMENT INFORMATION --}}
                <section>
                    <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 21V5l8-3v19m0-13h8v13M2 21h20"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-800">
                                    Informasi Kepegawaian
                                </h3>
                                <p class="mt-1 text-xs text-slate-400">
                                    Penempatan, jabatan, dan klasifikasi karyawan
                                </p>
                            </div>
                        </div>

                        <span class="hidden text-xs font-bold text-slate-300 sm:block">
                            02 / 03
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                        {{-- DIVISI --}}
                        <div>
                            <label for="division" class="mb-2 block text-sm font-semibold text-slate-700">
                                Divisi
                            </label>

                            <input type="text"
                                   id="division"
                                   name="division"
                                   value="{{ old('division', $employee->division) }}"
                                   maxlength="100"
                                   placeholder="Contoh: Power Station"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>

                        {{-- DEPARTEMEN: FIXED --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Departemen
                            </label>

                            <div class="flex min-h-[46px] items-center rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-600">
                                Kendali & Pengukuran
                            </div>

                            <p class="mt-1.5 text-xs text-slate-400">
                                Departemen ditetapkan otomatis oleh sistem.
                            </p>
                        </div>

                        {{-- JABATAN --}}
                        <div>
                            <label for="position" class="mb-2 block text-sm font-semibold text-slate-700">
                                Jabatan
                            </label>

                            <input type="text"
                                   id="position"
                                   name="position"
                                   value="{{ old('position', $employee->position) }}"
                                   maxlength="100"
                                   placeholder="Masukkan jabatan"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>

                        {{-- LEVEL --}}
                        <div>
                            <label for="level" class="mb-2 block text-sm font-semibold text-slate-700">
                                Level / Grade
                            </label>

                            <select id="level"
                                    name="level"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                                <option value="">Pilih Level</option>

                                @foreach(['1','2','3','4','5','6','7'] as $level)
                                    <option value="{{ $level }}"
                                        @selected((string) old('level', $employee->level) === $level)>
                                        Level {{ $level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- STATUS --}}
                        <div>
                            <label for="employment_status" class="mb-2 block text-sm font-semibold text-slate-700">
                                Status Kepegawaian <span class="text-red-500">*</span>
                            </label>

                            <select id="employment_status"
                                    name="employment_status"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                                <option value="active"
                                    @selected(old('employment_status', $employee->employment_status) === 'active')>
                                    Active
                                </option>

                                <option value="resigned"
                                    @selected(old('employment_status', $employee->employment_status) === 'resigned')>
                                    Resigned
                                </option>
                            </select>

                            <p class="mt-1.5 text-xs text-slate-400">
                                Karyawan yang resign tetap tersimpan untuk menjaga riwayat KPI.
                            </p>
                        </div>

                    </div>
                </section>


                {{-- SECTION 03: KPI AUTHORITY --}}
                <section>
                    <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-4">

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7zm10-11V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-800">
                                    Hak Akses KPI
                                </h3>
                                <p class="mt-1 text-xs text-slate-400">
                                    Pengaturan kewenangan penilaian KPI
                                </p>
                            </div>
                        </div>

                        <span class="hidden text-xs font-bold text-slate-300 sm:block">
                            03 / 03
                        </span>
                    </div>


                    {{-- SECTION HEAD --}}
                    <div class="mb-5">
                        <label for="kpi_supervisor_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Section Head Penanggung Jawab
                        </label>

                        <select id="kpi_supervisor_id"
                                name="kpi_supervisor_id"
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                            <option value="">Pilih Section Head</option>

                            @foreach($sectionHeads as $head)
                                <option value="{{ $head->id }}"
                                    @selected((string) old('kpi_supervisor_id', $employee->kpi_supervisor_id) === (string) $head->id)>
                                    {{ $head->name }} — {{ $head->nik }}
                                </option>
                            @endforeach
                        </select>

                        <p class="mt-1.5 text-xs text-slate-400">
                            Pilihan hanya menampilkan Section Head aktif yang memiliki kewenangan penilaian KPI.
                        </p>
                    </div>


                    {{-- KPI ASSESSOR --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                        <input type="hidden" name="is_kpi_assessor" value="0">

                        <label class="flex cursor-pointer items-start gap-4">

                            <input type="checkbox"
                                   name="is_kpi_assessor"
                                   value="1"
                                   @checked(old('is_kpi_assessor', $employee->is_kpi_assessor))
                                   class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                            <span class="flex-1">
                                <span class="block text-sm font-bold text-slate-800">
                                    Karyawan merupakan Penilai KPI
                                </span>

                                <span class="mt-1 block max-w-2xl text-xs leading-relaxed text-slate-500">
                                    Aktifkan kewenangan ini jika karyawan ditunjuk untuk melakukan penilaian KPI terhadap karyawan lain.
                                </span>
                            </span>

                            <span class="hidden rounded-md border border-blue-100 bg-blue-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-blue-700 sm:inline-flex">
                                KPI Assessor
                            </span>

                        </label>

                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Catatan: Section Head dan Deputy Department Head yang aktif akan memiliki kewenangan penilaian KPI secara otomatis berdasarkan aturan sistem.
                    </p>

                </section>

            </div>


            {{-- FORM FOOTER --}}
            <div class="flex flex-col justify-between gap-4 border-t border-slate-200 bg-slate-50 px-5 py-5 sm:flex-row sm:items-center sm:px-8">

                <p class="text-xs text-slate-400">
                    <span class="font-bold text-red-500">*</span>
                    Wajib diisi.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row">

                    <a href="{{ route('admin.employees.show', $employee->id) }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Simpan Perubahan
                    </button>

                </div>
            </div>

        </form>
    </div>


    {{-- PAGE FOOTER --}}
    <div class="flex flex-col items-center justify-between gap-2 pb-2 text-[11px] text-slate-400 sm:flex-row">
        <span>Departemen Kendali dan Pengukuran Jikong</span>
        <span>KPI Management System © {{ date('Y') }}</span>
    </div>

</div>
@endsection
