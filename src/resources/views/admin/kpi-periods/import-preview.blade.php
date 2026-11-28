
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

        <span class="px-3 py-2 rounded-lg text-sm font-semibold
            bg-blue-50 text-blue-700">
            {{ $period->period_name }}
        </span>
    </div>

    {{-- File Information --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">File yang diperiksa</div>
        <div class="font-semibold text-gray-800 mt-1">
            {{ $preview['file_name'] }}
        </div>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Total Karyawan</div>
            <div class="text-3xl font-bold text-gray-800 mt-2">
                {{ $preview['total_rows'] }}
            </div>
        </div>

        <div class="bg-white border border-green-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Data Valid</div>
            <div class="text-3xl font-bold text-green-600 mt-2">
                {{ $preview['valid_rows'] }}
            </div>
        </div>

        <div class="bg-white border border-red-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Data Tidak Valid</div>
            <div class="text-3xl font-bold text-red-600 mt-2">
                {{ $preview['invalid_rows'] }}
            </div>
        </div>

        <div class="bg-white border border-yellow-200 rounded-xl p-5">
            <div class="text-sm text-gray-500">Data Duplikat</div>
            <div class="text-3xl font-bold text-yellow-600 mt-2">
                {{ $preview['duplicate_rows'] }}
            </div>
        </div>

    </div>

    {{-- Import Status --}}
    @if($preview['can_import'])
        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <div class="font-semibold text-green-800">
                Validasi berhasil
            </div>
            <p class="text-sm text-green-700 mt-1">
                Tidak ditemukan data tidak valid. Periksa kembali rincian
                penilaian sebelum melanjutkan.
            </p>
        </div>
    @else
        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <div class="font-semibold text-red-800">
                Data belum dapat diimport
            </div>
            <p class="text-sm text-red-700 mt-1">
                Pastikan seluruh data karyawan valid dan tidak ada kesalahan
                sebelum proses import dilanjutkan.
            </p>
        </div>
    @endif

    {{-- Warnings --}}
    @if(count($preview['warnings']) > 0)
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5">
            <h3 class="font-semibold text-yellow-800">
                Peringatan Perbedaan Data
            </h3>

            <ul class="list-disc pl-5 mt-3 space-y-1 text-sm text-yellow-800">
                @foreach($preview['warnings'] as $warning)
                    <li>{{ $warning }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Employee Table --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">
                Hasil Validasi Karyawan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Periksa NIK, nama, nilai, grade, dan status setiap karyawan.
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
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Nilai</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Grade</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($preview['rows'] as $index => $row)
                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 text-gray-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $row['nik'] }}
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $row['name'] }}
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $row['employee_name'] ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-center font-semibold">
                                {{ $row['individual_total'] !== null
                                    ? number_format($row['individual_total'], 2)
                                    : '-' }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ $row['individual_grade'] ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($row['status'] === 'valid')
                                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Valid
                                    </span>
                                @elseif($row['status'] === 'duplicate')
                                    <span class="px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                        Duplikat
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Tidak Valid
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-gray-600 min-w-64">
                                @if(count($row['messages']) > 0)
                                    <ul class="space-y-1">
                                        @foreach($row['messages'] as $message)
                                            <li>{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-green-600">Tidak ada masalah</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                Tidak ada data karyawan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

        {{-- Actions --}}
    <div class="flex flex-col sm:flex-row justify-between gap-3">

        <form method="POST"
              action="{{ route('admin.kpi-import.cancel', $period->id) }}"
              onsubmit="return confirm('Batalkan preview dan hapus file sementara?')">
            @csrf

            <button type="submit"
                class="w-full sm:w-auto px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50">
                Batalkan Preview
            </button>
        </form>

        @if(
            $preview['can_import'] &&
            $preview['invalid_rows'] === 0 &&
            $preview['duplicate_rows'] === 0
        )
            <form method="POST"
                  action="{{ route('admin.kpi-import.process', $period->id) }}"
                  onsubmit="return confirm('Apakah Anda yakin ingin menyimpan seluruh hasil import KPI ke database? Data yang sudah disimpan tidak dapat diimport ulang untuk periode ini.')">
                @csrf

                <button type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                    <i class="fas fa-file-import mr-2"></i>
                    Import {{ $preview['valid_rows'] }} Data Karyawan
                </button>
            </form>
        @else
            <button type="button"
                disabled
                class="px-5 py-2.5 rounded-lg bg-gray-300 text-gray-500 font-semibold cursor-not-allowed">
                Import Tidak Tersedia
            </button>
        @endif

    </div>

    <p class="text-xs text-gray-500">
        Data pada tahap ini hanya hasil preview. Data akan disimpan ke database
        setelah Anda menekan tombol Import dan mengonfirmasi prosesnya.
    </p>
@endsection

