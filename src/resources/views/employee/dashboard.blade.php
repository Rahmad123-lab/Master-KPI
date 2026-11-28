<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-slate-800">
                Dashboard
            </h2>

            <p class="mt-0.5 text-xs text-slate-500">
                Departemen Kendali dan Pengukuran · Power Station
            </p>
        </div>
    </x-slot>

    @php
        $statusLabels = [
            'draft' => 'Menunggu Penilaian',
            'verified' => 'Menunggu Persetujuan',
            'published' => 'Sudah Diterbitkan',
        ];

        $statusColors = [
            'draft' => 'bg-amber-100 text-amber-700',
            'verified' => 'bg-blue-100 text-blue-700',
            'published' => 'bg-green-100 text-green-700',
        ];
    @endphp

    <div class="space-y-6">

        {{-- =====================================================
             HEADER DASHBOARD
        ====================================================== --}}

        <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                    Dashboard Overview
                </p>

                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">

                    @if($isDeputy)
                        Dashboard Persetujuan KPI

                    @elseif($isSectionHead)
                        Dashboard Penilaian KPI

                    @else
                        Ringkasan KPI Saya

                    @endif

                </h1>

                <p class="mt-1 text-sm text-slate-500">

                    @if($isDeputy)
                        Pantau dan setujui hasil penilaian KPI karyawan.

                    @elseif($isSectionHead)
                        Kelola penilaian KPI karyawan di bawah tanggung jawab Anda.

                    @else
                        Informasi hasil penilaian dan pencapaian KPI pribadi.

                    @endif

                </p>
            </div>

            <div class="text-xs text-slate-400">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

        </section>


        {{-- =====================================================
             NOTIFICATION
        ====================================================== --}}

        @if(session('success'))

            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>

        @endif


        {{-- =====================================================
             DEPUTY DASHBOARD
        ====================================================== --}}

        @if($isDeputy)

            {{-- STATISTICS --}}

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Penilaian
                    </p>

                    <p class="mt-3 text-3xl font-bold text-slate-900">
                        {{ number_format($statistics['total'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Seluruh penilaian KPI departemen
                    </p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Draft Penilaian
                    </p>

                    <p class="mt-3 text-3xl font-bold text-amber-600">
                        {{ number_format($statistics['draft'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Belum selesai diverifikasi
                    </p>
                </div>

                <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Menunggu Persetujuan
                    </p>

                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ number_format($statistics['pending_approval'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Menunggu keputusan Deputy
                    </p>
                </div>

                <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Sudah Diterbitkan
                    </p>

                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ number_format($statistics['published'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Hasil KPI sudah dapat dilihat karyawan
                    </p>
                </div>

            </section>


            {{-- DEPUTY ACTION --}}

            <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">
                        ✓
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-800">
                        Persetujuan KPI
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Periksa hasil penilaian yang telah diverifikasi Section Head
                        sebelum diterbitkan kepada karyawan.
                    </p>

                    <a href="{{ route('kpi-assessments.index', ['status' => 'verified']) }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                        Buka Persetujuan KPI
                        <span>→</span>

                    </a>

                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">
                        ◷
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-800">
                        Monitoring KPI
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Pantau status penilaian KPI seluruh karyawan departemen.
                    </p>

                    <a href="{{ route('monitoring-kpi.index') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">

                        Buka Monitoring
                        <span>→</span>

                    </a>

                </div>

            </section>


            {{-- PENDING APPROVAL TABLE --}}

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Penilaian Menunggu Persetujuan
                        </h3>

                        <p class="mt-1 text-xs text-slate-500">
                            Penilaian yang telah diverifikasi Section Head.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                        {{ number_format($statistics['pending_approval'] ?? 0) }} Menunggu
                    </span>

                </div>

                @if($latestAssessments->isEmpty())

                    <div class="px-5 py-12 text-center">

                        <p class="text-3xl text-slate-300">✓</p>

                        <p class="mt-3 text-sm font-medium text-slate-600">
                            Tidak ada penilaian yang menunggu persetujuan.
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Penilaian yang sudah diverifikasi akan muncul di sini.
                        </p>

                    </div>

                @else

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-slate-100">

                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Karyawan
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Periode
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Verifikasi
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Status
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach($latestAssessments as $assessment)

                                    <tr class="transition hover:bg-slate-50">

                                        <td class="px-5 py-4">
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $assessment->employee->name ?? '-' }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $assessment->employee->nik ?? '-' }}
                                            </p>
                                        </td>

                                        <td class="px-5 py-4 text-sm text-slate-600">
                                            {{ $assessment->period->period_name ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-slate-600">
                                            {{ $assessment->verified_at?->format('d M Y') ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$assessment->status] ?? 'bg-slate-100 text-slate-600' }}">
                                                {{ $statusLabels[$assessment->status] ?? $assessment->status }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-right">
                                            <a href="{{ route('kpi-assessments.show', $assessment->id) }}"
                                               class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700">

                                                Periksa
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

                <div class="border-t border-slate-100 px-5 py-4">
                    <a href="{{ route('kpi-assessments.index') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Lihat seluruh penilaian →
                    </a>
                </div>

            </section>


        {{-- =====================================================
             SECTION HEAD DASHBOARD
        ====================================================== --}}

        @elseif($isSectionHead)

            {{-- STATISTICS --}}

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Penilaian
                    </p>

                    <p class="mt-3 text-3xl font-bold text-slate-900">
                        {{ number_format($statistics['total'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Penilaian karyawan bawahan
                    </p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Draft
                    </p>

                    <p class="mt-3 text-3xl font-bold text-amber-600">
                        {{ number_format($statistics['draft'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Perlu ditindaklanjuti
                    </p>
                </div>

                <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Menunggu Persetujuan
                    </p>

                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ number_format($statistics['verified'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Sudah diverifikasi
                    </p>
                </div>

                <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Selesai
                    </p>

                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ number_format($statistics['published'] ?? 0) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Sudah diterbitkan
                    </p>
                </div>

            </section>


            {{-- SECTION HEAD ACTION --}}

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Penilaian KPI Karyawan
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Buka daftar penilaian untuk memeriksa dan menyelesaikan
                            penilaian karyawan di bawah tanggung jawab Anda.
                        </p>
                    </div>

                    <a href="{{ route('kpi-assessments.index') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">

                        Buka Penilaian KPI
                        <span>→</span>

                    </a>

                </div>

            </section>


            {{-- SECTION HEAD TABLE --}}

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 p-5">

                    <h3 class="text-base font-bold text-slate-800">
                        Daftar Penilaian Karyawan
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Status penilaian KPI karyawan yang berada di bawah tanggung jawab Anda.
                    </p>

                </div>

                @if($latestAssessments->isEmpty())

                    <div class="px-5 py-12 text-center">

                        <p class="text-3xl text-slate-300">📋</p>

                        <p class="mt-3 text-sm font-medium text-slate-600">
                            Belum ada data penilaian KPI.
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Penilaian akan muncul setelah tersedia untuk karyawan bawahan Anda.
                        </p>

                    </div>

                @else

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-slate-100">

                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Karyawan
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Periode
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Status
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach($latestAssessments as $assessment)

                                    <tr class="transition hover:bg-slate-50">

                                        <td class="px-5 py-4">
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $assessment->employee->name ?? '-' }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $assessment->employee->nik ?? '-' }}
                                            </p>
                                        </td>

                                        <td class="px-5 py-4 text-sm text-slate-600">
                                            {{ $assessment->period->period_name ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$assessment->status] ?? 'bg-slate-100 text-slate-600' }}">
                                                {{ $statusLabels[$assessment->status] ?? $assessment->status }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-right">
                                            <a href="{{ route('kpi-assessments.show', $assessment->id) }}"
                                               class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">

                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

                <div class="border-t border-slate-100 px-5 py-4">
                    <a href="{{ route('kpi-assessments.index') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Lihat seluruh penilaian →
                    </a>
                </div>

            </section>


        {{-- =====================================================
             EMPLOYEE DASHBOARD
        ====================================================== --}}

        @else

            {{-- STATISTICS --}}

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Nilai KPI Terakhir
                    </p>

                    <p class="mt-3 text-3xl font-bold text-slate-900">

                        @if($latestKpi)
                            {{ number_format((float) $latestKpi->total_score, 2, ',', '.') }}
                        @else
                            -
                        @endif

                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Nilai yang sudah diterbitkan
                    </p>

                </div>


                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Predikat Terakhir
                    </p>

                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ $latestKpi->grade ?? '-' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Berdasarkan hasil penilaian
                    </p>

                </div>


                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Status Penilaian
                    </p>

                    @php
                        $employeeStatus = $latestEmployeeAssessment->status ?? null;
                    @endphp

                    <p class="mt-3 text-lg font-bold text-slate-800">
                        {{ $employeeStatus ? ($statusLabels[$employeeStatus] ?? ucfirst($employeeStatus)) : 'Belum Ada' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Status penilaian terbaru
                    </p>

                </div>


                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Riwayat Penilaian
                    </p>

                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ number_format($publishedKpiCount) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Penilaian yang sudah diterbitkan
                    </p>

                </div>

            </section>


            {{-- KPI LAST RESULT --}}

            <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">
                            ▤
                        </div>

                        @if($latestKpi)

                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Sudah Diterbitkan
                            </span>

                        @endif

                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-800">
                        Hasil KPI Terakhir
                    </h3>

                    @if($latestKpi)

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $latestKpi->period->period_name ?? 'Periode KPI' }}
                        </p>

                        <div class="mt-6 flex items-end justify-between gap-4">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">
                                    Nilai Akhir
                                </p>

                                <p class="mt-1 text-4xl font-bold tracking-tight text-slate-900">
                                    {{ number_format((float) $latestKpi->total_score, 2, ',', '.') }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xs font-medium text-slate-400">
                                    Predikat
                                </p>

                                <p class="mt-1 text-3xl font-bold text-blue-600">
                                    {{ $latestKpi->grade ?? '-' }}
                                </p>
                            </div>

                        </div>

                        <a href="{{ route('employee.kpi.show', $latestKpi->id) }}"
                           class="mt-6 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                            Lihat Detail KPI
                            <span>→</span>

                        </a>

                    @else

                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Belum ada penilaian KPI yang diterbitkan untuk akun Anda.
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Hasil penilaian akan tersedia setelah disetujui Deputy Department Head.
                        </p>

                        <a href="{{ route('employee.kpi.index') }}"
                           class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">

                            Lihat Penilaian KPI
                            <span>→</span>

                        </a>

                    @endif

                </div>


                {{-- STATUS PENILAIAN --}}

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">
                        ◷
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-800">
                        Status Proses Penilaian
                    </h3>

                    @if($latestEmployeeAssessment)

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $latestEmployeeAssessment->period->period_name ?? 'Periode KPI' }}
                        </p>

                        <div class="mt-5">

                            <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusColors[$latestEmployeeAssessment->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $statusLabels[$latestEmployeeAssessment->status] ?? ucfirst($latestEmployeeAssessment->status) }}
                            </span>

                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-500">

                            @if($latestEmployeeAssessment->status === 'draft')
                                Penilaian KPI Anda sedang dalam proses oleh Section Head.

                            @elseif($latestEmployeeAssessment->status === 'verified')
                                Penilaian KPI Anda sudah diverifikasi dan sedang menunggu persetujuan akhir Deputy Department Head.

                            @elseif($latestEmployeeAssessment->status === 'published')
                                Penilaian KPI Anda telah selesai dan hasilnya dapat dilihat.

                            @endif

                        </p>

                    @else

                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Belum terdapat data penilaian untuk akun Anda.
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Silakan hubungi Section Head jika periode penilaian sudah dimulai.
                        </p>

                    @endif

                </div>

            </section>


            {{-- EMPLOYEE HISTORY --}}

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Riwayat Penilaian KPI
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Lihat seluruh hasil penilaian KPI yang sudah diterbitkan.
                        </p>
                    </div>

                    <a href="{{ route('employee.kpi.history') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">

                        Lihat Riwayat
                        <span>→</span>

                    </a>

                </div>

                <div class="mt-5 rounded-lg bg-slate-50 p-4">

                    <div class="flex items-center justify-between gap-3">

                        <div>
                            <p class="text-sm font-medium text-slate-700">
                                Total Penilaian Diterbitkan
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Seluruh periode yang telah disetujui
                            </p>
                        </div>

                        <p class="text-2xl font-bold text-blue-600">
                            {{ number_format($publishedKpiCount) }}
                        </p>

                    </div>

                </div>

            </section>

        @endif


        {{-- =====================================================
             FOOTER
        ====================================================== --}}

        <div class="border-t border-slate-200 pt-4">

            <p class="text-xs text-slate-400">
                KPI Kendali & Pengukuran · Power Station · © {{ date('Y') }}
            </p>

        </div>

    </div>

</x-app-layout>
