
@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();

    $isAdmin = $user && $user->role === 'admin';

    $isDeputy = $user
        && $user->position === 'Deputy Department Head'
        && $user->nik === '28B09140472';

    $isSectionHead = $user
        && $user->position === 'Section Head';

    $isEmployee = !$isAdmin && !$isDeputy && !$isSectionHead;

    $pageTitle = match (true) {
        $isAdmin => 'Monitoring Penambahan Point KPI',
        $isDeputy => 'Review Pengajuan Point KPI',
        $isSectionHead => 'Pengajuan Penambahan Point KPI',
        default => 'Riwayat Penambahan Point KPI',
    };

    $pageDescription = match (true) {
        $isAdmin => 'Monitoring seluruh pengajuan penambahan point KPI Departemen Kendali dan Pengukuran.',
        $isDeputy => 'Periksa dan tinjau seluruh pengajuan penambahan point dari Section Head.',
        $isSectionHead => 'Kelola dan pantau pengajuan penambahan point KPI karyawan departemen.',
        default => 'Riwayat penambahan point KPI yang telah disetujui untuk Anda.',
    };

    $emptyTitle = match (true) {
        $isAdmin => 'Belum ada data pengajuan',
        $isDeputy => 'Belum ada pengajuan untuk ditinjau',
        $isSectionHead => 'Belum ada pengajuan',
        default => 'Belum ada penambahan point',
    };

    $emptyDescription = match (true) {
        $isAdmin => 'Data pengajuan akan ditampilkan di halaman ini.',
        $isDeputy => 'Pengajuan dari Section Head akan muncul di sini setelah dikirim untuk review.',
        $isSectionHead => 'Buat pengajuan apabila terdapat kegiatan atau pencapaian tambahan karyawan.',
        default => 'Point tambahan akan ditampilkan setelah pengajuan disetujui Deputy Department Head.',
    };

    $statusClass = [
        'draft' => 'bg-slate-100 text-slate-700',
        'submitted' => 'bg-amber-100 text-amber-700',
        'approved' => 'bg-green-100 text-green-700',
        'rejected' => 'bg-red-100 text-red-700',
    ];

    $statusLabel = [
        'draft' => 'Draft',
        'submitted' => 'Menunggu Review',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                {{ $pageTitle }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                {{ $pageDescription }}
            </p>
        </div>

        {{-- Create Button: Section Head Only --}}
        @if($isSectionHead)
            <a
                href="{{ route('kpi-point-requests.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <span class="text-lg leading-none">+</span>
                Buat Pengajuan
            </a>
        @endif
    </div>

    {{-- Summary Information --}}
    @if($isDeputy)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                    ✓
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-amber-900">
                        Tugas Review Deputy Department Head
                    </h3>

                    <p class="mt-1 text-sm text-amber-800">
                        Periksa detail kegiatan dan bukti pendukung sebelum menyetujui
                        atau menolak pengajuan. Hanya pengajuan berstatus Menunggu Review
                        yang dapat diproses.
                    </p>
                </div>
            </div>
        </div>
    @elseif($isSectionHead)
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <h3 class="text-sm font-semibold text-blue-900">
                Informasi Pengajuan
            </h3>

            <p class="mt-1 text-sm text-blue-800">
                Anda dapat mengajukan penambahan point untuk seluruh karyawan
                aktif di Departemen Kendali dan Pengukuran. Pengajuan harus
                dikirim untuk mendapatkan persetujuan Deputy Department Head.
            </p>
        </div>
    @elseif($isAdmin)
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="text-sm font-semibold text-slate-800">
                Monitoring Pengajuan
            </h3>

            <p class="mt-1 text-sm text-slate-600">
                Halaman ini digunakan untuk memantau seluruh pengajuan penambahan
                point KPI. Administrator tidak memiliki kewenangan untuk membuat,
                menyetujui, atau menolak pengajuan.
            </p>
        </div>
    @else
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <h3 class="text-sm font-semibold text-blue-900">
                Informasi Point KPI
            </h3>

            <p class="mt-1 text-sm text-blue-800">
                Halaman ini menampilkan penambahan point yang telah disetujui
                untuk Anda oleh Deputy Department Head. Point yang masih dalam
                proses review belum ditampilkan sebagai point yang diterima.
            </p>
        </div>
    @endif

    {{-- Request Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                @if($isDeputy)
                    Daftar Pengajuan untuk Review
                @elseif($isAdmin)
                    Seluruh Data Pengajuan
                @elseif($isSectionHead)
                    Riwayat Pengajuan Saya
                @else
                    Riwayat Point Saya
                @endif
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                @if($isDeputy)
                    Periksa status dan detail setiap pengajuan dari Section Head.
                @elseif($isAdmin)
                    Informasi seluruh pengajuan penambahan point KPI.
                @elseif($isSectionHead)
                    Pengajuan yang dibuat oleh akun Anda.
                @else
                    Daftar point tambahan yang telah disetujui.
                @endif
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3 text-left font-semibold">
                            Nomor
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-left font-semibold">
                            Karyawan
                        </th>

                        @if($isDeputy || $isAdmin)
                            <th class="whitespace-nowrap px-5 py-3 text-left font-semibold">
                                Diajukan Oleh
                            </th>
                        @endif

                        <th class="whitespace-nowrap px-5 py-3 text-left font-semibold">
                            Kegiatan
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-left font-semibold">
                            Periode
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-right font-semibold">
                            Diajukan
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-right font-semibold">
                            Disetujui
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-center font-semibold">
                            Status
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-center font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($requests as $item)
                        <tr class="transition hover:bg-slate-50">

                            {{-- Request Number --}}
                            <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-700">
                                {{ $item->request_number }}
                            </td>

                            {{-- Employee --}}
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">
                                <div class="font-medium">
                                    {{ $item->employee->name ?? '-' }}
                                </div>

                                @if($isDeputy || $isAdmin)
                                    <div class="mt-1 text-xs text-slate-500">
                                        {{ $item->employee->nik ?? '-' }}
                                    </div>
                                @endif
                            </td>

                            {{-- Submitter --}}
                            @if($isDeputy || $isAdmin)
                                <td class="whitespace-nowrap px-5 py-3 text-slate-700">
                                    <div class="font-medium">
                                        {{ $item->submitter->name ?? '-' }}
                                    </div>

                                    <div class="mt-1 text-xs text-slate-500">
                                        Section Head
                                    </div>
                                </td>
                            @endif

                            {{-- Activity --}}
                            <td class="min-w-52 px-5 py-3">
                                <div class="font-medium text-slate-800">
                                    {{ $item->title }}
                                </div>

                                <div class="mt-1 text-xs text-slate-500">
                                    {{ $item->rule->rule_name ?? '-' }}
                                </div>
                            </td>

                            {{-- Period --}}
                            <td class="whitespace-nowrap px-5 py-3 text-slate-600">
                                {{ $item->period->period_name ?? '-' }}
                            </td>

                            {{-- Proposed Points --}}
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">
                                {{ number_format((float) $item->proposed_points, 2, ',', '.') }}
                            </td>

                            {{-- Approved Points --}}
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                @if($item->approved_points !== null && $item->status === 'approved')
                                    <span class="font-semibold text-green-700">
                                        {{ number_format((float) $item->approved_points, 2, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                @php
                                    $currentStatusClass = $statusClass[$item->status]
                                        ?? 'bg-slate-100 text-slate-700';

                                    $currentStatusLabel = $statusLabel[$item->status]
                                        ?? ucfirst($item->status);
                                @endphp

                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $currentStatusClass }}">
                                    {{ $currentStatusLabel }}
                                </span>
                            </td>

                            {{-- Action --}}
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <a
                                    href="{{ route('kpi-point-requests.show', $item->id) }}"
                                    class="font-semibold text-blue-600 transition hover:text-blue-800"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td
                                colspan="{{ ($isDeputy || $isAdmin) ? 9 : 8 }}"
                                class="px-5 py-12 text-center"
                            >
                                <div class="mb-3 text-4xl text-slate-300">
                                    📋
                                </div>

                                <p class="font-semibold text-slate-700">
                                    {{ $emptyTitle }}
                                </p>

                                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                                    {{ $emptyDescription }}
                                </p>

                                @if($isSectionHead)
                                    <a
                                        href="{{ route('kpi-point-requests.create') }}"
                                        class="mt-4 inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                                    >
                                        + Buat Pengajuan
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($requests->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $requests->links() }}
            </div>
        @endif

    </div>

    {{-- Bottom Information --}}
    @if($isDeputy)
        <div class="rounded-xl border border-amber-100 bg-amber-50 p-4">
            <h3 class="text-sm font-semibold text-amber-900">
                Ketentuan Persetujuan
            </h3>

            <p class="mt-1 text-sm text-amber-800">
                Persetujuan dan penolakan penambahan point KPI hanya dapat dilakukan
                oleh Deputy Department Head yang berwenang. Point yang disetujui
                dicatat sebagai point tambahan terpisah dari penilaian KPI rutin.
            </p>
        </div>
    @elseif($isEmployee)
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <h3 class="text-sm font-semibold text-blue-900">
                Informasi Penambahan Point
            </h3>

            <p class="mt-1 text-sm text-blue-800">
                Point tambahan yang ditampilkan merupakan point yang telah
                disetujui Deputy Department Head. Penambahan point ini dicatat
                terpisah dari nilai KPI rutin.
            </p>
        </div>
    @elseif($isSectionHead)
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <h3 class="text-sm font-semibold text-blue-900">
                Alur Pengajuan
            </h3>

            <p class="mt-1 text-sm text-blue-800">
                Pengajuan yang telah dikirim akan diperiksa oleh Deputy Department Head.
                Pastikan informasi kegiatan dan bukti pendukung sudah lengkap.
            </p>
        </div>
    @endif

</div>
@endsection
