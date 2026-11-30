@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();

    $backUrl = $user->isAdmin()
        ? route('admin.kpi-assessments.index')
        : route('kpi-assessments.index');

    $statusConfig = [
        'draft' => [
            'label' => 'Draft',
            'class' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'dot' => 'bg-amber-500',
        ],
        'verified' => [
            'label' => 'Verified',
            'class' => 'bg-blue-50 text-blue-700 ring-blue-200',
            'dot' => 'bg-blue-500',
        ],
        'revision' => [
            'label' => 'Perlu Revisi',
            'class' => 'bg-orange-50 text-orange-700 ring-orange-200',
            'dot' => 'bg-orange-500',
        ],
        'published' => [
            'label' => 'Published',
            'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'dot' => 'bg-emerald-500',
        ],
    ];

    $status = $statusConfig[$assessment->status] ?? [
        'label' => ucfirst($assessment->status ?? 'Unknown'),
        'class' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'dot' => 'bg-slate-400',
    ];

    $isSectionHead = $user->isKpiSectionHead();
    $isDeputy = $user->isKpiDeputyApprover();

    $canVerify = $isSectionHead && $assessment->status === 'draft';
    $canPublish = $isDeputy && $assessment->status === 'verified';

    $grade = strtoupper($assessment->grade ?? '-');
@endphp

<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- HEADER --}}
    <section>
        <div class="mb-4 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
            @if($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="transition hover:text-blue-600">
                    Dashboard
                </a>
            @else
                <span>Dashboard</span>
            @endif

            <span>/</span>

            <a href="{{ $backUrl }}"
               class="transition hover:text-blue-600">
                Penilaian KPI
            </a>

            <span>/</span>

            <span class="font-semibold text-blue-600">
                Detail Penilaian
            </span>
        </div>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                    <svg class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M8 5H5v14h14V5h-3M9 3h6v4H9zM8 12h8M8 16h5"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">
                        KPI Management System
                    </p>

                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                        Detail Penilaian KPI
                    </h1>

                    <p class="mt-1 text-xs text-slate-500">
                        Informasi dan hasil penilaian kinerja karyawan.
                    </p>
                </div>
            </div>

            <a href="{{ $backUrl }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path d="m15 18-6-6 6-6"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>

                Kembali ke Daftar
            </a>
        </div>
    </section>


    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-bold text-emerald-800">
                    Berhasil
                </p>
                <p class="mt-0.5 text-xs text-emerald-700">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4">
            <svg class="h-5 w-5 shrink-0 text-red-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path d="M12 9v4m0 4h.01M10.3 3.8 2.8 17.5A1.7 1.7 0 0 0 4.3 20h15.4a1.7 1.7 0 0 0 1.5-2.5L13.7 3.8a1.9 1.9 0 0 0-3.4 0Z"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>

            <p class="text-sm text-red-700">
                {{ session('error') }}
            </p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-bold text-red-700">
                Terjadi kesalahan:
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- EMPLOYEE PROFILE --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Informasi Karyawan
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Identitas karyawan yang dinilai.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-lg px-3 py-1.5 text-[10px] font-bold ring-1 {{ $status['class'] }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $status['dot'] }}"></span>
                {{ $status['label'] }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-3">

            {{-- EMPLOYEE NAME --}}
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">
                    {{ strtoupper(substr($assessment->employee?->name ?? '?', 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Nama Karyawan
                    </p>

                    <p class="mt-1 truncate text-sm font-bold text-slate-800">
                        {{ $assessment->employee?->name ?? 'Karyawan tidak ditemukan' }}
                    </p>

                    <p class="mt-0.5 text-xs text-slate-400">
                        {{ $assessment->employee?->position ?? '-' }}
                    </p>
                </div>
            </div>

            {{-- NIK --}}
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Nomor Induk Karyawan
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->employee?->nik ?? '-' }}
                </p>
            </div>

            {{-- PERIOD --}}
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Periode Penilaian
                </p>

                <div class="mt-2 flex items-center gap-2">
                    <svg class="h-4 w-4 text-blue-500"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M7 3v3m10-3v3M4 9h16M5 5h14v15H5z"
                              stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                    <p class="text-sm font-semibold text-slate-700">
                        {{ $assessment->period?->period_name ?? '-' }}
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- SCORE SUMMARY --}}
    <section>
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-800">
                Ringkasan Hasil Penilaian
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Rekapitulasi nilai KPI karyawan pada periode terpilih.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

            {{-- BASE SCORE --}}
            <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">
                        Nilai Dasar
                    </p>

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <svg class="h-4 w-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path d="M4 19h16M6 16V9m4 7V5m4 11v-4m4 4V7"
                                  stroke-width="1.8"
                                  stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-2xl font-bold tracking-tight text-slate-800 tabular-nums sm:text-3xl">
                    {{ $assessment->base_score !== null
                        ? number_format((float) $assessment->base_score, 2)
                        : '-' }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-slate-300"></div>
            </div>


            {{-- FINAL SCORE --}}
            <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">
                        Nilai Akhir
                    </p>

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-4 w-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path d="M5 19V5m0 14h15M8 15l3-4 3 2 5-7"
                                  stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-2xl font-bold tracking-tight text-blue-600 tabular-nums sm:text-3xl">
                    {{ $assessment->total_score !== null
                        ? number_format((float) $assessment->total_score, 2)
                        : '-' }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
            </div>


            {{-- GRADE --}}
            <div class="relative overflow-hidden rounded-2xl border border-indigo-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">
                        Predikat
                    </p>

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-4 w-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"
                                  stroke-width="1.6"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-2xl font-bold tracking-tight text-indigo-600 sm:text-3xl">
                    {{ $grade }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-indigo-500"></div>
            </div>


            {{-- INDICATOR COUNT --}}
            <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">
                        Jumlah Indikator
                    </p>

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-4 w-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"
                                  stroke-width="2"
                                  stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-2xl font-bold tracking-tight text-slate-800 tabular-nums sm:text-3xl">
                    {{ $assessment->details->count() }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-emerald-500"></div>
            </div>

        </div>
    </section>


    {{-- WORKFLOW STATUS --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-sm font-bold text-slate-800">
                Status dan Riwayat Proses
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Informasi verifikasi dan publikasi hasil penilaian.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2">

            {{-- VERIFICATION --}}
            <div class="flex gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Diverifikasi Oleh
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $assessment->verifier?->name ?? '-' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $assessment->verified_at?->format('d M Y, H:i') ?? 'Belum diverifikasi' }}
                    </p>
                </div>
            </div>


            {{-- PUBLICATION --}}
            <div class="flex gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M5 12h14m-6-6 6 6-6 6"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Dipublikasikan Oleh
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $assessment->publisher?->name ?? '-' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $assessment->published_at?->format('d M Y, H:i') ?? 'Belum dipublikasikan' }}
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- SECTION HEAD VERIFICATION --}}
    @if($canVerify)
        <section class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5">

            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 class="text-sm font-bold text-slate-800">
                        Verifikasi Penilaian KPI
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Pastikan nilai dan seluruh rincian indikator telah diperiksa.
                        Setelah diverifikasi, penilaian akan diteruskan kepada Deputy Department Head.
                    </p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('kpi-assessments.verify', $assessment->id) }}"
                  class="mt-5"
                  onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi penilaian KPI ini?')">

                @csrf

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                    Verifikasi KPI
                </button>

            </form>
        </section>
    @endif


    {{-- DEPUTY APPROVAL --}}
    @if($canPublish)
        <section class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">

            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="m5 12 4 4 9-9"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 class="text-sm font-bold text-slate-800">
                        Persetujuan Akhir KPI
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Penilaian ini telah diverifikasi oleh Section Head.
                        Publikasikan hasil penilaian agar dapat diakses oleh karyawan.
                    </p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('kpi-assessments.publish', $assessment->id) }}"
                  class="mt-5"
                  onsubmit="return confirm('Publikasikan hasil KPI ini kepada karyawan?')">

                @csrf

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:w-auto">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="m5 12 4 4 9-9"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                    Publikasikan KPI
                </button>

            </form>
        </section>
    @endif


    {{-- KPI DETAILS --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Rincian Indikator KPI
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Detail capaian setiap indikator berdasarkan data penilaian.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700">
                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>

                {{ $assessment->details->count() }} Indikator
            </span>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left">

                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-200">

                        <th class="w-14 px-4 py-4 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            No.
                        </th>

                        <th class="w-48 px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Kategori
                        </th>

                        <th class="min-w-[240px] px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Indikator KPI
                        </th>

                        <th class="px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Target
                        </th>

                        <th class="px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Aktual
                        </th>

                        <th class="px-4 py-4 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Bobot
                        </th>

                        <th class="px-4 py-4 text-center text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Skor
                        </th>

                        <th class="min-w-[180px] px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Catatan
                        </th>

                    </tr>
                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($assessment->details as $index => $detail)

                        <tr class="align-top transition-colors hover:bg-blue-50/40">

                            {{-- NUMBER --}}
                            <td class="px-4 py-4 text-center text-xs font-semibold text-slate-400">
                                {{ $index + 1 }}
                            </td>


                            {{-- CATEGORY --}}
                            <td class="px-4 py-4">
                                <span class="inline-flex max-w-[190px] rounded-lg bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold leading-relaxed text-slate-600">
                                    {{ $detail->category ?: '-' }}
                                </span>
                            </td>


                            {{-- INDICATOR --}}
                            <td class="px-4 py-4">
                                <p class="text-xs font-bold text-slate-800">
                                    {{ $detail->indicator_code ?? '-' }}
                                </p>

                                <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-600">
                                    {{ $detail->indicator_name ?? '-' }}
                                </p>
                            </td>


                            {{-- TARGET --}}
                            <td class="px-4 py-4">
                                <p class="text-xs font-medium text-slate-600 tabular-nums">
                                    {{ $detail->target_value !== null
                                        ? number_format((float) $detail->target_value, 2)
                                        : '-' }}
                                </p>

                                @if($detail->unit)
                                    <p class="mt-1 text-[10px] text-slate-400">
                                        {{ $detail->unit }}
                                    </p>
                                @endif
                            </td>


                            {{-- ACTUAL --}}
                            <td class="px-4 py-4">
                                <p class="text-xs font-semibold text-slate-800 tabular-nums">
                                    {{ $detail->actual_value !== null
                                        ? number_format((float) $detail->actual_value, 2)
                                        : '-' }}
                                </p>

                                @if($detail->unit)
                                    <p class="mt-1 text-[10px] text-slate-400">
                                        {{ $detail->unit }}
                                    </p>
                                @endif
                            </td>


                            {{-- WEIGHT --}}
                            <td class="px-4 py-4 text-center">
                                <span class="text-xs font-medium text-slate-600 tabular-nums">
                                    {{ $detail->weight !== null
                                        ? number_format((float) $detail->weight, 2)
                                        : '-' }}
                                </span>
                            </td>


                            {{-- SCORE --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex min-w-14 items-center justify-center rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-blue-700 tabular-nums">
                                    {{ $detail->score !== null
                                        ? number_format((float) $detail->score, 2)
                                        : '-' }}
                                </span>
                            </td>


                            {{-- NOTES --}}
                            <td class="px-4 py-4">
                                <p class="max-w-xs whitespace-pre-line text-xs leading-relaxed text-slate-500">
                                    {{ $detail->notes ?: '-' }}
                                </p>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"
                                              stroke-width="1.8"
                                              stroke-linecap="round"/>
                                    </svg>
                                </div>

                                <p class="mt-3 text-sm font-semibold text-slate-700">
                                    Belum Ada Rincian Indikator
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Data detail penilaian belum tersedia.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3">
            <p class="text-[11px] text-slate-500">
                Menampilkan {{ $assessment->details->count() }} indikator KPI.
                Geser tabel ke samping untuk melihat seluruh kolom.
            </p>
        </div>

    </section>


    {{-- GENERAL NOTES --}}
    @if($assessment->notes)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center gap-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M8 6h13M8 12h13M8 18h8M3 6h.01M3 12h.01M3 18h.01"
                              stroke-width="1.8"
                              stroke-linecap="round"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-bold text-slate-800">
                        Catatan Penilaian
                    </h2>
                    <p class="text-xs text-slate-400">
                        Keterangan tambahan untuk assessment ini.
                    </p>
                </div>
            </div>

            <p class="mt-4 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-600">
                {{ $assessment->notes }}
            </p>

        </section>
    @endif


    {{-- FOOTER --}}
    <div class="flex flex-col justify-between gap-2 border-t border-slate-200 py-4 text-[11px] text-slate-400 sm:flex-row">
        <span>
            Departemen Kendali dan Pengukuran Jikong
        </span>

        <span>
            KPI Management System © {{ date('Y') }}
        </span>
    </div>

</div>
@endsection
