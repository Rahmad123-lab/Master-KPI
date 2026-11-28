<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-slate-800">
                Penilaian KPI Saya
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

        {{-- INTRODUCTION --}}
        <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                    Employee Performance
                </p>

                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Penilaian KPI Saya
                </h1>

                <p class="mt-1 max-w-2xl text-sm text-slate-500">
                    Lihat hasil penilaian kinerja, pencapaian indikator,
                    dan riwayat KPI yang telah dipublikasikan.
                </p>
            </div>

            <a href="{{ route('employee.kpi.history') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                <span>Riwayat KPI</span>
                <span aria-hidden="true">→</span>
            </a>
        </section>

        {{-- FILTER PERIOD --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET"
                  action="{{ route('employee.kpi.index') }}"
                  class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="w-full sm:max-w-xs">
                    <label for="period_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Periode Penilaian
                    </label>

                    <select name="period_id"
                            id="period_id"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">Semua Periode</option>

                        @foreach($periods as $period)
                            <option value="{{ $period->id }}"
                                @selected((string) request('period_id') === (string) $period->id)>
                                {{ $formatPeriod($period) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Terapkan
                    </button>

                    <a href="{{ route('employee.kpi.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        {{-- LATEST ASSESSMENT --}}
        @if($latestAssessment)

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 p-5 sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                                Published Assessment
                            </p>

                            <h3 class="mt-1 text-lg font-bold text-slate-900">
                                Hasil Penilaian Terbaru
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Periode {{ $formatPeriod($latestAssessment->period) }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            Telah Dipublikasikan
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-3 sm:p-6">

                    {{-- TOTAL SCORE --}}
                    <div class="rounded-xl border border-blue-100 bg-blue-50/60 p-5">
                        <p class="text-sm font-medium text-blue-700">
                            Total Nilai KPI
                        </p>

                        <div class="mt-3 flex items-end gap-2">
                            <span class="text-4xl font-bold tracking-tight text-slate-900 tabular-nums">
                                {{ $latestAssessment->total_score !== null
                                    ? number_format((float) $latestAssessment->total_score, 2)
                                    : '-' }}
                            </span>

                            <span class="pb-1 text-sm text-slate-500">/ 100</span>
                        </div>

                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-blue-100">
                            <div class="h-full rounded-full bg-blue-600"
                                 style="width: {{ min(100, max(0, (float) ($latestAssessment->total_score ?? 0))) }}%">
                            </div>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">
                            Nilai akhir penilaian KPI
                        </p>
                    </div>

                    {{-- GRADE --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-medium text-slate-500">
                            Grade Penilaian
                        </p>

                        <div class="mt-3">
                            <span class="inline-flex min-h-16 min-w-16 items-center justify-center rounded-xl px-5 text-3xl font-bold ring-1 {{ $gradeColor($latestAssessment->grade) }}">
                                {{ $latestAssessment->grade ?: '-' }}
                            </span>
                        </div>

                        <p class="mt-3 text-xs text-slate-500">
                            Kategori hasil penilaian
                        </p>
                    </div>

                    {{-- PERIOD --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-medium text-slate-500">
                            Periode Penilaian
                        </p>

                        <p class="mt-3 text-xl font-bold text-slate-900">
                            {{ $formatPeriod($latestAssessment->period) }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            @if($latestAssessment->published_at)
                                Dipublikasikan
                                {{ $latestAssessment->published_at->translatedFormat('d F Y') }}
                            @else
                                Periode penilaian KPI
                            @endif
                        </p>
                    </div>

                </div>

                {{-- DETAIL INDICATORS --}}
                <div class="border-t border-slate-100">

                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h4 class="font-bold text-slate-800">
                                Rincian Indikator KPI
                            </h4>

                            <p class="mt-1 text-xs text-slate-500">
                                Detail indikator berdasarkan hasil penilaian yang dipublikasikan.
                            </p>
                        </div>

                        <span class="text-xs font-medium text-slate-400">
                            {{ $latestAssessment->details->count() }} indikator
                        </span>
                    </div>

                    @if($latestAssessment->details->isNotEmpty())

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100">

                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="w-12 px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            No.
                                        </th>

                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Indikator
                                        </th>

                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Target
                                        </th>

                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Realisasi
                                        </th>

                                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Nilai
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">
                                    @foreach($latestAssessment->details as $index => $detail)
                                        <tr class="transition hover:bg-slate-50">

                                            <td class="px-5 py-4 text-sm text-slate-400">
                                                {{ $index + 1 }}
                                            </td>

                                            <td class="min-w-[220px] px-5 py-4">
                                                <p class="text-sm font-semibold text-slate-800">
                                                    {{ $detail->indicator_name ?: $detail->indicator?->indicator_name ?? '-' }}
                                                </p>

                                                @if($detail->category)
                                                    <p class="mt-1 text-xs text-slate-500">
                                                        {{ $detail->category }}
                                                    </p>
                                                @endif

                                                @if($detail->notes)
                                                    <p class="mt-1 max-w-md text-xs leading-relaxed text-slate-400">
                                                        {{ $detail->notes }}
                                                    </p>
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                                {{ $detail->target_value ?? '-' }}
                                                @if($detail->unit)
                                                    {{ $detail->unit }}
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-700">
                                                {{ $detail->actual_value ?? '-' }}
                                                @if($detail->unit)
                                                    {{ $detail->unit }}
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-bold tabular-nums text-slate-800">
                                                {{ $detail->score !== null
                                                    ? number_format((float) $detail->score, 2)
                                                    : '-' }}
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    @else

                        <div class="px-5 py-10 text-center">
                            <p class="text-sm text-slate-500">
                                Belum terdapat rincian indikator pada penilaian ini.
                            </p>
                        </div>

                    @endif

                </div>

            </section>

        @else

            <section class="rounded-xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-600">
                    KPI
                </div>

                <h3 class="mt-4 text-base font-bold text-slate-800">
                    Belum Ada Penilaian KPI
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                    Hasil penilaian KPI Anda belum tersedia atau belum dipublikasikan
                    oleh pimpinan departemen.
                </p>

                <p class="mt-3 text-xs text-slate-400">
                    Penilaian akan muncul setelah proses verifikasi dan publikasi selesai.
                </p>
            </section>

        @endif

        {{-- ASSESSMENT HISTORY --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800">
                        Daftar Penilaian KPI
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Seluruh penilaian yang sudah dipublikasikan untuk akun Anda.
                    </p>
                </div>

                <a href="{{ route('employee.kpi.history') }}"
                   class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Lihat Riwayat →
                </a>
            </div>

            @if($assessments->isEmpty())

                <div class="px-5 py-10 text-center">
                    <p class="text-sm font-medium text-slate-600">
                        Tidak ada data penilaian pada periode ini.
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Coba pilih periode lainnya atau periksa kembali nanti.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Periode
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Nilai
                                </th>

                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Grade
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Publikasi
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach($assessments as $assessment)
                                <tr class="transition hover:bg-slate-50">

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $formatPeriod($assessment->period) }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-bold tabular-nums text-slate-800">
                                        {{ $assessment->total_score !== null
                                            ? number_format((float) $assessment->total_score, 2)
                                            : '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $gradeColor($assessment->grade) }}">
                                            {{ $assessment->grade ?: '-' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500">
                                        {{ $assessment->published_at?->translatedFormat('d M Y') ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a href="{{ route('employee.kpi.show', $assessment->id) }}"
                                           class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-800">
                                            Detail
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

        {{-- FOOTER --}}
        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-400">
                Departemen Kendali dan Pengukuran · Power Station · © {{ date('Y') }}
            </p>
        </div>

    </div>
</x-app-layout>
