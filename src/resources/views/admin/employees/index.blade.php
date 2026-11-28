@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- ======================================================
         HEADER
    ======================================================= --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Karyawan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola data karyawan Kendali & Pengukuran.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.employees.create') }}"
               class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Karyawan
            </a>

            <a href="{{ route('admin.employees.import') }}"
               class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 6l-4-4-4 4m4-4v12"/>
                </svg>
                Import Excel
            </a>
        </div>
    </div>


    {{-- ======================================================
         NOTIFICATION
    ======================================================= --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('info'))
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-700">
            {{ session('info') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Terjadi kesalahan:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ======================================================
         STATISTICS
    ======================================================= --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Total Karyawan
            </p>
            <p class="mt-2 text-3xl font-bold text-slate-800">
                {{ number_format($statistics['total']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Seluruh akun karyawan
            </p>
        </div>

        {{-- Active --}}
        <div class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Karyawan Aktif
            </p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($statistics['active']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Status aktif bekerja
            </p>
        </div>

        {{-- Resigned --}}
        <div class="rounded-xl border border-red-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Karyawan Resign
            </p>
            <p class="mt-2 text-3xl font-bold text-red-600">
                {{ number_format($statistics['resigned']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Tidak aktif bekerja
            </p>
        </div>

        {{-- Assessors --}}
        <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Penilai KPI
            </p>
            <p class="mt-2 text-3xl font-bold text-blue-600">
                {{ number_format($statistics['assessors']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Karyawan dengan kewenangan penilaian
            </p>
        </div>

    </div>


    {{-- ======================================================
         EMPLOYEE TABLE CARD
    ======================================================= --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Card Header --}}
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Daftar Karyawan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Cari dan filter data karyawan berdasarkan informasi kepegawaian.
            </p>
        </div>


        {{-- ==================================================
             FILTER
        =================================================== --}}
        <form method="GET"
              action="{{ route('admin.employees.index') }}"
              class="grid grid-cols-1 gap-4 border-b border-slate-200 bg-slate-50/70 p-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div class="xl:col-span-2">
                <label for="search"
                       class="mb-1.5 block text-xs font-semibold text-slate-600">
                    Cari Karyawan
                </label>

                <input type="text"
                       id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Masukkan NIK atau nama..."
                       class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            {{-- Status --}}
            <div>
                <label for="status"
                       class="mb-1.5 block text-xs font-semibold text-slate-600">
                    Status
                </label>

                <select id="status"
                        name="status"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="resigned" @selected(request('status') === 'resigned')>
                        Resign
                    </option>
                </select>
            </div>

            {{-- Level --}}
            <div>
                <label for="level"
                       class="mb-1.5 block text-xs font-semibold text-slate-600">
                    Level
                </label>

                <select id="level"
                        name="level"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Level</option>

                    @foreach(['1','2','3','4','5','6','7'] as $level)
                        <option value="{{ $level }}"
                            @selected(request('level') === $level)>
                            Level {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Buttons --}}
            <div class="flex items-end gap-2 sm:col-span-2 xl:col-span-4">
                <button type="submit"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white transition hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/>
                    </svg>
                    Cari Data
                </button>

                <a href="{{ route('admin.employees.index') }}"
                   class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                    Reset Filter
                </a>
            </div>

        </form>


        {{-- ==================================================
             TABLE
        =================================================== --}}
        <div class="w-full overflow-x-auto">

            <table class="w-full text-left text-sm"
                   style="min-width: 1220px; table-layout: fixed;">

                <colgroup>
                    <col style="width: 190px;">
                    <col style="width: 120px;">
                    <col style="width: 140px;">
                    <col style="width: 130px;">
                    <col style="width: 75px;">
                    <col style="width: 130px;">
                    <col style="width: 95px;">
                    <col style="width: 90px;">
                    <col style="width: 250px;">
                </colgroup>

                {{-- Table Header --}}
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-4 font-semibold">Karyawan</th>
                        <th class="px-3 py-4 font-semibold">NIK</th>
                        <th class="px-3 py-4 font-semibold">Departemen</th>
                        <th class="px-3 py-4 font-semibold">Jabatan</th>
                        <th class="px-3 py-4 font-semibold">Level</th>
                        <th class="px-3 py-4 font-semibold">Tanggal Bergabung</th>
                        <th class="px-3 py-4 font-semibold">Status</th>
                        <th class="px-3 py-4 font-semibold">Penilai KPI</th>
                        <th class="px-3 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody class="divide-y divide-slate-100">

                    @forelse($employees as $employee)

                        <tr class="transition hover:bg-slate-50">

                            {{-- Karyawan --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="break-words font-semibold leading-5 text-slate-800">
                                            {{ $employee->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $employee->division ?: 'Power Station' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- NIK --}}
                            <td class="whitespace-nowrap px-3 py-4 font-mono text-xs text-slate-600">
                                {{ $employee->nik }}
                            </td>

                            {{-- Department --}}
                            <td class="px-3 py-4 leading-5 text-slate-600">
                                Kendali & Pengukuran
                            </td>

                            {{-- Position --}}
                            <td class="break-words px-3 py-4 leading-5 text-slate-600">
                                {{ $employee->position ?: '-' }}
                            </td>

                            {{-- Level --}}
                            <td class="whitespace-nowrap px-3 py-4">
                                @if($employee->level)
                                    <span class="inline-flex items-center whitespace-nowrap rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">
                                        Level {{ $employee->level }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- Join Date --}}
                            <td class="whitespace-nowrap px-3 py-4 text-slate-600">
                                {{ $employee->join_date?->format('d M Y') ?? '-' }}
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-3 py-4">
                                @if($employee->employment_status === 'active')
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Resign
                                    </span>
                                @endif
                            </td>

                            {{-- KPI Assessor --}}
                            <td class="whitespace-nowrap px-3 py-4">
                                @if($employee->is_kpi_assessor)
                                    <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                        Penilai
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-3 py-4">
                                <div class="flex items-center justify-center gap-1.5">

                                    {{-- Detail --}}
                                    <a href="{{ route('admin.employees.show', $employee->id) }}"
                                       title="Lihat Detail"
                                       class="inline-flex h-9 shrink-0 items-center justify-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-2.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">

                                        <svg class="h-4 w-4 shrink-0" fill="none"
                                             stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M2.458 12C3.732 7 7.523 4 12 4s8.268 4.057 9.542 8c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                        </svg>

                                        Detail
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.employees.edit', $employee->id) }}"
                                       title="Edit Karyawan"
                                       class="inline-flex h-9 shrink-0 items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">

                                        <svg class="h-4 w-4 shrink-0" fill="none"
                                             stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="m16.862 4.487 2.651 2.651M4 20l4.5-1 11-11a2.121 2.121 0 0 0-3-3l-11 11L4 20z"/>
                                        </svg>

                                        Edit
                                    </a>

                                    {{-- Deactivate --}}
                                    @if($employee->employment_status === 'active')

                                        <form action="{{ route('admin.employees.deactivate', $employee->id) }}"
                                              method="POST"
                                              class="shrink-0"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan karyawan {{ addslashes($employee->name) }}? Riwayat KPI tetap tersimpan.')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    title="Nonaktifkan Karyawan"
                                                    class="inline-flex h-9 shrink-0 items-center justify-center gap-1 rounded-lg border border-red-200 bg-white px-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">

                                                <svg class="h-4 w-4 shrink-0" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M6 18L18 6M6 6l12 12"/>
                                                </svg>

                                                Nonaktifkan
                                            </button>
                                        </form>

                                    @else

                                        <span class="inline-flex h-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 px-2.5 text-xs font-medium text-slate-400">
                                            Nonaktif
                                        </span>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="h-10 w-10 text-slate-300"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.5"
                                              d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0z"/>
                                    </svg>

                                    <p class="mt-3 font-semibold text-slate-700">
                                        Data karyawan tidak ditemukan
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Coba ubah kata kunci atau filter pencarian.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>


        {{-- ==================================================
             PAGINATION
        =================================================== --}}
        <div class="border-t border-slate-200 px-5 py-4">
            {{ $employees->withQueryString()->links() }}
        </div>

    </div>

</div>
@endsection
