<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-slate-800">
                Riwayat KPI
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                Departemen Kendali dan Pengukuran · Power Station
            </p>
        </div>
    </x-slot>

    @php
        $gradeColor = function ($grade) {
            return match (strtoupper((string) $grade)) {
                'A' => 'bg-green-100 text-green-700 ring-green-200',
                'B' => 'bg-blue-100 text-blue-700 ring-blue-200',
                'C' => 'bg-amber-100 text-amber-700 ring-amber-200',
                'D', 'E' => 'bg-red-100 text-red-700 ring-red-200',
                default => 'bg-slate-100 text-slate-600 ring-slate-200',
            };
        };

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

        $formatPeriod = function ($period) use ($monthNames) {
            if (!$period) {
                return '-';
            }

            return $period->period_name
                ?: (($monthNames[(int) $period->month] ?? '-')
                    . ' ' . $period->year);
        };
    @endphp

    <div class="space-y-6">

        {{-- PAGE INTRODUCTION --}}
        <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                    Performance Archive
                </p>

                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Riwayat Penilaian KPI
                </h1>

                <p class="mt-1 max-w-2xl text-sm text-slate-500">
                    Arsip hasil penilaian KPI yang telah dipublikasikan
                    untuk setiap periode dan tahun.
                </p>
            </div>

            <a href="{{ route('employee.kpi.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                <span aria-hidden="true">←</span>
                Penilaian Saya
            </a>
        </section>

        {{-- SUMMARY --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- TOTAL PENILAIAN --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Total Penilaian Dipublikasikan
                </p>

                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ number_format($assessments->total()) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Jumlah data sesuai filter yang dipilih
                </p>
            </div>

            {{-- RATA-RATA KPI --}}
            <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Rata-rata KPI
                </p>

                <p class="mt-3 text-3xl font-bold tracking-tight text-blue-600 tabular-nums">
                    {{ $averageScore !== null
                        ? number_format((float) $averageScore, 2, '.', ',')
                        : '-' }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Dari {{ number_format($averageCount) }} periode dengan nilai
                </p>
            </div>

            {{-- TAHUN TERSEDIA --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Tahun Tersedia
                </p>

                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ $years->count() }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Tahun yang memiliki penilaian dipublikasikan
                </p>
            </div>

        </section>

        {{-- YEAR FILTER --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET"
                  action="{{ route('employee.kpi.history') }}"
                  class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="w-full sm:max-w-xs">
                    <label for="year"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Filter Tahun
                    </label>

                    <select name="year"
                            id="year"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">Semua Tahun</option>

                        @foreach($years as $year)
                            <option value="{{ $year }}"
                                @selected((string) request('year') === (string) $year)>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Terapkan
                    </button>

                    <a href="{{ route('employee.kpi.history') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        {{-- MONTHLY KPI PERFORMANCE CHART --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="text-base font-bold text-slate-800">
                        Grafik Performa KPI
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Rata-rata pencapaian KPI per bulan
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600">
                    Tahun {{ $chartYear }}
                </span>

            </div>

            <div class="mt-6 rounded-xl border border-slate-200 p-4 sm:p-5">

                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h4 class="text-sm font-bold text-slate-800">
                            Rata-rata Nilai KPI
                        </h4>

                        <p class="mt-1 text-xs text-slate-400">
                            Perkembangan nilai bulanan karyawan
                        </p>
                    </div>

                    <span class="inline-flex w-fit rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                        Tahun {{ $chartYear }}
                    </span>

                </div>

                <div class="relative h-64 w-full sm:h-80">
                    <canvas id="employeeKpiMonthlyChart"
                            aria-label="Grafik perkembangan nilai KPI bulanan"
                            role="img"></canvas>
                </div>

                <div id="kpiChartEmpty"
                     class="hidden py-10 text-center">
                    <p class="text-sm font-medium text-slate-600">
                        Belum ada data KPI untuk tahun ini.
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Grafik akan muncul setelah penilaian diterbitkan.
                    </p>
                </div>

            </div>

            <p class="mt-3 text-xs text-slate-400">
                Catatan: Bulan tanpa penilaian tidak dihitung sebagai nilai nol.
                Grafik hanya menggunakan hasil KPI yang telah dipublikasikan.
            </p>

        </section>

        {{-- HISTORY TABLE --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5">
                <h3 class="text-base font-bold text-slate-800">
                    Arsip Penilaian
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Daftar hasil KPI berdasarkan periode penilaian.
                </p>
            </div>

            @if($assessments->isEmpty())

                <div class="px-5 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <span class="text-2xl">KPI</span>
                    </div>

                    <h4 class="mt-4 text-sm font-bold text-slate-700">
                        Belum Ada Riwayat Penilaian
                    </h4>

                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                        Belum terdapat hasil penilaian KPI yang dipublikasikan
                        untuk akun Anda pada tahun yang dipilih.
                    </p>

                    @if(request()->filled('year'))
                        <a href="{{ route('employee.kpi.history') }}"
                           class="mt-4 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-800">
                            Tampilkan semua tahun
                        </a>
                    @endif
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    No.
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Periode
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Total Nilai
                                </th>

                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Grade
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Tanggal Publikasi
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach($assessments as $index => $assessment)
                                <tr class="transition hover:bg-slate-50">

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-400">
                                        {{ $assessments->firstItem() + $index }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $formatPeriod($assessment->period) }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Tahun {{ $assessment->period?->year ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <span class="text-sm font-bold tabular-nums text-slate-800">
                                            {{ $assessment->total_score !== null
                                                ? number_format((float) $assessment->total_score, 2)
                                                : '-' }}
                                        </span>
                                        <span class="text-xs text-slate-400">/ 100</span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="inline-flex min-w-9 justify-center rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $gradeColor($assessment->grade) }}">
                                            {{ $assessment->grade ?: '-' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500">
                                        {{ $assessment->published_at?->translatedFormat('d F Y') ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a href="{{ route('employee.kpi.show', $assessment->id) }}"
                                           class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 transition hover:text-blue-800">
                                            Lihat Detail
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $assessments->links() }}
                </div>

            @endif

        </section>

        {{-- INFORMATION --}}
        <section class="rounded-xl border border-blue-100 bg-blue-50/50 p-5">
            <div class="flex gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                    <span class="font-bold">i</span>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-slate-800">
                        Informasi Riwayat KPI
                    </h4>

                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                        Riwayat menampilkan hasil penilaian KPI yang telah
                        diverifikasi dan dipublikasikan oleh sistem.
                        Karyawan dapat melihat nilai, grade, grafik perkembangan,
                        dan riwayat penilaian untuk setiap periode yang tersedia.
                    </p>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-400">
                Departemen Kendali dan Pengukuran · Power Station · © {{ date('Y') }}
            </p>
        </div>

    </div>

    {{-- CHART.JS --}}
    @once
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    @endonce

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('employeeKpiMonthlyChart');
            const emptyState = document.getElementById('kpiChartEmpty');

            if (!canvas) {
                return;
            }

            const labels = @json($monthlyChart['labels'] ?? []);
            const values = @json($monthlyChart['values'] ?? []);

            const hasData = values.some(value => value !== null && value !== undefined);

            if (!hasData) {
                canvas.parentElement.classList.add('hidden');
                emptyState.classList.remove('hidden');
                return;
            }

            if (typeof Chart === 'undefined') {
                console.error('Chart.js belum berhasil dimuat.');
                return;
            }

            new Chart(canvas, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Rata-rata Nilai KPI',

                        data: values,

                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.10)',

                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,

                        spanGaps: false,

                        pointRadius: 4,
                        pointHoverRadius: 6,

                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,

                        pointHoverBackgroundColor: '#1d4ed8',
                        pointHoverBorderColor: '#ffffff',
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
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',

                            padding: 12,
                            cornerRadius: 8,

                            callbacks: {
                                label: function (context) {
                                    if (context.parsed.y === null) {
                                        return 'Tidak ada penilaian';
                                    }

                                    return 'Nilai KPI: ' +
                                        Number(context.parsed.y).toFixed(2);
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false,
                            },

                            ticks: {
                                color: '#64748b',
                                font: {
                                    size: 12,
                                }
                            },

                            border: {
                                display: false,
                            }
                        },

                        y: {
                            beginAtZero: true,
                            suggestedMax: 100,

                            ticks: {
                                stepSize: 10,
                                color: '#64748b',
                                font: {
                                    size: 12,
                                }
                            },

                            grid: {
                                color: '#e2e8f0',
                                drawTicks: false,
                            },

                            border: {
                                display: false,
                            }
                        }
                    }
                }
            });
        });
    </script>

</x-app-layout>
