@extends('layouts.app')

@section('content')
@php
    $statusConfig = [
        'draft' => [
            'label' => 'Draft',
            'class' => 'bg-slate-100 text-slate-700 border-slate-200',
        ],
        'submitted' => [
            'label' => 'Menunggu Persetujuan',
            'class' => 'bg-amber-50 text-amber-700 border-amber-200',
        ],
        'approved' => [
            'label' => 'Disetujui',
            'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'bg-red-50 text-red-700 border-red-200',
        ],
    ];

    $status = $statusConfig[$pointRequest->status] ?? [
        'label' => ucfirst($pointRequest->status),
        'class' => 'bg-slate-100 text-slate-700 border-slate-200',
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('kpi-point-requests.index') }}"
                   class="transition hover:text-blue-600">
                    Pengajuan Point KPI
                </a>
                <span>/</span>
                <span class="text-blue-600">Detail Pengajuan</span>
            </div>

            <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                KPI POINT REQUEST
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Detail Pengajuan Point KPI
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Informasi pengajuan, bukti pendukung, dan riwayat persetujuan.
            </p>
        </div>

        <a href="{{ route('kpi-point-requests.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
            Kembali ke Daftar
        </a>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="text-sm font-bold text-red-800">
                Terdapat kesalahan pada data:
            </p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- REQUEST SUMMARY --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Nomor Pengajuan
                </p>

                <h2 class="mt-1 font-mono text-lg font-bold text-slate-800">
                    {{ $pointRequest->request_number }}
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Dibuat {{ $pointRequest->created_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-lg border px-4 py-2 text-xs font-bold {{ $status['class'] }}">
                {{ $status['label'] }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-3">
            <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                <p class="text-xs font-medium text-slate-400">
                    Point Diusulkan
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-800">
                    {{ number_format((float) $pointRequest->proposed_points, 2) }}
                </p>
            </div>

            <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                <p class="text-xs font-medium text-slate-400">
                    Point Disetujui
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">
                    @if($pointRequest->status === 'approved')
                        {{ number_format((float) $pointRequest->approved_points, 2) }}
                    @else
                        -
                    @endif
                </p>
            </div>

            <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                <p class="text-xs font-medium text-slate-400">
                    Tanggal Kejadian
                </p>
                <p class="mt-2 text-lg font-bold text-slate-800">
                    {{ $pointRequest->event_date?->format('d M Y') ?? '-' }}
                </p>
            </div>
        </div>
    </section>

    {{-- EMPLOYEE AND REQUEST INFORMATION --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- EMPLOYEE --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">
                Informasi Karyawan Penerima
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Karyawan yang menerima tambahan point KPI.
            </p>

            <div class="mt-5 space-y-4">
                <div>
                    <p class="text-xs text-slate-400">Nama Karyawan</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">
                        {{ $pointRequest->employee->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">NIK</p>
                    <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
                        {{ $pointRequest->employee->nik ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Jabatan</p>
                    <p class="mt-1 text-sm font-medium text-slate-700">
                        {{ $pointRequest->employee->position ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Divisi / Departemen</p>
                    <p class="mt-1 text-sm font-medium text-slate-700">
                        {{ $pointRequest->employee->division ?? '-' }}
                        /
                        {{ $pointRequest->employee->department ?? '-' }}
                    </p>
                </div>
            </div>
        </section>

        {{-- REQUEST INFORMATION --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">
                Informasi Pengajuan
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Kategori dan periode pengajuan point.
            </p>

            <div class="mt-5 space-y-4">
                <div>
                    <p class="text-xs text-slate-400">Judul Pengajuan</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">
                        {{ $pointRequest->title }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Kategori Point</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $pointRequest->rule->rule_name ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        {{ $pointRequest->rule->rule_code ?? '' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Periode KPI</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        @if($pointRequest->period)
                            {{ $pointRequest->period->month_name ?? $pointRequest->period->month }}
                            {{ $pointRequest->period->year }}
                        @else
                            -
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Diajukan Oleh (Section Head)</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $pointRequest->submitter->name ?? '-' }}
                    </p>
                </div>
            </div>
        </section>
    </div>

    {{-- DESCRIPTION --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-sm font-bold text-slate-800">
            Deskripsi dan Alasan Pengajuan
        </h2>

        <div class="mt-4 rounded-lg bg-slate-50 p-5">
            <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pointRequest->description }}</p>
        </div>

        @if($pointRequest->rule?->point_guideline)
            <div class="mt-4 rounded-lg border border-blue-100 bg-blue-50 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-blue-700">
                    Pedoman Kategori
                </p>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-blue-900">{{ $pointRequest->rule->point_guideline }}</p>
            </div>
        @endif
    </section>

    {{-- EVIDENCE --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    Bukti Pendukung
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Dokumen atau dokumentasi yang dilampirkan pada pengajuan.
                </p>
            </div>

            <span class="text-xs font-semibold text-slate-500">
                {{ $pointRequest->evidences->count() }} file
            </span>
        </div>

        @if($pointRequest->evidences->isNotEmpty())
            <div class="mt-5 divide-y divide-slate-100">
                @foreach($pointRequest->evidences as $evidence)
                    <div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center">
                        <div class="flex min-w-0 items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">
                                FILE
                            </div>

                            <div class="min-w-0">
                                <p class="break-all text-sm font-semibold text-slate-800">
                                    {{ $evidence->file_name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $evidence->file_size ? number_format($evidence->file_size / 1024, 1) . ' KB' : '-' }}
                                    ·
                                    Diunggah oleh {{ $evidence->uploader->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('kpi-point-requests.evidences.download', [$pointRequest->id, $evidence->id]) }}"
                           class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                            Unduh Bukti
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-5 rounded-lg border border-dashed border-slate-200 px-5 py-8 text-center">
                <p class="text-sm font-medium text-slate-500">
                    Belum ada bukti pendukung yang dilampirkan.
                </p>
            </div>
        @endif
    </section>

    {{-- REVIEW RESULT --}}
    @if(in_array($pointRequest->status, ['approved', 'rejected']))
        <section class="rounded-xl border {{ $pointRequest->status === 'approved' ? 'border-emerald-200 bg-emerald-50/50' : 'border-red-200 bg-red-50/50' }} p-6">
            <h2 class="text-sm font-bold {{ $pointRequest->status === 'approved' ? 'text-emerald-800' : 'text-red-800' }}">
                Hasil Review Deputy Department Head
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-slate-500">Ditinjau Oleh</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">
                        {{ $pointRequest->reviewer->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Tanggal Review</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $pointRequest->reviewed_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>
            </div>

            @if($pointRequest->review_notes)
                <div class="mt-4 rounded-lg border border-white/70 bg-white p-4">
                    <p class="text-xs font-semibold text-slate-500">
                        Catatan Review
                    </p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pointRequest->review_notes }}</p>
                </div>
            @endif
        </section>
    @endif

    {{-- SUBMIT DRAFT --}}
    @if($canSubmit)
        <section class="rounded-xl border border-blue-200 bg-blue-50/50 p-6">
            <h2 class="text-sm font-bold text-blue-900">
                Kirim Pengajuan untuk Ditinjau
            </h2>

            <p class="mt-1 text-xs leading-relaxed text-blue-800">
                Pastikan seluruh informasi dan bukti pendukung sudah benar.
                Setelah dikirim, pengajuan akan masuk ke antrean Deputy Department Head.
            </p>

            <form action="{{ route('kpi-point-requests.submit', $pointRequest->id) }}"
                  method="POST"
                  class="mt-5"
                  onsubmit="return confirm('Kirim pengajuan ini kepada Deputy Department Head?')">
                @csrf

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                    Kirim Pengajuan
                </button>
            </form>
        </section>
    @endif

    {{-- DEPUTY REVIEW --}}
    @if($canReview)
        <section class="overflow-hidden rounded-xl border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 bg-amber-50 px-6 py-5">
                <h2 class="text-sm font-bold text-amber-900">
                    Review dan Persetujuan
                </h2>

                <p class="mt-1 text-xs text-amber-800">
                    Periksa kelayakan pengajuan sebelum menyetujui atau menolaknya.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">

                {{-- APPROVE FORM --}}
                <div class="rounded-xl border border-emerald-200 p-5">
                    <h3 class="text-sm font-bold text-emerald-800">
                        Setujui Pengajuan
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Tentukan jumlah point final yang diberikan kepada karyawan.
                    </p>

                    <form action="{{ route('kpi-point-requests.approve', $pointRequest->id) }}"
                          method="POST"
                          class="mt-5 space-y-4"
                          onsubmit="return confirm('Apakah Anda yakin menyetujui pengajuan ini?')">
                        @csrf

                        <div>
                            <label for="approved_points"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Point Disetujui <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   id="approved_points"
                                   name="approved_points"
                                   value="{{ old('approved_points', $pointRequest->proposed_points) }}"
                                   min="0.01"
                                   max="100"
                                   step="0.01"
                                   required
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                            @error('approved_points')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="approve_review_notes"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Catatan Persetujuan
                            </label>

                            <textarea id="approve_review_notes"
                                      name="review_notes"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Catatan atau pertimbangan persetujuan..."
                                      class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">{{ old('review_notes') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full rounded-lg bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                            Setujui Pengajuan
                        </button>
                    </form>
                </div>

                {{-- REJECT FORM --}}
                <div class="rounded-xl border border-red-200 p-5">
                    <h3 class="text-sm font-bold text-red-800">
                        Tolak Pengajuan
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Berikan alasan penolakan agar Section Head mengetahui pertimbangannya.
                    </p>

                    <form action="{{ route('kpi-point-requests.reject', $pointRequest->id) }}"
                          method="POST"
                          class="mt-5 space-y-4"
                          onsubmit="return confirm('Apakah Anda yakin menolak pengajuan ini?')">
                        @csrf

                        <div>
                            <label for="reject_review_notes"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Alasan Penolakan <span class="text-red-500">*</span>
                            </label>

                            <textarea id="reject_review_notes"
                                      name="review_notes"
                                      rows="6"
                                      maxlength="2000"
                                      required
                                      placeholder="Tuliskan alasan penolakan secara jelas..."
                                      class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100">{{ old('review_notes') }}</textarea>

                            @error('review_notes')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-lg bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </section>
    @endif

    {{-- ACTIVITY LOG --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-sm font-bold text-slate-800">
            Riwayat Aktivitas Pengajuan
        </h2>

        <p class="mt-1 text-xs text-slate-400">
            Catatan perubahan status dan aktivitas pengajuan.
        </p>

        @if($pointRequest->logs->isNotEmpty())
            <div class="mt-6 space-y-5">
                @foreach($pointRequest->logs->sortBy('created_at') as $log)
                    <div class="relative flex gap-4">
                        <div class="relative flex flex-col items-center">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">
                                {{ $loop->iteration }}
                            </span>

                            @if(!$loop->last)
                                <span class="mt-1 h-full w-px bg-slate-200"></span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1 pb-3">
                            <div class="flex flex-col justify-between gap-1 sm:flex-row sm:items-center">
                                <p class="text-sm font-bold text-slate-800">
                                    {{ $log->new_status ? ucfirst($log->new_status) : 'Aktivitas' }}
                                </p>

                                <p class="text-xs text-slate-400">
                                    {{ $log->created_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>

                            <p class="mt-1 text-xs text-slate-500">
                                Oleh {{ $log->actor->name ?? 'Sistem' }}
                            </p>

                            @if($log->notes)
                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                    {{ $log->notes }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-5 rounded-lg bg-slate-50 p-5 text-center text-sm text-slate-500">
                Belum ada riwayat aktivitas.
            </p>
        @endif
    </section>

</div>
@endsection
