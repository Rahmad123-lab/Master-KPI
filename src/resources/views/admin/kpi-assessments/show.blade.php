@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="transition hover:text-blue-600">
                    Dashboard
                </a>
            @else
                <span>Dashboard</span>
            @endif

            <span>/</span>

            <a href="{{ auth()->user()->isAdmin()
                ? route('admin.kpi-assessments.index')
                : route('kpi-assessments.index') }}"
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
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M4 5h16v14H4zM8 9h8M8 13h5"
                              stroke-width="1.8"
                              stroke-linecap="round"/>
                    </svg>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">
                        KPI Management System
                    </p>

                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                        Detail Penilaian KPI
                    </h1>

                    <p class="mt-1 text-xs text-slate-400">
                        Informasi dan proses persetujuan hasil penilaian.
                    </p>
                </div>
            </div>

            <a href="{{ auth()->user()->isAdmin()
                ? route('admin.kpi-assessments.index')
                : route('kpi-assessments.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">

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
    </div>


    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path d="m5 12 4 4L19 6"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>

            <p class="text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </p>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-medium text-red-700">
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


    {{-- EMPLOYEE INFORMATION --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
            <h2 class="text-sm font-bold text-slate-800">
                Informasi Karyawan
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Identitas karyawan yang dinilai.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-3">

            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-600">
                    {{ strtoupper(substr($assessment->employee?->name ?? '?', 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Nama Karyawan
                    </p>

                    <p class="mt-1 truncate text-sm font-bold text-slate-800">
                        {{ $assessment->employee?->name ?? 'Karyawan tidak ditemukan' }}
                    </p>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Nomor Induk Karyawan
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->employee?->nik ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Periode Penilaian
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->period?->period_name ?? '-' }}
                </p>
            </div>

        </div>
    </section>


    {{-- SCORE SUMMARY --}}
    <section>

        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-800">
                Ringkasan Hasil Penilaian
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Rekapitulasi hasil KPI karyawan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            {{-- BASE SCORE --}}
            <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">
                    Nilai Dasar
                </p>

                <p class="mt-3 text-3xl font-bold text-slate-800 tabular-nums">
                    {{ $assessment->base_score !== null
                        ? number_format((float) $assessment->base_score, 2)
                        : '-' }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-slate-400"></div>
            </div>

            {{-- TOTAL SCORE --}}
            <div class="relative overflow-hidden rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">
                    Nilai Akhir
                </p>

                <p class="mt-3 text-3xl font-bold text-blue-600 tabular-nums">
                    {{ $assessment->total_score !== null
                        ? number_format((float) $assessment->total_score, 2)
                        : '-' }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
            </div>

            {{-- GRADE --}}
            <div class="relative overflow-hidden rounded-xl border border-indigo-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">
                    Predikat
                </p>

                <p class="mt-3 text-3xl font-bold text-indigo-600">
                    {{ $assessment->grade ?? '-' }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-indigo-500"></div>
            </div>

            {{-- DETAIL COUNT --}}
            <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">
                    Jumlah Indikator
                </p>

                <p class="mt-3 text-3xl font-bold text-slate-800 tabular-nums">
                    {{ $assessment->details->count() }}
                </p>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-slate-400"></div>
            </div>

        </div>
    </section>


    {{-- ASSESSMENT STATUS --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Status Penilaian
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Informasi tahapan pengelolaan penilaian KPI.
                </p>
            </div>

            <div>
                @if($assessment->status === 'draft')
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Draft
                    </span>

                @elseif($assessment->status === 'verified')
                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        Menunggu Persetujuan Deputy
                    </span>

                @elseif($assessment->status === 'revision')
                    <span class="inline-flex items-center gap-2 rounded-full bg-orange-50 px-4 py-2 text-xs font-bold text-orange-700">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                        Perlu Revisi
                    </span>

                @elseif($assessment->status === 'published')
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Published
                    </span>

                @else
                    <span class="rounded-full bg-slate-100 px-4 py-2 text-xs font-bold text-slate-600">
                        {{ ucfirst($assessment->status) }}
                    </span>
                @endif
            </div>

        </div>


        {{-- VERIFICATION INFORMATION --}}
        <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Diverifikasi Oleh
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->verifier?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Waktu Verifikasi
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->verified_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

        </div>


        {{-- PUBLICATION INFORMATION --}}
        <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Dipublikasikan Oleh
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->publisher?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Waktu Publikasi
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-700">
                    {{ $assessment->published_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

        </div>

    </section>


    {{-- REVISION INFORMATION --}}
    @if($assessment->status === 'revision' && $assessment->revision_reason)

        <section class="rounded-xl border border-orange-200 bg-orange-50 p-5">

            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M12 9v4m0 4h.01M10.3 3.9 1.9 18a2 2 0 0 0 1.7 3h16.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="text-sm font-bold text-orange-800">
                        Penilaian Memerlukan Revisi
                    </h2>

                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-orange-800">
                        {{ $assessment->revision_reason }}
                    </p>

                    <p class="mt-3 text-xs text-orange-600">
                        Dikembalikan oleh:
                        {{ $assessment->returnedBy?->name ?? 'Deputy Department Head' }}

                        @if($assessment->returned_at)
                            · {{ $assessment->returned_at->format('d M Y, H:i') }}
                        @endif
                    </p>
                </div>
            </div>

        </section>

    @endif


    {{-- KPI APPROVAL ACTIONS --}}

    {{-- SECTION HEAD VERIFICATION / RESUBMISSION --}}
    @if(
        auth()->user()->isKpiSectionHead()
        && in_array($assessment->status, ['draft', 'revision'], true)
    )

        <section class="rounded-xl border border-amber-200 bg-amber-50 p-5">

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

                <div>
                    <h2 class="text-sm font-bold text-slate-800">
                        {{ $assessment->status === 'revision'
                            ? 'Kirim Ulang Penilaian KPI'
                            : 'Verifikasi Penilaian KPI' }}
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        @if($assessment->status === 'revision')
                            Periksa kembali seluruh rincian penilaian berdasarkan catatan revisi Deputy Department Head.
                            Setelah diperbaiki, kirim ulang penilaian untuk mendapatkan persetujuan akhir.
                        @else
                            Pastikan nilai dan seluruh rincian indikator sudah diperiksa sebelum penilaian diteruskan kepada Deputy Department Head.
                        @endif
                    </p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('kpi-assessments.verify', $assessment->id) }}"
                  class="mt-5"
                  onsubmit="return confirm('Apakah Anda yakin ingin mengirim penilaian KPI ini kepada Deputy Department Head?')">

                @csrf

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                    {{ $assessment->status === 'revision'
                        ? 'Kirim Ulang Penilaian'
                        : 'Verifikasi KPI' }}
                </button>

            </form>

        </section>

    @endif


    {{-- DEPUTY FINAL APPROVAL --}}
    @if(
        auth()->user()->isKpiDeputyApprover()
        && $assessment->status === 'verified'
    )

        <section class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">

            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M5 12.5 10 17l9-10"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-bold text-slate-800">
                        Persetujuan Akhir KPI
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Penilaian ini telah diverifikasi oleh Section Head.
                        Periksa hasil penilaian sebelum menyetujui atau mengembalikannya untuk revisi.
                    </p>
                </div>
            </div>


            {{-- RETURN FOR REVISION --}}
            <form method="POST"
                  action="{{ route('kpi-assessments.return', $assessment->id) }}"
                  class="mt-5 rounded-xl border border-orange-200 bg-white p-4"
                  onsubmit="return confirm('Kembalikan penilaian ini kepada Section Head untuk direvisi?')">

                @csrf

                <label for="revision_reason"
                       class="block text-xs font-bold text-slate-700">
                    Alasan Pengembalian / Revisi
                </label>

                <p class="mt-1 text-xs text-slate-400">
                    Jelaskan bagian penilaian yang perlu diperbaiki.
                </p>

                <textarea
                    id="revision_reason"
                    name="reason"
                    rows="4"
                    minlength="5"
                    maxlength="5000"
                    required
                    class="mt-3 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100"
                    placeholder="Tuliskan alasan dan bagian penilaian yang perlu diperbaiki...">{{ old('reason') }}</textarea>

                @error('reason')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                <button type="submit"
                        class="mt-3 inline-flex items-center justify-center gap-2 rounded-xl border border-orange-300 bg-orange-50 px-5 py-3 text-xs font-bold text-orange-700 transition hover:bg-orange-100">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M9 14 4 9l5-5M4 9h11a5 5 0 0 1 0 10h-2"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                    Kembalikan untuk Revisi
                </button>

            </form>


            {{-- PUBLISH ASSESSMENT --}}
            <form method="POST"
                  action="{{ route('kpi-assessments.publish', $assessment->id) }}"
                  class="mt-4"
                  onsubmit="return confirm('Publikasikan hasil KPI ini kepada karyawan? Tindakan ini akan mengubah status menjadi Published.')">

                @csrf

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M5 12.5 10 17l9-10"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                    Publikasikan KPI
                </button>

            </form>

        </section>

    @endif


    {{-- WORKFLOW HISTORY --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="text-sm font-bold text-slate-800">
                Riwayat Proses Penilaian
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Catatan aktivitas pengajuan, pengembalian, pengiriman ulang, dan persetujuan KPI.
            </p>
        </div>

        <div class="space-y-5">

            @forelse($assessment->reviews as $review)

                <div class="flex gap-3">

                    <div class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full
                        {{ $review->action === 'approved'
                            ? 'bg-emerald-100 text-emerald-600'
                            : ($review->action === 'returned'
                                ? 'bg-orange-100 text-orange-600'
                                : 'bg-blue-100 text-blue-600') }}">

                        @if($review->action === 'approved')
                            <svg class="h-4 w-4"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"
                                      stroke-width="2"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        @elseif($review->action === 'returned')
                            <svg class="h-4 w-4"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path d="M9 14 4 9l5-5M4 9h11a5 5 0 0 1 0 10h-2"
                                      stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        @else
                            <svg class="h-4 w-4"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"
                                      stroke-width="2"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        @endif

                    </div>

                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center justify-between gap-2">

                            <p class="text-xs font-bold text-slate-800">
                                {{ match($review->action) {
                                    'submitted' => 'Penilaian Dikirim',
                                    'resubmitted' => 'Penilaian Dikirim Ulang',
                                    'returned' => 'Penilaian Dikembalikan untuk Revisi',
                                    'approved' => 'Penilaian Disetujui',
                                    default => ucfirst($review->action),
                                } }}
                            </p>

                            <span class="text-[10px] text-slate-400">
                                {{ $review->created_at?->format('d M Y, H:i') ?? '-' }}
                            </span>

                        </div>

                        <p class="mt-1 text-xs text-slate-600">
                            Oleh {{ $review->actor?->name ?? 'Pengguna tidak tersedia' }}
                        </p>

                        @if($review->notes)
                            <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-slate-500">
                                {{ $review->notes }}
                            </p>
                        @endif

                    </div>

                </div>

            @empty

                <div class="rounded-xl border border-dashed border-slate-200 py-8 text-center">
                    <p class="text-xs font-medium text-slate-500">
                        Belum ada riwayat proses penilaian.
                    </p>
                </div>

            @endforelse

        </div>

    </section>


    {{-- KPI DETAILS --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Rincian Indikator KPI
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Detail capaian setiap indikator berdasarkan data penilaian.
                </p>
            </div>

            <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700">
                {{ $assessment->details->count() }} Indikator
            </span>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[1100px] text-left">

                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-200">

                        <th class="px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            No.
                        </th>

                        <th class="px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Kategori
                        </th>

                        <th class="px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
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

                        <th class="px-4 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Catatan
                        </th>

                    </tr>
                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($assessment->details as $index => $detail)

                        <tr class="align-top transition hover:bg-blue-50/30">

                            <td class="px-4 py-4 text-xs font-medium text-slate-400">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="inline-flex max-w-[220px] rounded-lg bg-slate-100 px-2.5 py-1.5 text-[10px] font-semibold leading-relaxed text-slate-600">
                                    {{ $detail->category ?: '-' }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <p class="text-xs font-bold text-slate-800">
                                    {{ $detail->indicator_code ?? '-' }}
                                </p>

                                <p class="mt-1 max-w-xs text-xs leading-relaxed text-slate-600">
                                    {{ $detail->indicator_name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4 text-xs text-slate-600">
                                {{ $detail->target_value !== null
                                    ? number_format((float) $detail->target_value, 2)
                                    : '-' }}

                                {{ $detail->unit }}
                            </td>

                            <td class="px-4 py-4 text-xs font-semibold text-slate-700">
                                {{ $detail->actual_value !== null
                                    ? number_format((float) $detail->actual_value, 2)
                                    : '-' }}

                                {{ $detail->unit }}
                            </td>

                            <td class="px-4 py-4 text-center text-xs text-slate-500">
                                {{ $detail->weight !== null
                                    ? number_format((float) $detail->weight, 2)
                                    : '-' }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                <span class="font-bold text-slate-800">
                                    {{ $detail->score !== null
                                        ? number_format((float) $detail->score, 2)
                                        : '-' }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <p class="max-w-xs whitespace-pre-line text-xs leading-relaxed text-slate-500">
                                    {{ $detail->notes ?: '-' }}
                                </p>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">

                                <p class="text-sm font-semibold text-slate-700">
                                    Belum ada rincian indikator KPI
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
    </section>


    {{-- GENERAL NOTES --}}
    @if($assessment->notes)

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <h2 class="text-sm font-bold text-slate-800">
                Catatan Penilaian
            </h2>

            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                {{ $assessment->notes }}
            </p>

        </section>

    @endif


    {{-- FOOTER --}}
    <div class="flex flex-col justify-between gap-2 pb-2 text-[11px] text-slate-400 sm:flex-row">

        <span>
            Departemen Kendali dan Pengukuran Jikong
        </span>

        <span>
            KPI Management System © {{ date('Y') }}
        </span>

    </div>

</div>
@endsection
