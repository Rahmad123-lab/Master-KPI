<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">
                Detail Penilaian KPI
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Rincian hasil penilaian kinerja karyawan
            </p>
        </div>
    </x-slot>

    @php
        $periodLabel = $assessment->period->period_name
            ?? ($assessment->period->month . '/' . $assessment->period->year);

        $gradeColors = [
            'A' => 'bg-emerald-100 text-emerald-700',
            'B' => 'bg-blue-100 text-blue-700',
            'C' => 'bg-amber-100 text-amber-700',
            'D' => 'bg-orange-100 text-orange-700',
            'E' => 'bg-red-100 text-red-700',
        ];

        $gradeColor = $gradeColors[$assessment->grade] 
            ?? 'bg-slate-100 text-slate-700';
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Navigation --}}
            <div>
                <a href="{{ route('employee.kpi.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Penilaian KPI
                </a>
            </div>

            {{-- Assessment Summary --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Periode Penilaian
                            </p>
                            <h3 class="mt-1 text-xl font-bold text-slate-800">
                                {{ $periodLabel }}
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $assessment->period->start_date?->translatedFormat('d F Y') }}
                                -
                                {{ $assessment->period->end_date?->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit items-center rounded-full px-3 py-1.5 text-sm font-semibold {{ $gradeColor }}">
                            Grade {{ $assessment->grade ?? '-' }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-3">
                    <div>
                        <p class="text-sm text-slate-500">Nama Karyawan</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $assessment->employee->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">NIK</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $assessment->employee->nik ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Total Nilai KPI</p>
                        <p class="mt-1 text-3xl font-bold text-blue-700">
                            {{ number_format((float) $assessment->total_score, 2, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Publication Information --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-slate-800">
                    Informasi Verifikasi dan Publikasi
                </h3>

                <div class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-slate-500">Diverifikasi oleh</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $assessment->verifier->name ?? '-' }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $assessment->verified_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Dipublikasikan oleh</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $assessment->publisher->name ?? '-' }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $assessment->published_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Indicator Details --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="font-semibold text-slate-800">
                        Rincian Indikator Penilaian
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Daftar indikator dan hasil pencapaian KPI pada periode ini.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    No.
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Kategori
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Indikator
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Target
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Aktual
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Nilai
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($assessment->details as $index => $detail)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $detail->category ?? '-' }}
                                    </td>

                                    <td class="min-w-[260px] px-6 py-4">
                                        <p class="text-sm font-medium text-slate-800">
                                            {{ $detail->indicator_name
                                                ?? $detail->indicator?->indicator_name
                                                ?? '-' }}
                                        </p>

                                        @if ($detail->notes)
                                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                                {{ $detail->notes }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $detail->target_value ?? '-' }}
                                        {{ $detail->unit }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $detail->actual_value ?? '-' }}
                                        {{ $detail->unit }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-slate-800">
                                        {{ $detail->score !== null
                                            ? number_format((float) $detail->score, 2, ',', '.')
                                            : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-10 text-center text-sm text-slate-500">
                                        Belum ada rincian indikator penilaian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-600">
                            Total Nilai KPI
                        </span>
                        <span class="text-lg font-bold text-blue-700">
                            {{ number_format((float) $assessment->total_score, 2, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>