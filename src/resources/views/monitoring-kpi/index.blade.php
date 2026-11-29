<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-slate-800">
                Monitoring KPI Departemen
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                Departemen Kendali dan Pengukuran · Power Station
            </p>
        </div>
    </x-slot>

    @php
        $maxGradeCount = max(
            (int) $gradeSummary->max('total_assessments'),
            1
        );

        $maxAssessorCount = max(
            (int) $sectionHeadSummary->max('total_assessments'),
            1
        );

        $selectedPeriodName = $selectedPeriod
            ? optional($periods->firstWhere('id', $selectedPeriod))->period_name
            : 'Semua Periode';
    @endphp

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                    Department Performance
                </p>

                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Monitoring KPI
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Pemantauan hasil penilaian KPI karyawan yang telah dipublikasikan.
                </p>
            </div>

            <div class="text-xs text-slate-400">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </section>

        {{-- PERIOD FILTER --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <form action="{{ route('monitoring-kpi.index') }}"
                  method="GET"
                  class="flex flex-col gap-4 sm:flex-row sm:items-end">

                <div class="w-full sm:max-w-xs">
                    <label for="period_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Filter Periode KPI
                    </label>

                    <select name="period_id"
                            id="period_id"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">Semua Periode</option>

                        @foreach($periods as $period)
                            <option value="{{ $period->id }}"
                                @selected((string) $selectedPeriod === (string) $period->id)>
                                {{ $period->period_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('monitoring-kpi.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>

                    <a href="{{ route('monitoring-kpi.export', request()->only('period_id')) }}"
                       style="background-color: #15803d; color: #ffffff;"
                       class="inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold shadow-sm transition hover:opacity-90">

                        <svg class="h-5 w-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v3h16v-3"/>
                        </svg>

                        Export Excel
                    </a>
                </div>
            </form>

            <p class="mt-3 text-xs text-slate-400">
                Periode yang ditampilkan:
                <span class="font-semibold text-slate-600">
                    {{ $selectedPeriodName }}
                </span>
            </p>
        </section>

        {{-- STATISTICS --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Assessments --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Penilaian Dipublikasikan
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format($totalAssessments) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Total hasil penilaian yang dipublikasikan
                </p>
            </div>

            {{-- Total Employees --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Telah Dinilai
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.4M15 20v-2a6 6 0 00-12 0v2m9-13a3 3 0 11-6 0 3 3 0 016 0zm7 2a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format($totalEmployees) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Jumlah karyawan unik yang dinilai
                </p>
            </div>

            {{-- Average Score --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Rata-rata Nilai KPI
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 19V5m0 14h16M7 15l4-4 3 2 5-7"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format((float) $averageScore, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Rata-rata seluruh hasil penilaian
                </p>
            </div>

            {{-- Highest Score --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Nilai Tertinggi
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 3l2.5 5.5 6 .7-4.4 4.1 1.2 5.9L12 16.2l-5.3 3 1.2-5.9L3.5 9.2l6-.7L12 3z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format((float) $highestScore, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Nilai KPI tertinggi pada data terpilih
                </p>
            </div>

        </section>

        {{-- MONTHLY TREND --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="mb-6">
                <h3 class="text-base font-bold text-slate-800">
                    Tren Hasil Penilaian KPI
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Perkembangan rata-rata nilai KPI berdasarkan periode penilaian.
                </p>
            </div>

            @if($monthlyTrend->isEmpty())

                <div class="flex min-h-48 flex-col items-center justify-center text-center">
                    <p class="text-sm font-semibold text-slate-600">
                        Belum ada data penilaian yang dipublikasikan.
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Grafik akan muncul setelah penilaian KPI dipublikasikan.
                    </p>
                </div>

            @else

                <div class="relative h-80 w-full">
                    <canvas id="monthlyKpiChart"></canvas>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400">
                        Grafik menggunakan rata-rata nilai dari penilaian berstatus published.
                    </p>
                </div>

            @endif

        </section>

        @if($monthlyTrend->isNotEmpty())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const canvas = document.getElementById('monthlyKpiChart');

                    if (!canvas || !window.Chart) {
                        return;
                    }

                    const labels = {{ Illuminate\Support\Js::from(
                        $monthlyTrend->pluck('month_label')->values()
                    ) }};

                    const scoreData = {{ Illuminate\Support\Js::from(
                        $monthlyTrend->pluck('average_score')->values()
                    ) }};

                    const assessmentData = {{ Illuminate\Support\Js::from(
                        $monthlyTrend->pluck('total_assessments')->values()
                    ) }};

                    new window.Chart(canvas, {
                        type: 'line',

                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Rata-rata Nilai KPI',
                                data: scoreData,
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.10)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.35,
                                pointRadius: 5,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#2563eb',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2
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
                                    backgroundColor: '#172B4D',
                                    padding: 12,
                                    callbacks: {
                                        label: function(context) {
                                            const index = context.dataIndex;
                                            const score = Number(context.raw).toLocaleString('id-ID');

                                            return [
                                                'Rata-rata Nilai: ' + score,
                                                'Jumlah Penilaian: ' + assessmentData[index]
                                            ];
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
                                        color: '#64748b'
                                    }
                                },

                                y: {
                                    beginAtZero: true,
                                    suggestedMax: 100,
                                    ticks: {
                                        color: '#64748b'
                                    },
                                    title: {
                                        display: true,
                                        text: 'Nilai KPI'
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
        @endif

        {{-- GRADE AND ASSESSOR SUMMARY --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- GRADE SUMMARY --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Distribusi Predikat KPI
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Sebaran hasil penilaian berdasarkan predikat.
                    </p>
                </div>

                @forelse($gradeSummary as $grade)

                    @php
                        $percentage = (
                            $grade->total_assessments / $maxGradeCount
                        ) * 100;
                    @endphp

                    <div class="mb-5 last:mb-0">

                        <div class="mb-2 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $grade->grade }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ number_format($grade->total_assessments) }} penilaian
                                </p>
                            </div>

                            <p class="whitespace-nowrap text-sm font-bold text-slate-800">
                                {{ number_format((float) $grade->average_score, 2, ',', '.') }}
                                <span class="text-xs font-normal text-slate-400">rata-rata</span>
                            </p>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-blue-600 transition-all"
                                 style="width: {{ $percentage }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="py-10 text-center">
                        <p class="text-sm font-medium text-slate-500">
                            Belum ada data predikat.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- ASSESSOR SUMMARY --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Rekap Section Head
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Rekap penilaian berdasarkan Section Head yang melakukan penilaian.
                    </p>
                </div>

                @forelse($sectionHeadSummary as $sectionHead)

                    @php
                        $percentage = (
                            $sectionHead->total_assessments / $maxAssessorCount
                        ) * 100;
                    @endphp

                    <div class="mb-5 last:mb-0">

                        <div class="mb-2 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $sectionHead->name }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ number_format($sectionHead->total_assessments) }} penilaian
                                    · {{ number_format($sectionHead->total_employees) }} karyawan
                                </p>
                            </div>

                            <p class="whitespace-nowrap text-sm font-bold text-slate-800">
                                {{ number_format((float) $sectionHead->average_score, 2, ',', '.') }}
                                <span class="text-xs font-normal text-slate-400">rata-rata</span>
                            </p>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-indigo-600 transition-all"
                                 style="width: {{ $percentage }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="py-10 text-center">
                        <p class="text-sm font-medium text-slate-500">
                            Belum ada data Section Head.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

        {{-- EMPLOYEE RANKING --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5">
                <h3 class="text-base font-bold text-slate-800">
                    Ranking Hasil Penilaian Karyawan
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Urutan karyawan berdasarkan rata-rata nilai KPI pada periode yang dipilih.
                </p>
            </div>

            @if($employeeSummary->isEmpty())

                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-medium text-slate-500">
                        Belum ada hasil penilaian karyawan.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Ranking
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Karyawan
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    NIK
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Jabatan
                                </th>
                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Penilaian
                                </th>
                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Predikat
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Rata-rata Nilai
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach($employeeSummary as $index => $employee)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4 text-sm font-semibold text-slate-500">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $employee->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $employee->department }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $employee->nik }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $employee->position }}
                                    </td>

                                    <td class="px-5 py-4 text-center text-sm text-slate-600">
                                        {{ number_format($employee->total_assessments) }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                            {{ $employee->latest_grade ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <span class="inline-flex rounded-lg bg-green-50 px-3 py-1.5 text-sm font-bold text-green-700">
                                            {{ number_format((float) $employee->average_score, 2, ',', '.') }}
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

            @endif

        </section>

        {{-- PUBLISHED ASSESSMENT HISTORY --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5">
                <h3 class="text-base font-bold text-slate-800">
                    Riwayat Publikasi Penilaian
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Daftar hasil penilaian KPI yang telah dipublikasikan kepada karyawan.
                </p>
            </div>

            @if($latestAssessments->isEmpty())

                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-medium text-slate-500">
                        Belum ada riwayat publikasi penilaian.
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
                                    NIK
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Periode
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Assessor
                                </th>
                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Predikat
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Nilai KPI
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Dipublikasikan
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach($latestAssessments as $item)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $item->employee->name ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $item->employee->nik ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $item->period->period_name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-600">
                                        {{ $item->assessor->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                            {{ $item->grade ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <span class="text-sm font-bold text-green-700">
                                            {{ number_format((float) $item->total_score, 2, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $item->published_at?->format('d M Y H:i') ?? '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $latestAssessments->links() }}
                </div>

            @endif

        </section>

        {{-- FOOTER --}}
        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-400">
                Departemen Kendali dan Pengukuran · Power Station · © {{ date('Y') }}
            </p>
        </div>

    </div>

</x-app-layout>
