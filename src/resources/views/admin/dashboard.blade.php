<x-app-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                    Dashboard
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Selamat datang, {{ auth()->user()->name }}.
                    Pantau pengelolaan karyawan dan pencapaian KPI departemen.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        {{-- Statistics --}}
        <section>
            <div class="mb-4">
                <h3 class="font-bold text-slate-800">
                    Ringkasan Administrasi
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Informasi karyawan dan penyelesaian penilaian KPI
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Active Employees --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Kepegawaian</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ number_format($totalEmployees ?? 0) }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Karyawan Aktif
                    </p>
                </div>

                {{-- Resigned Employees --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Kepegawaian</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ number_format($totalResigned ?? 0) }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Karyawan Resign
                    </p>
                </div>

                {{-- Assessed --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m5 12 4 4L19 6"/>
                                <circle cx="12" cy="12" r="10"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Penilaian</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ number_format($assessedEmployees ?? 0) }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Sudah Dinilai
                    </p>
                </div>

                {{-- Not Assessed --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 8v4m0 4h.01"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Penilaian</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ number_format($notAssessedEmployees ?? 0) }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Belum Dinilai
                    </p>
                </div>

            </div>
        </section>

        {{-- Active KPI Period --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <div class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Periode KPI
                            </h3>
                            <p class="text-xs text-slate-500">
                                Periode KPI yang sedang berjalan atau disiapkan
                            </p>
                        </div>
                    </div>

                    <h2 class="mt-5 text-2xl font-bold text-slate-800">
                        {{ $activePeriod ?? '-' }}
                    </h2>
                </div>

                <div>
                    @if($periodStatus === 'open')
                        <span class="inline-flex items-center gap-2 rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            Sedang Berjalan
                        </span>
                    @elseif($periodStatus === 'draft')
                        <span class="inline-flex items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                            Draft
                        </span>
                    @else
                        <span class="inline-flex rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500">
                            Belum Ada Periode Aktif
                        </span>
                    @endif
                </div>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">
                            Progres Penilaian
                        </h4>
                        <p class="mt-1 text-xs text-slate-500">
                            Penyelesaian penilaian peserta pada periode ini
                        </p>
                    </div>

                    <span class="text-2xl font-bold text-blue-600">
                        {{ number_format($assessmentProgress ?? 0, 1) }}%
                    </span>
                </div>

                <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full bg-blue-600 transition-all duration-500"
                        style="width: {{ min(100, max(0, $assessmentProgress ?? 0)) }}%">
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap justify-between gap-2 text-xs text-slate-500">
                    <span>
                        {{ number_format($assessedEmployees ?? 0) }}
                        dari
                        {{ number_format($totalParticipants ?? 0) }}
                        peserta selesai
                    </span>

                    <span>
                        {{ number_format($notAssessedEmployees ?? 0) }}
                        belum dinilai
                    </span>
                </div>
            </div>
        </section>

        {{-- Performance and Grade Distribution --}}
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            {{-- Performance Chart --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Grafik Performa KPI
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Rata-rata nilai KPI bulanan berdasarkan hasil penilaian final
                        </p>
                    </div>

                    <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        Siklus KPI {{ $cycleYear ?? 2026 }}
                    </span>
                </div>

                <div class="mt-6 rounded-lg border border-slate-100 p-4">
                    <div class="mb-4">
                        <p class="text-sm font-semibold text-slate-700">
                            Rata-rata Nilai KPI
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            Desember {{ ($cycleYear ?? 2026) - 1 }}
                            – November {{ $cycleYear ?? 2026 }}
                        </p>
                    </div>

                    <div class="relative h-72 w-full">
                        <canvas id="adminKpiPerformanceChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Grade Distribution --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Distribusi Grade
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Sebaran hasil penilaian final siklus KPI {{ $cycleYear ?? 2026 }}
                    </p>
                </div>

                <div class="mt-6">
                    <div class="mb-4 flex items-center justify-between rounded-lg bg-slate-50 p-3">
                        <div>
                            <p class="text-xs text-slate-500">
                                Total penilaian dengan grade
                            </p>
                            <p class="mt-1 text-2xl font-bold text-slate-800">
                                {{ number_format($totalGraded ?? 0) }}
                            </p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-5"/>
                            </svg>
                        </div>
                    </div>

                    @php
                        $gradeItems = [
                            [
                                'grade' => 'A',
                                'label' => 'Sangat Baik',
                                'color' => 'bg-green-500',
                                'value' => $gradeA ?? 0,
                            ],
                            [
                                'grade' => 'B',
                                'label' => 'Baik',
                                'color' => 'bg-blue-500',
                                'value' => $gradeB ?? 0,
                            ],
                            [
                                'grade' => 'C',
                                'label' => 'Cukup',
                                'color' => 'bg-amber-500',
                                'value' => $gradeC ?? 0,
                            ],
                            [
                                'grade' => 'K',
                                'label' => 'Kurang',
                                'color' => 'bg-red-500',
                                'value' => $gradeK ?? 0,
                            ],
                        ];
                    @endphp

                    <div class="space-y-5">
                        @foreach($gradeItems as $grade)
                            @php
                                $gradePercentage = ($totalGraded ?? 0) > 0
                                    ? ($grade['value'] / $totalGraded) * 100
                                    : 0;
                            @endphp

                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-700">
                                            {{ $grade['grade'] }}
                                        </span>

                                        <span class="text-sm text-slate-600">
                                            {{ $grade['label'] }}
                                        </span>
                                    </div>

                                    <div class="text-right">
                                        <span class="text-sm font-semibold text-slate-700">
                                            {{ number_format($grade['value']) }}
                                        </span>
                                        <span class="ml-1 text-xs text-slate-400">
                                            ({{ number_format($gradePercentage, 1) }}%)
                                        </span>
                                    </div>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div
                                        class="{{ $grade['color'] }} h-full rounded-full transition-all duration-500"
                                        style="width: {{ $gradePercentage }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Recent Assessments --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-5">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Penilaian Terbaru
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Sepuluh hasil penilaian terakhir yang telah diverifikasi atau dipublikasikan
                    </p>
                </div>

                <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                    Data Penilaian
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">No.</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">NIK</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Karyawan</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Periode</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Nilai</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Grade</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentAssessments ?? [] as $index => $assessment)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                    {{ $index + 1 }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $assessment->nik }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">
                                    {{ $assessment->employee_name }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $assessment->period }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center font-semibold text-slate-700">
                                    {{ $assessment->score !== null
                                        ? number_format((float) $assessment->score, 2)
                                        : '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    @if($assessment->grade)
                                        <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-slate-100 px-2 font-bold text-slate-700">
                                            {{ $assessment->grade }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    @if($assessment->status === 'published')
                                        <span class="inline-flex rounded-lg bg-green-50 px-2.5 py-1.5 text-xs font-semibold text-green-700">
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700">
                                            Verified
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 0 1 2 2v14H3V5a2 2 0 0 1 2-2Z"/>
                                        </svg>
                                    </div>

                                    <p class="mt-3 font-medium text-slate-600">
                                        Belum ada data penilaian
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Data akan muncul setelah penilaian KPI diverifikasi atau dipublikasikan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Footer --}}
        <div class="border-t border-slate-200 pt-4 text-center text-xs text-slate-400">
            Departemen Kendali dan Pengukuran · Power Station
            · © {{ date('Y') }}
        </div>

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('adminKpiPerformanceChart');

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const labels = @json($monthLabels ?? []);
            const scores = @json($monthlyPerformance ?? []);

            new Chart(canvas, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Rata-rata KPI',
                        data: scores,

                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.10)',

                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,

                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,

                        fill: true,
                        tension: 0.35,

                        spanGaps: false,
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },

                    plugins: {
                        legend: {
                            display: false,
                        },

                        tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            const value = context.parsed.y;

                                            if (value === null || value === undefined) {
                                                return 'Belum ada data penilaian';
                                            }

                                            return 'Rata-rata KPI: ' + Number(value).toFixed(2);
                                        }
                                    }
                                }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            min: 0,
                            max: 110,

                            ticks: {
                                stepSize: 10,
                            },

                            grid: {
                                color: '#f1f5f9',
                            }
                        },

                        x: {
                            grid: {
                                display: false,
                            }
                        }
                    }
                }
            });
        });
    </script>

</x-app-layout>
