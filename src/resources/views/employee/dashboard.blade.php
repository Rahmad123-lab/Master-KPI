
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Dashboard</h2>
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

        $statistics = $statistics ?? [];
        $latestAssessments = $latestAssessments ?? collect();
        $monthlyHistory = collect($monthlyHistory ?? []);
        $monthlyChart = $monthlyChart ?? ['labels' => [], 'values' => []];
        $chartYears = collect($chartYears ?? []);
        $chartYear = (int) ($chartYear ?? 2026);

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        /*
         * Ringkasan performa dihitung dari data bulanan
         * yang sudah disiapkan Controller.
         */
        $availableHistory = $monthlyHistory
            ->filter(fn ($item) => $item['score'] !== null)
            ->values();

        $highest = $availableHistory->sortByDesc('score')->first();
        $lowest = $availableHistory->sortBy('score')->first();

        $latestTrend = $monthlyHistory
            ->filter(fn ($item) => $item['difference'] !== null)
            ->last();

        $performanceSummary = [
            'highest' => $highest ? [
                'score' => $highest['score'],
                'month' => $monthNames[$highest['month']],
                'year' => $highest['year'],
            ] : null,

            'lowest' => $lowest ? [
                'score' => $lowest['score'],
                'month' => $monthNames[$lowest['month']],
                'year' => $lowest['year'],
            ] : null,

            'latest_trend' => $latestTrend ? [
                'difference' => $latestTrend['difference'],
                'direction' => $latestTrend['difference'] > 0
                    ? 'up'
                    : ($latestTrend['difference'] < 0 ? 'down' : 'equal'),
                'previous_month' => 'Bulan sebelumnya',
                'current_month' => $monthNames[$latestTrend['month']]
                    . ' ' . $latestTrend['year'],
            ] : null,
        ];

        /*
         * Susun ulang data tabel sesuai siklus Desember-November.
         * chartYear adalah tahun akhir siklus.
         */
        $monthlyHistoryRows = $monthlyHistory->keyBy(
            fn ($item) => sprintf('%04d-%02d', $item['year'], $item['month'])
        );

        $fiscalMonths = [];

        $fiscalMonths[] = [
            'year' => $chartYear - 1,
            'month' => 12,
        ];

        for ($month = 1; $month <= 11; $month++) {
            $fiscalMonths[] = [
                'year' => $chartYear,
                'month' => $month,
            ];
        }
    @endphp

    <div class="space-y-6">

        {{-- HEADER DASHBOARD --}}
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

        {{-- NOTIFICATION --}}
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

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Penilaian</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">
                        {{ number_format($statistics['total'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Seluruh penilaian departemen</p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Draft</p>
                    <p class="mt-3 text-3xl font-bold text-amber-600">
                        {{ number_format($statistics['draft'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Belum diverifikasi</p>
                </div>

                <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Menunggu Persetujuan</p>
                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ number_format($statistics['pending_approval'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Menunggu persetujuan Deputy</p>
                </div>

                <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Sudah Diterbitkan</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ number_format($statistics['published'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Penilaian selesai</p>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">✓</div>
                    <h3 class="mt-5 text-lg font-bold text-slate-800">Persetujuan KPI</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Periksa hasil penilaian yang telah diverifikasi Section Head sebelum diterbitkan kepada karyawan.
                    </p>
                    <a href="{{ route('kpi-assessments.index', ['status' => 'verified']) }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Buka Persetujuan KPI →
                    </a>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">◷</div>
                    <h3 class="mt-5 text-lg font-bold text-slate-800">Monitoring KPI</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Pantau status penilaian KPI seluruh karyawan departemen.
                    </p>
                    <a href="{{ route('monitoring-kpi.index') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Buka Monitoring →
                    </a>
                </div>
            </section>

            {{-- TABEL PERSETUJUAN DEPUTY --}}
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
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Karyawan</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Periode</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Verifikasi</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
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

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Penilaian</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">
                        {{ number_format($statistics['total'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Penilaian karyawan bawahan</p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Draft</p>
                    <p class="mt-3 text-3xl font-bold text-amber-600">
                        {{ number_format($statistics['draft'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Perlu ditindaklanjuti</p>
                </div>

                <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Menunggu Persetujuan</p>
                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ number_format($statistics['verified'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Sudah diverifikasi</p>
                </div>

                <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Selesai</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ number_format($statistics['published'] ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Sudah diterbitkan</p>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Penilaian KPI Karyawan</h3>
                        <p class="mt-2 text-sm text-slate-500">
                            Kelola penilaian karyawan di bawah tanggung jawab Anda.
                        </p>
                    </div>
                    <a href="{{ route('kpi-assessments.index') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                        Buka Penilaian KPI →
                    </a>
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 p-5">
                    <h3 class="text-base font-bold text-slate-800">Daftar Penilaian Karyawan</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Status penilaian KPI karyawan di bawah tanggung jawab Anda.
                    </p>
                </div>

                @if($latestAssessments->isEmpty())
                    <div class="px-5 py-12 text-center">
                        <p class="text-3xl text-slate-300">📋</p>
                        <p class="mt-3 text-sm font-medium text-slate-600">
                            Belum ada data penilaian KPI.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Karyawan</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Periode</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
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

            {{-- KARTU RINGKASAN --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Nilai KPI Terakhir</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">
                        {{ $latestKpi ? number_format((float) $latestKpi->total_score, 2, ',', '.') : '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Nilai yang sudah diterbitkan</p>
                </div>

                <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Rata-rata KPI</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ ($averageKpiCount ?? 0) > 0 ? number_format((float) $averageKpi, 2, ',', '.') : '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Dari {{ number_format($averageKpiCount ?? 0) }} periode
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Predikat Terakhir</p>
                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ $latestKpi->grade ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Berdasarkan hasil penilaian</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Status Penilaian</p>
                    @php
                        $employeeStatus = $latestEmployeeAssessment->status ?? null;
                    @endphp
                    <p class="mt-3 text-lg font-bold text-slate-800">
                        {{ $employeeStatus ? ($statusLabels[$employeeStatus] ?? ucfirst($employeeStatus)) : 'Belum Ada' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Status penilaian terbaru</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Riwayat Penilaian</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">
                        {{ number_format($publishedKpiCount ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Penilaian yang sudah diterbitkan</p>
                </div>

            </section>

            {{-- GRAFIK KPI --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Grafik Performa KPI</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Rata-rata pencapaian KPI per bulan
                        </p>
                    </div>

                    <form method="GET" action="{{ url()->current() }}"
                          class="flex items-center gap-2">
                        <label for="chart_year" class="text-xs font-medium text-slate-500">
                            Siklus
                        </label>
                        <select name="chart_year" id="chart_year"
                                onchange="this.form.submit()"
                                class="rounded-lg border-slate-200 bg-slate-50 py-2 pl-3 pr-8 text-sm font-semibold text-blue-700 focus:border-blue-500 focus:ring-blue-500">
                            @forelse($chartYears as $year)
                                <option value="{{ $year }}" @selected((int) $chartYear === (int) $year)>
                                    {{ $year - 1 }}–{{ $year }}
                                </option>
                            @empty
                                <option value="{{ $chartYear }}">
                                    {{ $chartYear - 1 }}–{{ $chartYear }}
                                </option>
                            @endforelse
                        </select>
                    </form>
                </div>

                <div class="mt-5 rounded-xl border border-slate-200 p-4 sm:p-5">
                    <div class="mb-4">
                        <h4 class="text-sm font-bold text-slate-800">Rata-rata Nilai KPI</h4>
                        <p class="mt-1 text-xs text-slate-400">
                            Siklus Desember {{ $chartYear - 1 }} – November {{ $chartYear }}
                        </p>
                    </div>

                    <div id="employeeKpiChartContainer" class="relative h-64 w-full sm:h-80">
                        <canvas id="employeeKpiMonthlyChart"
                                role="img"
                                aria-label="Grafik performa KPI bulanan karyawan"></canvas>
                    </div>

                    <div id="employeeKpiChartEmpty" class="hidden py-12 text-center">
                        <div class="text-3xl text-slate-300">📊</div>
                        <p class="mt-3 text-sm font-semibold text-slate-600">Belum ada data KPI</p>
                        <p class="mt-1 text-xs text-slate-400">
                            Belum ada penilaian yang diterbitkan pada siklus ini.
                        </p>
                    </div>
                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Grafik menampilkan penilaian yang sudah diterbitkan.
                    Bulan tanpa penilaian tidak dihitung sebagai nilai nol.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-5 text-xs text-slate-500">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                        <span>Nilai meningkat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                        <span>Nilai menurun</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                        <span>Nilai tetap / pembanding belum tersedia</span>
                    </div>
                </div>
            </section>

            {{-- RINGKASAN PERFORMA --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Nilai Tertinggi</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">↑</span>
                    </div>
                    @if($performanceSummary['highest'])
                        <p class="mt-3 text-3xl font-bold text-green-600">
                            {{ number_format($performanceSummary['highest']['score'], 2, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $performanceSummary['highest']['month'] }} {{ $performanceSummary['highest']['year'] }}
                        </p>
                    @else
                        <p class="mt-3 text-2xl font-bold text-slate-300">-</p>
                        <p class="mt-1 text-xs text-slate-400">Belum ada data penilaian</p>
                    @endif
                </div>

                <div class="rounded-xl border border-red-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Nilai Terendah</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600">↓</span>
                    </div>
                    @if($performanceSummary['lowest'])
                        <p class="mt-3 text-3xl font-bold text-red-600">
                            {{ number_format($performanceSummary['lowest']['score'], 2, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $performanceSummary['lowest']['month'] }} {{ $performanceSummary['lowest']['year'] }}
                        </p>
                    @else
                        <p class="mt-3 text-2xl font-bold text-slate-300">-</p>
                        <p class="mt-1 text-xs text-slate-400">Belum ada data penilaian</p>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Perubahan Terakhir</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">↗</span>
                    </div>
                    @if($performanceSummary['latest_trend'])
                        @php
                            $trend = $performanceSummary['latest_trend'];
                            $trendColor = match($trend['direction']) {
                                'up' => 'text-green-600',
                                'down' => 'text-red-600',
                                default => 'text-blue-600',
                            };
                            $trendSymbol = $trend['direction'] === 'up' ? '+' : '';
                        @endphp
                        <p class="mt-3 text-3xl font-bold {{ $trendColor }}">
                            {{ $trendSymbol }}{{ number_format($trend['difference'], 2, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $trend['previous_month'] }} ke {{ $trend['current_month'] }}
                        </p>
                    @else
                        <p class="mt-3 text-2xl font-bold text-slate-300">-</p>
                        <p class="mt-1 text-xs text-slate-400">Belum ada dua bulan pembanding</p>
                    @endif
                </div>
            </section>

            {{-- TABEL RIWAYAT KPI BULANAN --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Riwayat KPI Bulanan</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Rekap nilai dan predikat KPI berdasarkan siklus Desember–November.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                        Siklus {{ $chartYear - 1 }}–{{ $chartYear }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Bulan</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">KPI Score</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Grade</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Perubahan</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Detail</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach($fiscalMonths as $fiscalMonth)
                                @php
                                    $periodKey = sprintf(
                                        '%04d-%02d',
                                        $fiscalMonth['year'],
                                        $fiscalMonth['month']
                                    );

                                    $history = $monthlyHistoryRows->get($periodKey);

                                    $score = $history['score'] ?? null;
                                    $grade = $history['grade'] ?? null;
                                    $difference = $history['difference'] ?? null;
                                    $assessmentId = $history['assessment_id'] ?? null;
                                @endphp

                                <tr class="transition hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $monthNames[$fiscalMonth['month']] }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $fiscalMonth['year'] }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($score !== null)
                                            <span class="text-sm font-bold text-slate-800">
                                                {{ number_format((float) $score, 2, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-sm text-slate-400">Belum tersedia</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($grade)
                                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                {{ $grade }}
                                            </span>
                                        @else
                                            <span class="text-sm text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($difference !== null)
                                            <span class="text-sm font-semibold {{ $difference > 0 ? 'text-green-600' : ($difference < 0 ? 'text-red-600' : 'text-blue-600') }}">
                                                {{ $difference > 0 ? '+' : '' }}{{ number_format((float) $difference, 2, ',', '.') }}
                                            </span>
                                            <span class="ml-1 text-xs text-slate-400">poin</span>
                                        @else
                                            <span class="text-sm text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        @if($assessmentId)
                                            <a href="{{ route('employee.kpi.show', $assessmentId) }}"
                                               class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-blue-600 transition hover:border-blue-200 hover:bg-blue-50">
                                                Lihat Detail →
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400">Belum tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    <a href="{{ route('employee.kpi.history') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Lihat seluruh riwayat KPI →
                    </a>
                </div>
            </section>

            {{-- HASIL KPI TERAKHIR DAN STATUS --}}
            <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">▤</div>
                    <h3 class="mt-5 text-lg font-bold text-slate-800">Hasil KPI Terakhir</h3>

                    @if($latestKpi)
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $latestKpi->period->period_name ?? 'Periode KPI' }}
                        </p>

                        <div class="mt-6 flex items-end justify-between gap-4">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Nilai Akhir</p>
                                <p class="mt-1 text-4xl font-bold tracking-tight text-slate-900">
                                    {{ number_format((float) $latestKpi->total_score, 2, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-medium text-slate-400">Predikat</p>
                                <p class="mt-1 text-3xl font-bold text-blue-600">
                                    {{ $latestKpi->grade ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('employee.kpi.show', $latestKpi->id) }}"
                           class="mt-6 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                            Lihat Detail KPI →
                        </a>
                    @else
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Belum ada penilaian KPI yang diterbitkan untuk akun Anda.
                        </p>
                        <p class="mt-2 text-xs text-slate-400">
                            Hasil penilaian akan tersedia setelah disetujui Deputy Department Head.
                        </p>
                        <a href="{{ route('employee.kpi.index') }}"
                           class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Lihat Penilaian KPI →
                        </a>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">◷</div>
                    <h3 class="mt-5 text-lg font-bold text-slate-800">Status Proses Penilaian</h3>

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

            {{-- RIWAYAT PENILAIAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Riwayat Penilaian KPI</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Lihat seluruh hasil penilaian KPI yang sudah diterbitkan.
                        </p>
                    </div>

                    <a href="{{ route('employee.kpi.history') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Lihat Riwayat →
                    </a>
                </div>

                <div class="mt-5 rounded-lg bg-slate-50 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-700">Total Penilaian Diterbitkan</p>
                            <p class="mt-1 text-xs text-slate-400">Seluruh periode yang telah disetujui</p>
                        </div>
                        <p class="text-2xl font-bold text-blue-600">
                            {{ number_format($publishedKpiCount ?? 0) }}
                        </p>
                    </div>
                </div>
            </section>

        @endif

        {{-- FOOTER --}}
        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-400">
                Departemen Kendali dan Pengukuran · Power Station · © {{ date('Y') }}
            </p>
        </div>
    </div>

    {{-- CHART JS: hanya digunakan di dashboard karyawan --}}
    @if(!$isDeputy && !$isSectionHead)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const canvas = document.getElementById('employeeKpiMonthlyChart');
                const emptyState = document.getElementById('employeeKpiChartEmpty');
                const chartContainer = document.getElementById('employeeKpiChartContainer');

                if (!canvas) return;

                const labels = @json($monthlyChart['labels'] ?? []);
                const values = @json($monthlyChart['values'] ?? []);

                const hasData = values.some(value =>
                    value !== null && value !== undefined
                );

                if (!hasData) {
                    chartContainer?.classList.add('hidden');
                    emptyState?.classList.remove('hidden');
                    return;
                }

                if (typeof Chart === 'undefined') {
                    console.error('Chart.js gagal dimuat.');
                    return;
                }

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Nilai KPI',
                            data: values,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.10)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.35,
                            spanGaps: false,

                            segment: {
                                borderColor: function (context) {
                                    const previous = context.p0.parsed.y;
                                    const current = context.p1.parsed.y;

                                    if (previous === null || current === null) {
                                        return '#2563eb';
                                    }

                                    if (current > previous) return '#16a34a';
                                    if (current < previous) return '#ef4444';

                                    return '#2563eb';
                                }
                            },

                            pointBackgroundColor: function (context) {
                                const index = context.dataIndex;
                                const current = values[index];

                                if (current == null || index === 0 || values[index - 1] == null) {
                                    return '#2563eb';
                                }

                                const previous = values[index - 1];

                                if (current > previous) return '#16a34a';
                                if (current < previous) return '#ef4444';

                                return '#2563eb';
                            },

                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 7
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 12,
                                cornerRadius: 8,

                                callbacks: {
                                    label: function (context) {
                                        const current = context.parsed.y;

                                        if (current === null) {
                                            return 'Tidak ada penilaian';
                                        }

                                        return 'Nilai KPI: ' + Number(current).toFixed(2);
                                    },

                                    afterLabel: function (context) {
                                        const index = context.dataIndex;
                                        const current = values[index];

                                        if (
                                            index === 0 ||
                                            current == null ||
                                            values[index - 1] == null
                                        ) {
                                            return 'Belum ada pembanding bulan sebelumnya';
                                        }

                                        const difference = current - values[index - 1];

                                        if (difference > 0) {
                                            return 'Naik +' + difference.toFixed(2) + ' poin';
                                        }

                                        if (difference < 0) {
                                            return 'Turun ' + difference.toFixed(2) + ' poin';
                                        }

                                        return 'Tetap (0,00 poin)';
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 12
                                    }
                                },
                                border: {
                                    display: false
                                }
                            },

                            y: {
                                beginAtZero: true,
                                suggestedMax: 100,
                                ticks: {
                                    stepSize: 10,
                                    color: '#64748b'
                                },
                                grid: {
                                    color: '#e2e8f0'
                                },
                                border: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif

</x-app-layout>
