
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
        $maxCategoryPoints = max(
            (float) $categorySummary->max('total_points'),
            1
        );

        $maxSectionPoints = max(
            (float) $sectionHeadSummary->max('total_points'),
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
                    Pemantauan penambahan point KPI seluruh karyawan departemen.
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

            {{-- Terapkan Filter --}}
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Terapkan Filter
            </button>

            {{-- Reset Filter --}}
            <a href="{{ route('monitoring-kpi.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Reset
            </a>

            {{-- Export Excel --}}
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
        Periode aktif:
        <span class="font-semibold text-slate-600">
            {{ $selectedPeriodName }}
        </span>
    </p>

</section>


        {{-- STATISTICS --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Point --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Total Point Disetujui
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 8c-1.5 0-3 .7-3 2s1.5 2 3 2 3 1 3 2-1.5 2-3 2m0-8V6m0 2v8m0 2v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format((float) $totalApprovedPoints, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Akumulasi point yang disetujui
                </p>
            </div>


            {{-- Total Employees --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Penerima
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.4M15 20v-2a6 6 0 00-12 0v2m9-13a3 3 0 11-6 0 3 3 0 016 0zm7 2a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format($totalEmployees) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Karyawan memperoleh point
                </p>
            </div>


            {{-- Total Requests --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Pengajuan Disetujui
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format($totalRequests) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Total transaksi disetujui
                </p>
            </div>


            {{-- Section Heads --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Section Head Pengaju
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M16 18l2 2 4-4M12 14a4 4 0 100-8 4 4 0 000 8zm-8 6v-1a8 8 0 0116 0v1"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format($totalSectionHeads) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Section Head dengan pengajuan disetujui
                </p>
            </div>

        </section>


        
        {{-- MONTHLY POINT TREND --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800">
                        Tren Penambahan Point KPI
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Perkembangan point yang disetujui berdasarkan bulan kegiatan.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    Total Point Disetujui
                </span>
            </div>

            @if($monthlyTrend->isEmpty())

                <div class="flex min-h-48 flex-col items-center justify-center text-center">
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.7"
                                d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-slate-600">
                        Belum ada data tren point.
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Grafik akan muncul setelah terdapat pengajuan yang disetujui.
                    </p>
                </div>

            @else

                <div class="relative h-80 w-full">
                    <canvas id="monthlyPointChart"></canvas>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400">
                        Data hanya mencakup pengajuan berstatus disetujui.
                    </p>
                </div>

            @endif

        </section>

        @if($monthlyTrend->isNotEmpty())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const canvas = document.getElementById('monthlyPointChart');

                    if (!canvas || !window.Chart) {
                        return;
                    }

                    const labels = {{ Illuminate\Support\Js::from(
                        $monthlyTrend->pluck('month_label')->values()
                    ) }};

                    const pointData = {{ Illuminate\Support\Js::from(
                        $monthlyTrend->pluck('total_points')->values()
                    ) }};

                    const requestData = {{ Illuminate\Support\Js::from(
                        $monthlyTrend->pluck('total_requests')->values()
                    ) }};

                    new window.Chart(canvas, {
                        type: 'line',

                        data: {
                            labels: labels,

                            datasets: [{
                                label: 'Total Point Disetujui',
                                data: pointData,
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
                                            const points = Number(context.raw).toLocaleString('id-ID');

                                            return [
                                                'Total Point: ' + points + ' pt',
                                                'Pengajuan Disetujui: ' + requestData[index]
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
                                    ticks: {
                                        color: '#64748b',
                                        precision: 0
                                    },
                                    title: {
                                        display: true,
                                        text: 'Total Point'
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
        @endif



        {{-- CATEGORY SUMMARY --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Distribusi Point per Kategori
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Perbandingan point berdasarkan jenis kegiatan.
                    </p>
                </div>

                @forelse($categorySummary as $category)

                    @php
                        $percentage = (
                            (float) $category->total_points
                            / $maxCategoryPoints
                        ) * 100;
                    @endphp

                    <div class="mb-5 last:mb-0">

                        <div class="mb-2 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $category->rule_name }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $category->total_requests }} pengajuan disetujui
                                </p>
                            </div>

                            <p class="whitespace-nowrap text-sm font-bold text-slate-800">
                                {{ number_format((float) $category->total_points, 2, ',', '.') }}
                                <span class="text-xs font-normal text-slate-400">pt</span>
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
                            Belum ada data kategori.
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            Data akan muncul setelah pengajuan disetujui.
                        </p>
                    </div>

                @endforelse

            </div>


            {{-- SECTION HEAD SUMMARY --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Rekap Section Head
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Kontribusi pengajuan berdasarkan Section Head.
                    </p>
                </div>

                @forelse($sectionHeadSummary as $sectionHead)

                    @php
                        $percentage = (
                            (float) $sectionHead->total_points
                            / $maxSectionPoints
                        ) * 100;
                    @endphp

                    <div class="mb-5 last:mb-0">

                        <div class="mb-2 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $sectionHead->name }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $sectionHead->total_requests }} pengajuan disetujui
                                </p>
                            </div>

                            <p class="whitespace-nowrap text-sm font-bold text-slate-800">
                                {{ number_format((float) $sectionHead->total_points, 2, ',', '.') }}
                                <span class="text-xs font-normal text-slate-400">pt</span>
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
                        <p class="mt-1 text-xs text-slate-400">
                            Rekap akan muncul setelah pengajuan disetujui.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>


        {{-- EMPLOYEE RANKING --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5">
                <h3 class="text-base font-bold text-slate-800">
                    Rekap Point per Karyawan
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Daftar karyawan berdasarkan total point tambahan yang disetujui.
                </p>
            </div>

            @if($employeeSummary->isEmpty())

                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-medium text-slate-500">
                        Belum ada karyawan yang memperoleh point tambahan.
                    </p>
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
                                    Karyawan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    NIK
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Jabatan
                                </th>

                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Pengajuan
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Total Point
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach($employeeSummary as $index => $employee)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4 text-sm text-slate-500">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $employee->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $employee->department ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $employee->nik ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $employee->position ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-center text-sm text-slate-600">
                                        {{ number_format($employee->total_requests) }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <span class="inline-flex rounded-lg bg-green-50 px-3 py-1.5 text-sm font-bold text-green-700">
                                            {{ number_format((float) $employee->total_points, 2, ',', '.') }}
                                            pt
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

            @endif

        </section>


        {{-- APPROVED REQUEST HISTORY --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5">
                <h3 class="text-base font-bold text-slate-800">
                    Riwayat Persetujuan
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Daftar pengajuan yang telah disetujui oleh Deputy Department Head.
                </p>
            </div>

            @if($latestRequests->isEmpty())

                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-medium text-slate-500">
                        Belum ada riwayat persetujuan.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Nomor / Kegiatan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Karyawan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Section Head
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Kategori
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Disetujui Pada
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Point
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach($latestRequests as $item)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4">
                                        <a href="{{ route('kpi-point-requests.show', $item->id) }}"
                                           class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                            {{ $item->title }}
                                        </a>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $item->request_number }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $item->employee->name ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $item->employee->nik ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-600">
                                        {{ $item->submitter->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-600">
                                        {{ $item->rule->rule_name ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        {{ $item->reviewed_at?->format('d M Y H:i') ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <span class="text-sm font-bold text-green-700">
                                            {{ number_format((float) $item->approved_points, 2, ',', '.') }}
                                            pt
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $latestRequests->links() }}
                </div>

            @endif

        </section>


        {{-- FOOTER --}}
        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-400">
                KPI Kendali & Pengukuran · Power Station · © {{ date('Y') }}
            </p>
        </div>

    </div>

</x-app-layout>
