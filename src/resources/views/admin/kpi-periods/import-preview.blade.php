@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="text-sm text-gray-500 mb-2">
                Periode KPI / {{ $period->period_name }} / Import Preview
            </div>

            <h1 class="text-2xl font-bold text-gray-800">
                Preview Import KPI
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Periksa hasil validasi sebelum data penilaian disimpan.
            </p>
        </div>

        <span class="px-3 py-2 rounded-lg text-sm font-semibold bg-blue-50 text-blue-700">
            {{ $period->period_name }}
        </span>
    </div>

    {{-- Informasi File --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">File yang diperiksa</div>
        <div class="font-semibold text-gray-800 mt-1">
            {{ $preview['file_name'] ?? '-' }}
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Total Karyawan</div>
            <div class="text-3xl font-bold text-gray-800 mt-2">
                {{ $preview['total_rows'] ?? 0 }}
            </div>
        </div>

        <div class="bg-white border border-green-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Data Valid</div>
            <div class="text-3xl font-bold text-green-600 mt-2">
                {{ $preview['valid_rows'] ?? 0 }}
            </div>
        </div>

        <div class="bg-white border border-red-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Data Tidak Valid</div>
            <div class="text-3xl font-bold text-red-600 mt-2">
                {{ $preview['invalid_rows'] ?? 0 }}
            </div>
        </div>

        <div class="bg-white border border-yellow-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Data Duplikat</div>
            <div class="text-3xl font-bold text-yellow-600 mt-2">
                {{ $preview['duplicate_rows'] ?? 0 }}
            </div>
        </div>

    </div>

    {{-- Status Import --}}
    @if($preview['can_import'] ?? false)

        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <div class="font-semibold text-green-800">
                <i class="fas fa-check-circle mr-2"></i>
                Data siap diimport
            </div>

            <p class="text-sm text-green-700 mt-1">
                Terdapat {{ $preview['valid_rows'] }} data valid yang dapat disimpan.
                Data duplikat akan dilewati dan tidak akan menimpa assessment yang sudah ada.
            </p>
        </div>

    @else

        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <div class="font-semibold text-red-800">
                <i class="fas fa-exclamation-circle mr-2"></i>
                Data belum dapat diimport
            </div>

            <p class="text-sm text-red-700 mt-1">
                Tidak ada data valid untuk diimport atau masih terdapat data yang tidak valid.
                Periksa keterangan setiap karyawan sebelum melanjutkan.
            </p>
        </div>

    @endif

    {{-- Peringatan Perbedaan Data --}}
    @if(!empty($preview['warnings']))

        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5">

            <h3 class="font-semibold text-yellow-800">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Peringatan Perbedaan Data
            </h3>

            <p class="text-sm text-yellow-700 mt-1">
                Sistem menemukan perbedaan antara nilai pada Summary
                dan sheet individu. Periksa informasi berikut.
            </p>

            <div class="mt-4 space-y-3">

                @foreach($preview['warnings'] as $warning)

                    <div class="bg-white border border-yellow-200 rounded-lg p-3">

                        @if(is_array($warning))

                            <div class="font-semibold text-gray-800">
                                {{ $warning['name'] ?? 'Karyawan tidak diketahui' }}
                            </div>

                            @if(!empty($warning['nik']))
                                <div class="text-xs text-gray-500 mt-1">
                                    NIK: {{ $warning['nik'] }}
                                </div>
                            @endif

                            <p class="text-sm text-yellow-800 mt-2">
                                {{ $warning['message'] ?? 'Terdapat perbedaan data.' }}
                            </p>

                        @else

                            <p class="text-sm text-yellow-800">
                                {{ $warning }}
                            </p>

                        @endif

                    </div>

                @endforeach

            </div>
        </div>

    @endif

    {{-- Tabel Hasil Validasi --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">
                Hasil Validasi Karyawan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Periksa NIK, nama, nilai, grade, metode pencocokan, dan status.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200 text-sm">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">No.</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">NIK</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Nama Excel</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Nama Sistem</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Nilai Summary</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Total Score</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Grade</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Metode</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($preview['rows'] ?? [] as $index => $row)

                        <tr class="hover:bg-gray-50">

                            {{-- Nomor --}}
                            <td class="px-4 py-3 text-gray-500">
                                {{ $index + 1 }}
                            </td>

                            {{-- NIK --}}
                            <td class="px-4 py-3 font-medium text-gray-800 whitespace-nowrap">
                                {{ $row['nik'] ?? '-' }}
                            </td>

                            {{-- Nama Excel --}}
                            <td class="px-4 py-3 text-gray-700 min-w-48">
                                {{ $row['name'] ?? '-' }}
                            </td>

                            {{-- Nama Sistem --}}
                            <td class="px-4 py-3 text-gray-700 min-w-48">
                                {{ $row['employee_name'] ?? '-' }}

                                @if(
                                    !empty($row['employee_master_nik']) &&
                                    $row['employee_master_nik'] !== ($row['nik'] ?? '')
                                )
                                    <div class="text-xs text-yellow-600 mt-1">
                                        NIK master: {{ $row['employee_master_nik'] }}
                                    </div>
                                @endif
                            </td>

                            {{-- Nilai Summary --}}
                            <td class="px-4 py-3 text-center">
                                {{ isset($row['score'])
                                    ? number_format((float) $row['score'], 2)
                                    : '-' }}
                            </td>

                            {{-- Total Score Individu --}}
                            <td class="px-4 py-3 text-center font-semibold text-gray-800">
                                {{ isset($row['individual_total'])
                                    ? number_format((float) $row['individual_total'], 2)
                                    : '-' }}
                            </td>

                            {{-- Grade --}}
                            <td class="px-4 py-3 text-center">
                                {{ $row['individual_grade'] ?? '-' }}
                            </td>

                            {{-- Metode Pencocokan --}}
                            <td class="px-4 py-3">
                                @php
                                    $matchLabels = [
                                        'nik' => 'NIK',
                                        'exact_name' => 'Nama',
                                        'alias' => 'Alias',
                                    ];
                                @endphp

                                <span class="px-2 py-1 rounded bg-blue-50 text-blue-700 text-xs font-medium">
                                    {{ $matchLabels[$row['match_method'] ?? ''] ?? '-' }}
                                </span>

                                @if(!empty($row['employee_sheet']))
                                    <div class="text-xs text-gray-500 mt-1">
                                        Sheet: {{ $row['employee_sheet'] }}
                                    </div>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3 text-center whitespace-nowrap">

                                @if(($row['status'] ?? '') === 'valid')

                                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Valid
                                    </span>

                                @elseif(($row['status'] ?? '') === 'duplicate')

                                    <span class="px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                        Duplikat
                                    </span>

                                @else

                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Tidak Valid
                                    </span>

                                @endif

                            </td>

                            {{-- Keterangan --}}
                            <td class="px-4 py-3 text-gray-600 min-w-64">

                                @if(!empty($row['messages']))

                                    <ul class="space-y-1">

                                        @foreach($row['messages'] as $message)

                                            <li class="flex items-start gap-2">
                                                <span class="text-gray-400">•</span>
                                                <span>{{ $message }}</span>
                                            </li>

                                        @endforeach

                                    </ul>

                                @else

                                    <span class="text-green-600">
                                        Tidak ada masalah
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-gray-500">
                                Tidak ada data karyawan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Ringkasan Sebelum Import --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">

        <h3 class="font-semibold text-blue-900">
            Ringkasan Proses Import
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">

            <div>
                <div class="text-sm text-blue-700">Akan diimport</div>
                <div class="text-2xl font-bold text-blue-900">
                    {{ $preview['valid_rows'] ?? 0 }}
                </div>
            </div>

            <div>
                <div class="text-sm text-blue-700">Akan dilewati (duplikat)</div>
                <div class="text-2xl font-bold text-blue-900">
                    {{ $preview['duplicate_rows'] ?? 0 }}
                </div>
            </div>

            <div>
                <div class="text-sm text-blue-700">Tidak valid</div>
                <div class="text-2xl font-bold text-blue-900">
                    {{ $preview['invalid_rows'] ?? 0 }}
                </div>
            </div>

        </div>

    </div>

    {{-- Tombol Aksi --}}
    <div class="flex flex-col sm:flex-row justify-between gap-3">

        {{-- Batalkan Preview --}}
        <form
            method="POST"
            action="{{ route('admin.kpi-import.cancel', $period->id) }}"
            onsubmit="return confirm('Batalkan preview dan hapus file sementara?')"
        >
            @csrf

            <button
                type="submit"
                class="w-full sm:w-auto px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50"
            >
                <i class="fas fa-arrow-left mr-2"></i>
                Batalkan Preview
            </button>
        </form>

        {{-- Import --}}
        @if(
            ($preview['can_import'] ?? false) &&
            ($preview['valid_rows'] ?? 0) > 0 &&
            ($preview['invalid_rows'] ?? 0) === 0
        )

            <form
                method="POST"
                action="{{ route('admin.kpi-import.process', $period->id) }}"
                onsubmit="return confirm('Import {{ $preview['valid_rows'] }} data karyawan? Data duplikat akan dilewati dan assessment yang sudah ada tidak akan ditimpa.')"
            >
                @csrf

                <button
                    type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700"
                >
                    <i class="fas fa-file-import mr-2"></i>
                    Import {{ $preview['valid_rows'] }} Data Karyawan
                </button>
            </form>

        @else

            <button
                type="button"
                disabled
                class="px-5 py-2.5 rounded-lg bg-gray-300 text-gray-500 font-semibold cursor-not-allowed"
            >
                <i class="fas fa-ban mr-2"></i>
                Import Tidak Tersedia
            </button>

        @endif

    </div>

    <p class="text-xs text-gray-500">
        Data pada tahap ini hanya hasil preview. Data baru akan disimpan
        setelah tombol Import ditekan dan proses dikonfirmasi.
        Assessment yang sudah tersedia tidak akan ditimpa.
    </p>

</div>
@endsection
