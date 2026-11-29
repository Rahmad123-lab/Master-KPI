@extends('layouts.app')

@php
    $user = auth()->user();

    $isDeputy = $user
        && $user->position === 'Deputy Department Head'
        && $user->nik === '28B09140472';

    $isSectionHead = $user
        && $user->position === 'Section Head';

    $isAdmin = $user
        && $user->role === 'admin';

    $pageTitle = $isDeputy
        ? 'Review Pengajuan Point'
        : ($isSectionHead
            ? 'Pengajuan Penambahan Point'
            : 'Riwayat Penambahan Point');
@endphp

@section('title', $pageTitle)

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">
                Departemen Kendali dan Pengukuran
            </p>

            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                {{ $pageTitle }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Pengelolaan dan pemantauan pengajuan penambahan point KPI karyawan.
            </p>
        </div>

        @if($isSectionHead)
            <a href="{{ route('kpi-point-requests.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <span class="text-lg">+</span>
                Buat Pengajuan
            </a>
        @endif
    </div>

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Total Pengajuan
                </p>
                <span class="rounded-lg bg-blue-50 p-2 text-blue-600">▤</span>
            </div>

            <p class="mt-3 text-3xl font-bold text-slate-800">
                {{ $requests->total() }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Seluruh data yang dapat Anda akses
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Menunggu Review
                </p>
                <span class="rounded-lg bg-amber-50 p-2 text-amber-600">◷</span>
            </div>

            <p class="mt-3 text-3xl font-bold text-amber-600">
                {{ (clone $requests->getCollection())->where('status', 'submitted')->count() }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Pada halaman ini
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Disetujui
                </p>
                <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600">✓</span>
            </div>

            <p class="mt-3 text-3xl font-bold text-emerald-600">
                {{ (clone $requests->getCollection())->where('status', 'approved')->count() }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Pada halaman ini
            </p>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-800">
                    Daftar Pengajuan
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Menampilkan {{ $requests->count() }} dari {{ $requests->total() }} data
                </p>
            </div>
        </div>

        @if($requests->isEmpty())
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl text-slate-400">
                    ▤
                </div>

                <h3 class="mt-4 font-semibold text-slate-700">
                    Belum Ada Pengajuan
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                    Belum terdapat data pengajuan penambahan point KPI yang dapat ditampilkan.
                </p>

                @if($isSectionHead)
                    <a href="{{ route('kpi-point-requests.create') }}"
                        class="mt-5 inline-flex items-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Buat Pengajuan Pertama
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Pengajuan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Karyawan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Kategori
                            </th>
                            <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Point
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Status
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($requests as $item)
                            @php
                                $statusConfig = [
                                    'draft' => [
                                        'label' => 'Draft',
                                        'class' => 'bg-slate-100 text-slate-600',
                                    ],
                                    'submitted' => [
                                        'label' => 'Menunggu Review',
                                        'class' => 'bg-amber-100 text-amber-700',
                                    ],
                                    'approved' => [
                                        'label' => 'Disetujui',
                                        'class' => 'bg-emerald-100 text-emerald-700',
                                    ],
                                    'rejected' => [
                                        'label' => 'Ditolak',
                                        'class' => 'bg-rose-100 text-rose-700',
                                    ],
                                ];

                                $status = $statusConfig[$item->status] ?? [
                                    'label' => ucfirst($item->status),
                                    'class' => 'bg-slate-100 text-slate-600',
                                ];
                            @endphp

                            <tr class="transition hover:bg-slate-50/70">

                                {{-- REQUEST --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $item->request_number ?? 'Pengajuan #' . $item->id }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $item->event_date?->format('d M Y') ?? '-' }}
                                    </p>

                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-400">
                                        {{ $item->title }}
                                    </p>
                                </td>

                                {{-- EMPLOYEE --}}
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-700">
                                        {{ $item->employee?->name ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->employee?->nik ?? '-' }}
                                    </p>

                                    @if($isDeputy || $isAdmin)
                                        <p class="mt-1 text-xs text-slate-400">
                                            Pengaju: {{ $item->submitter?->name ?? '-' }}
                                        </p>
                                    @endif
                                </td>

                                {{-- CATEGORY --}}
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ $item->rule?->rule_name ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->period?->month_name ?? $item->period?->month ?? '' }}
                                        {{ $item->period?->year ?? '' }}
                                    </p>
                                </td>

                                {{-- POINT --}}
                                <td class="px-5 py-4 text-center">
                                    <p class="font-bold text-slate-800">
                                        {{ number_format((float) $item->proposed_points, 2, ',', '.') }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Diajukan
                                    </p>

                                    @if($item->status === 'approved')
                                        <p class="mt-1 text-xs font-semibold text-emerald-600">
                                            Disetujui:
                                            {{ number_format((float) $item->approved_points, 2, ',', '.') }}
                                        </p>
                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $status['class'] }}">
                                        {{ $status['label'] }}
                                    </span>

                                    @if($item->reviewed_at)
                                        <p class="mt-2 text-xs text-slate-400">
                                            {{ $item->reviewed_at->format('d M Y') }}
                                        </p>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('kpi-point-requests.show', $item->id) }}"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                        Detail
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($requests->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $requests->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- INFORMATION --}}
    @if($isDeputy)
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <p class="text-sm font-semibold text-blue-800">
                Informasi Persetujuan
            </p>
            <p class="mt-1 text-sm text-blue-700">
                Deputy Department Head memiliki kewenangan untuk meninjau,
                menyetujui, atau menolak pengajuan penambahan point KPI.
            </p>
        </div>
    @elseif($isSectionHead)
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <p class="text-sm font-semibold text-blue-800">
                Informasi Pengajuan
            </p>
            <p class="mt-1 text-sm text-blue-700">
                Section Head dapat mengajukan penambahan point KPI untuk karyawan
                yang berada dalam cakupan departemen. Pengajuan harus dikirim
                terlebih dahulu sebelum dapat ditinjau oleh Deputy Department Head.
            </p>
        </div>
    @endif

</div>
@endsection
