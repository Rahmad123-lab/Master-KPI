
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Preview Data Karyawan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Periksa data karyawan sebelum melakukan import ke sistem KPI.
            </p>
        </div>

        <a href="{{ route('admin.employees.import') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Kembali
        </a>
    </div>


    {{-- NAMA FILE --}}
    <div class="flex flex-col gap-2 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                File yang diunggah
            </p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $preview['file_name'] }}
            </p>
        </div>

        <span class="inline-flex w-fit items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
            Excel Preview
        </span>
    </div>


    {{-- RINGKASAN DATA --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Karyawan</p>
            <p class="mt-2 text-3xl font-bold text-slate-800">
                {{ $preview['total_rows'] }}
            </p>
        </div>

        <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Data Valid</p>
            <p class="mt-2 text-3xl font-bold text-green-600">
                {{ $preview['valid_rows'] }}
            </p>
        </div>

        <div class="rounded-xl border border-red-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Data Tidak Valid</p>
            <p class="mt-2 text-3xl font-bold text-red-600">
                {{ $preview['invalid_rows'] }}
            </p>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Akun Baru</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">
                {{ $preview['new_employees'] }}
            </p>
        </div>

        <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Akun Sudah Ada</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $preview['existing_employees'] }}
            </p>
        </div>

    </div>


    {{-- INFORMASI TAMBAHAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                Karyawan dengan kewenangan penilai KPI
            </p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">
                {{ $preview['assessors'] }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                Karyawan resign
            </p>
            <p class="mt-2 text-2xl font-bold text-slate-700">
                {{ $preview['resigned'] }}
            </p>
        </div>

    </div>


    {{-- STATUS IMPORT --}}
    @if($preview['can_import'])
        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
            <div class="flex gap-3">
                <div class="text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-green-800">
                        Data siap diimpor
                    </h3>
                    <p class="mt-1 text-sm text-green-700">
                        Semua baris lolos validasi dasar. Periksa kembali
                        informasi karyawan sebelum melanjutkan.
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex gap-3">
                <div class="text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-red-800">
                        Data belum dapat diimpor
                    </h3>
                    <p class="mt-1 text-sm text-red-700">
                        Terdapat {{ $preview['invalid_rows'] }} baris tidak valid.
                        Perbaiki file Excel kemudian upload kembali.
                    </p>
                </div>
            </div>
        </div>
    @endif


    {{-- TABEL DATA --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-slate-200 px-6 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-semibold text-slate-800">
                    Detail Data Karyawan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ count($preview['rows']) }} baris ditemukan dalam file Excel.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">

                <thead class="bg-slate-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            No.
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            NIK
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Nama Karyawan
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Divisi
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Departemen
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Level
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Jabatan
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Tanggal Bergabung
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Status Karyawan
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Akun
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-600">
                            Validasi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($preview['rows'] as $index => $employee)

                        <tr class="hover:bg-slate-50">

                            <td class="whitespace-nowrap px-4 py-3 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-800">
                                {{ $employee['nik'] }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-slate-800">
                                <div class="font-medium">
                                    {{ $employee['name'] }}
                                </div>

                                @if($employee['is_kpi_assessor'])
                                    <span class="mt-1 inline-flex rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700">
                                        Penilai KPI
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                {{ $employee['division'] }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                {{ $employee['department'] }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                {{ $employee['level'] ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                {{ $employee['position'] ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                {{ $employee['join_date'] ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                @if($employee['employment_status'] === 'resigned')
                                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                        Resign
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Active
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                @if($employee['database_status'] === 'new')
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                        Akun Baru
                                    </span>
                                @elseif($employee['database_status'] === 'existing')
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">
                                        Sudah Ada
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                        Konflik
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                @if($employee['is_valid'])
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Valid
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                        Tidak Valid
                                    </span>
                                @endif
                            </td>

                        </tr>

                        @if(count($employee['errors']) > 0)
                            <tr class="bg-red-50">
                                <td colspan="11" class="px-4 py-3 text-sm text-red-700">
                                    <strong>Baris Excel {{ $employee['excel_row'] }}:</strong>
                                    {{ implode(' ', $employee['errors']) }}
                                </td>
                            </tr>
                        @endif

                    @empty

                        <tr>
                            <td colspan="11" class="px-4 py-10 text-center text-slate-500">
                                Tidak ada data karyawan ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>


    {{-- KONFIRMASI IMPORT --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="font-semibold text-slate-800">
            Konfirmasi Import
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Pastikan seluruh informasi karyawan sudah diperiksa sebelum
            melanjutkan proses penyimpanan.
        </p>

        <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

            {{-- Batalkan --}}
            <form action="{{ route('admin.employees.import.cancel') }}"
                  method="POST">
                @csrf

                <button type="submit"
                        class="w-full rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batalkan
                </button>
            </form>


            {{-- Proses Import --}}
            @if($preview['can_import'])
                <form action="{{ route('admin.employees.import.process') }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin mengimpor data karyawan ini? Akun baru akan dibuat dengan password awal acak.');">

                    @csrf

                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Konfirmasi dan Import Karyawan
                    </button>
                </form>
            @else
                <button type="button"
                        disabled
                        class="cursor-not-allowed rounded-lg bg-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-500">
                    Import Tidak Tersedia
                </button>
            @endif

        </div>
    </div>

</div>
@endsection
