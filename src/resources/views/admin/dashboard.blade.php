<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Dashboard
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Departemen Kendali dan Pengukuran
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Welcome Section -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#172B4D] to-[#24518A] p-6 text-white shadow-sm">
            <div class="relative z-10">
                <p class="text-sm text-blue-200">
                    Administrator Panel
                </p>

                <h3 class="mt-2 text-2xl font-bold">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h3>

                <p class="mt-2 max-w-xl text-sm text-blue-100">
                    Pantau, kelola, dan evaluasi pencapaian Key Performance Indicator
                    karyawan Departemen Kendali dan Pengukuran.
                </p>

                <div class="mt-5 inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-xs text-blue-50">
                    <span class="h-2 w-2 rounded-full bg-green-400"></span>
                    Administrator Aktif
                </div>
            </div>

            <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
            <div class="absolute -right-4 -bottom-32 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
        </div>

        <!-- Statistics -->
        <div>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Ringkasan KPI
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Ikhtisar pengelolaan penilaian karyawan
                    </p>
                </div>

                <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                    Tahun {{ date('Y') }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <!-- Total Employees -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Karyawan</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ $totalEmployees ?? 0 }}
                    </p>
                    <p class="mt-1 text-sm text-slate-500">Total Karyawan</p>
                </div>

                <!-- Active Period -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Periode</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ $activePeriod ?? '-' }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Periode KPI
                    </p>

                    @if(!empty($periodStatus))
                        <span class="mt-3 inline-flex rounded-lg px-3 py-1.5 text-xs font-semibold
                            {{ $periodStatus === 'open'
                                ? 'bg-green-50 text-green-700'
                                : 'bg-amber-50 text-amber-700' }}">
                            {{ $periodStatus === 'open' ? 'Sedang Berjalan' : 'Draft' }}
                        </span>
                    @else
                        <span class="mt-3 inline-flex rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                            Belum Ada Periode
                        </span>
                    @endif
                </div>

                <!-- Assessed -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="m5 12 4 4L19 6"/>
                                <circle cx="12" cy="12" r="10"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Penilaian</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ $assessedEmployees ?? 0 }}
                    </p>
                    <p class="mt-1 text-sm text-slate-500">Sudah Dinilai</p>
                </div>

                <!-- Not Assessed -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4m0 4h.01"/>
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400">Penilaian</span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">
                        {{ $notAssessedEmployees ?? 0 }}
                    </p>
                    <p class="mt-1 text-sm text-slate-500">Belum Dinilai</p>
                </div>

            </div>
        </div>


        <!-- Assessment Progress -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Progres Penilaian KPI
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Penyelesaian penilaian peserta periode {{ $activePeriod }}
                    </p>
                </div>

                <span class="text-2xl font-bold text-blue-600">
                    {{ $assessmentProgress ?? 0 }}%
                </span>
            </div>

            <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-blue-600 transition-all duration-500"
                    style="width: {{ min(100, $assessmentProgress ?? 0) }}%">
                </div>
            </div>

            <div class="mt-3 flex justify-between text-xs text-slate-500">
                <span>
                    {{ $assessedEmployees ?? 0 }} dari {{ $totalParticipants ?? 0 }} peserta selesai
                </span>
                <span>
                    {{ $notAssessedEmployees ?? 0 }} belum dinilai
                </span>
            </div>
        </div>
        <!-- END Assessment Progress -->


        <!-- Charts and Grade Distribution -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            <!-- Performance Chart -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Grafik Performa KPI
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Rata-rata pencapaian KPI per bulan
                        </p>
                    </div>

                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">
                        Tahun {{ date('Y') }}
                    </span>
                </div>

                <!-- Chart Container -->
                <div class="mt-8 rounded-lg border border-slate-200 bg-white p-4">

                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-slate-700">
                                Rata-rata Nilai KPI
                            </p>
                            <p class="text-xs text-slate-400">
                                Perkembangan nilai bulanan karyawan
                            </p>
                        </div>

                        <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                            Tahun {{ date('Y') }}
                        </span>
                    </div>

                    <div class="relative h-72 w-full">
                        <canvas id="kpiPerformanceChart"></canvas>
                    </div>

                </div>

            </div>
            <!-- END Performance Chart -->

            <!-- Grade Distribution -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <h3 class="font-bold text-slate-800">
                    Distribusi Grade
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Sebaran hasil penilaian karyawan
                </p>

                <div class="mt-6 space-y-5">

                    @foreach([
                        ['grade' => 'A', 'label' => 'Sangat Baik', 'color' => 'bg-green-500', 'value' => $gradeA ?? 0],
                        ['grade' => 'B', 'label' => 'Baik', 'color' => 'bg-blue-500', 'value' => $gradeB ?? 0],
                        ['grade' => 'C', 'label' => 'Cukup', 'color' => 'bg-amber-500', 'value' => $gradeC ?? 0],
                        ['grade' => 'K', 'label' => 'Kurang', 'color' => 'bg-red-500', 'value' => $gradeK ?? 0],
                    ] as $grade)

                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-700">
                                        {{ $grade['grade'] }}
                                    </span>

                                    <span class="text-xs text-slate-600">
                                        {{ $grade['label'] }}
                                    </span>
                                </div>

                                <span class="text-sm font-semibold text-slate-700">
                                    {{ $grade['value'] }}
                                </span>
                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div
                                    class="{{ $grade['color'] }} h-full rounded-full"
                                    style="width: {{ ($totalGraded ?? 0) > 0 ? ($grade['value'] / $totalGraded) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                    @endforeach

                </div>
            </div>
            <!-- END Grade Distribution -->

        </div>

        <!-- Recent Assessment Table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-6">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Penilaian Terbaru
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Daftar hasil penilaian KPI karyawan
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
                            <th class="px-6 py-4 font-semibold">No.</th>
                            <th class="px-6 py-4 font-semibold">NIK</th>
                            <th class="px-6 py-4 font-semibold">Nama Karyawan</th>
                            <th class="px-6 py-4 font-semibold">Periode</th>
                            <th class="px-6 py-4 font-semibold">Nilai</th>
                            <th class="px-6 py-4 font-semibold">Grade</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($recentAssessments ?? [] as $index => $assessment)

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $assessment->nik }}
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ $assessment->employee_name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $assessment->period }}
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    {{ $assessment->score }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $assessment->grade }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($assessment->status === 'published')
                                        <span class="rounded-lg bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                            Published
                                        </span>
                                    @else
                                        <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                            Verified
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <p class="font-medium text-slate-500">
                                        Belum ada data penilaian
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Data akan muncul setelah penilaian KPI diimpor atau dimasukkan.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const canvas = document.getElementById('kpiPerformanceChart');

            if (!canvas) return;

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

                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,

                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,

                        fill: true,
                        tension: 0.35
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
                            callbacks: {
                                label: function (context) {
                                    return 'Nilai KPI: ' + context.parsed.y;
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
                                stepSize: 10
                            },

                            grid: {
                                color: '#f1f5f9'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

        });
    </script>

</x-app-layout>
