@extends('layouts.app')

@section('content')
@php
    $currentUser = auth()->user();
    $isAdmin = $currentUser->isAdmin();
    $isSectionHead = $currentUser->isKpiSectionHead();
    $isDeputy = $currentUser->isKpiDeputyApprover();

    $indexRoute = request()->routeIs('admin.kpi-assessments.*')
        ? 'admin.kpi-assessments.index'
        : 'kpi-assessments.index';

    $showRoute = request()->routeIs('admin.kpi-assessments.*')
        ? 'admin.kpi-assessments.show'
        : 'kpi-assessments.show';
@endphp

<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">
                Dashboard
            </a>
            <span>/</span>
            <span class="text-blue-600">Penilaian KPI</span>
        </div>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M4 19V5m0 14h16M8 15v-3m4 3V7m4 8v-5m4 5V4"
                              stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">
                        KPI Management System
                    </p>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                        Penilaian KPI Karyawan
                    </h1>
                </div>
            </div>

            @if($isSectionHead)
                <a href="{{ route('kpi-assessments.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 5v14m-7-7h14"
                              stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Buat Penilaian
                </a>
            @endif
        </div>

        <p class="mt-3 text-sm text-slate-500">
            Lihat dan pantau hasil penilaian KPI karyawan Departemen Kendali dan Pengukuran Jikong.
        </p>

        @if($isSectionHead)
            <p class="mt-2 text-xs text-blue-600">
                Anda masuk sebagai Section Head. Daftar berikut hanya menampilkan assessment yang menjadi tanggung jawab Anda.
            </p>
        @elseif($isDeputy)
            <p class="mt-2 text-xs text-blue-600">
                Anda masuk sebagai Deputy Department Head. Anda dapat memantau seluruh assessment departemen.
            </p>
        @endif
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-bold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTICS --}}
    <section>
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-800">
                Ringkasan Penilaian
            </h2>
            <p class="mt-1 text-xs text-slate-400">
                Statistik berdasarkan filter dan kewenangan pengguna.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">

            {{-- TOTAL --}}
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Total Penilaian</p>
                <p class="mt-4 text-3xl font-bold text-slate-900 tabular-nums">
                    {{ $statistics['total'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Seluruh assessment</p>
            </div>

            {{-- DRAFT --}}
            <div class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Draft</p>
                <p class="mt-4 text-3xl font-bold text-amber-600 tabular-nums">
                    {{ $statistics['draft'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Belum diajukan</p>
            </div>

            {{-- VERIFIED --}}
            <div class="rounded-xl border border-blue-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Verified</p>
                <p class="mt-4 text-3xl font-bold text-blue-600 tabular-nums">
                    {{ $statistics['verified'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Menunggu persetujuan</p>
            </div>

            {{-- REVISION --}}
            <div class="rounded-xl border border-orange-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Revision</p>
                <p class="mt-4 text-3xl font-bold text-orange-600 tabular-nums">
                    {{ $statistics['revision'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Perlu diperbaiki</p>
            </div>

            {{-- PUBLISHED --}}
            <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Published</p>
                <p class="mt-4 text-3xl font-bold text-emerald-600 tabular-nums">
                    {{ $statistics['published'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Sudah diterbitkan</p>
            </div>

        </div>
    </section>

    {{-- FILTER --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-800">
                Filter Penilaian
            </h2>
            <p class="mt-1 text-xs text-slate-400">
                Cari berdasarkan periode, status, predikat, atau identitas karyawan.
            </p>
        </div>

        <form method="GET"
              action="{{ route($indexRoute) }}"
              class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            {{-- SEARCH --}}
            <div>
                <label for="search" class="mb-2 block text-xs font-semibold text-slate-600">
                    Nama / NIK Karyawan
                </label>
                <input type="text"
                       name="search"
                       id="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama atau NIK..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>

            {{-- PERIOD --}}
            <div>
                <label for="period_id" class="mb-2 block text-xs font-semibold text-slate-600">
                    Periode KPI
                </label>
                <select name="period_id"
                        id="period_id"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    <option value="">Semua Periode</option>
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}"
                            {{ request('period_id') == $period->id ? 'selected' : '' }}>
                            {{ $period->period_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- STATUS --}}
            <div>
                <label for="status" class="mb-2 block text-xs font-semibold text-slate-600">
                    Status Penilaian
                </label>
                <select name="status"
                        id="status"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Revision</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

            {{-- GRADE --}}
            <div>
                <label for="grade" class="mb-2 block text-xs font-semibold text-slate-600">
                    Predikat
                </label>
                <select name="grade"
                        id="grade"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    <option value="">Semua Predikat</option>
                    @foreach(['A', 'B', 'C', 'D', 'E'] as $grade)
                        <option value="{{ $grade }}"
                            {{ request('grade') === $grade ? 'selected' : '' }}>
                            {{ $grade }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- BUTTONS --}}
            <div class="flex flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-4">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-700">
                    Terapkan Filter
                </button>

                <a href="{{ route($indexRoute) }}"
                   class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- TABLE --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Daftar Penilaian Karyawan
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Pilih karyawan untuk melihat rincian hasil penilaian KPI.
                </p>
            </div>

            <span class="flex h-8 items-center rounded-lg bg-blue-50 px-3 text-xs font-semibold text-blue-700">
                {{ $assessments->total() }} Penilaian
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left">

                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-200">
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">No.</th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">Karyawan</th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">Periode</th>

                        @if($isAdmin || $isDeputy)
                            <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">Section Head</th>
                        @endif

                        <th class="px-5 py-4 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">Nilai</th>
                        <th class="px-5 py-4 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">Predikat</th>
                        <th class="px-5 py-4 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                        <th class="px-5 py-4 text-right text-[10px] font-bold uppercase tracking-wider text-slate-400">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($assessments as $index => $assessment)
                        <tr class="transition hover:bg-blue-50/30">

                            <td class="px-5 py-4 text-xs font-medium text-slate-400">
                                {{ $assessments->firstItem() + $index }}
                            </td>

                            {{-- EMPLOYEE --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-600">
                                        {{ strtoupper(substr($assessment->employee?->name ?? '?', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $assessment->employee?->name ?? 'Karyawan tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-[10px] text-slate-400">
                                            NIK: {{ $assessment->employee?->nik ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- PERIOD --}}
                            <td class="px-5 py-4">
                                <p class="text-xs font-semibold text-slate-700">
                                    {{ $assessment->period?->period_name ?? '-' }}
                                </p>
                                <p class="mt-1 text-[10px] text-slate-400">
                                    ID Penilaian #{{ $assessment->id }}
                                </p>
                            </td>

                            {{-- ASSESSOR --}}
                            @if($isAdmin || $isDeputy)
                                <td class="px-5 py-4">
                                    <p class="text-xs font-semibold text-slate-700">
                                        {{ $assessment->assessor?->name ?? 'Belum ditentukan' }}
                                    </p>
                                </td>
                            @endif

                            {{-- SCORE --}}
                            <td class="px-5 py-4 text-center">
                                <span class="text-sm font-bold tabular-nums text-slate-800">
                                    {{ $assessment->total_score !== null
                                        ? number_format((float) $assessment->total_score, 2)
                                        : '-' }}
                                </span>
                            </td>

                            {{-- GRADE --}}
                            <td class="px-5 py-4 text-center">
                                @if($assessment->grade)
                                    <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-indigo-50 px-2 text-sm font-bold text-indigo-700">
                                        {{ $assessment->grade }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">
                                @if($assessment->status === 'draft')
                                    <span class="inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-bold text-amber-700">
                                        Draft
                                    </span>
                                @elseif($assessment->status === 'verified')
                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-bold text-blue-700">
                                        Verified
                                    </span>
                                @elseif($assessment->status === 'revision')
                                    <span class="inline-flex rounded-full bg-orange-50 px-3 py-1.5 text-[10px] font-bold text-orange-700">
                                        Revision
                                    </span>
                                @elseif($assessment->status === 'published')
                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-bold text-emerald-700">
                                        Published
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-bold text-slate-600">
                                        {{ ucfirst($assessment->status) }}
                                    </span>
                                @endif
                            </td>

                            {{-- ACTION --}}
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route($showRoute, $assessment->id) }}"
                                   class="inline-flex items-center gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                                    Detail
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="m9 18 6-6-6-6"
                                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ ($isAdmin || $isDeputy) ? 8 : 7 }}"
                                class="px-5 py-20 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M4 5h16v14H4zM8 9h8M8 13h5"
                                              stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>

                                <h3 class="mt-5 text-sm font-bold text-slate-800">
                                    Belum Ada Data Penilaian
                                </h3>

                                <p class="mx-auto mt-2 max-w-sm text-xs leading-relaxed text-slate-400">
                                    Data penilaian tidak ditemukan. Coba ubah filter atau buat assessment baru jika Anda adalah Section Head.
                                </p>

                                @if($isSectionHead)
                                    <a href="{{ route('kpi-assessments.create') }}"
                                       class="mt-4 inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700">
                                        Buat Penilaian
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($assessments->hasPages())
            <div class="flex flex-col justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
                <p class="text-xs text-slate-400">
                    Menampilkan {{ $assessments->firstItem() }}–{{ $assessments->lastItem() }}
                    dari {{ $assessments->total() }} penilaian
                </p>

                {{ $assessments->links() }}
            </div>
        @endif

    </section>

    {{-- FOOTER --}}
    <div class="flex flex-col justify-between gap-2 pb-2 text-[11px] text-slate-400 sm:flex-row">
        <span>Departemen Kendali dan Pengukuran Jikong</span>
        <span>KPI Management System © {{ date('Y') }}</span>
    </div>

</div>
@endsection
