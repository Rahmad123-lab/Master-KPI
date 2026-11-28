@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('admin.kpi-periods.index') }}"
                   class="hover:text-blue-600">
                    Periode KPI
                </a>
                <span>/</span>
                <a href="{{ route('admin.kpi-periods.show', $period->id) }}"
                   class="hover:text-blue-600">
                    {{ $period->period_name }}
                </a>
                <span>/</span>
                <span>Import Excel</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-gray-800">
                Import KPI dari Excel
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Unggah workbook penilaian KPI untuk periode
                {{ $period->period_name }}.
            </p>
        </div>

        <a href="{{ route('admin.kpi-periods.show', $period->id) }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300
                  bg-white px-4 py-2.5 text-sm font-medium text-gray-700
                  hover:bg-gray-50">
            Kembali ke Periode
        </a>
    </div>

    {{-- Informasi Periode --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Periode Penilaian</p>
                <h2 class="mt-1 text-xl font-bold text-gray-800">
                    {{ $period->period_name }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Tahun {{ $period->year }}
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full bg-white px-3 py-1.5
                         text-xs font-semibold text-blue-700 ring-1 ring-blue-200">
                {{ ucfirst($period->status) }}
            </span>
        </div>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700">
                File belum dapat diproses
            </p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Upload --}}
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-800">
                Unggah File KPI
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pilih workbook Excel bulanan yang akan diperiksa.
            </p>
        </div>

        <form action="{{ route('admin.kpi-import.preview', $period->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6 p-6">
            @csrf

            <div>
                <label for="file" class="mb-2 block text-sm font-medium text-gray-700">
                    File Excel KPI
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    accept=".xlsx,.xls"
                    required
                    class="block w-full cursor-pointer rounded-lg border border-gray-300
                           bg-gray-50 text-sm text-gray-700
                           file:mr-4 file:border-0 file:bg-blue-50
                           file:px-4 file:py-3 file:font-semibold
                           file:text-blue-700 hover:file:bg-blue-100"
                >

                <p class="mt-2 text-xs text-gray-500">
                    Format yang didukung: XLSX dan XLS. Maksimal ukuran file 20 MB.
                </p>
            </div>

            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                <div class="flex gap-3">
                    <div class="text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.34 16a2 2 0 001.73 3z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-amber-800">
                            Perhatian sebelum import
                        </p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-amber-700">
                            <li>Pastikan file sesuai dengan format workbook KPI bulanan.</li>
                            <li>NIK karyawan harus sesuai dengan data karyawan di sistem.</li>
                            <li>Karyawan harus terdaftar sebagai peserta periode KPI.</li>
                            <li>Data akan diperiksa terlebih dahulu sebelum disimpan.</li>
                            <li>Import tidak boleh membuat penilaian ganda untuk periode dan karyawan yang sama.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.kpi-periods.show', $period->id) }}"
                   class="inline-flex justify-center rounded-lg border border-gray-300
                          px-5 py-2.5 text-sm font-medium text-gray-700
                          hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex justify-center rounded-lg bg-blue-600
                               px-5 py-2.5 text-sm font-semibold text-white
                               hover:bg-blue-700 focus:outline-none focus:ring-2
                               focus:ring-blue-500 focus:ring-offset-2">
                    Periksa File Excel
                </button>
            </div>
        </form>
    </div>

    {{-- Alur Import --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="font-semibold text-gray-800">Alur Import KPI</h2>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-lg bg-gray-50 p-4">
                <span class="text-xs font-bold text-blue-600">TAHAP 01</span>
                <h3 class="mt-2 font-semibold text-gray-800">Upload Excel</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Unggah workbook KPI bulanan.
                </p>
            </div>

            <div class="rounded-lg bg-gray-50 p-4">
                <span class="text-xs font-bold text-blue-600">TAHAP 02</span>
                <h3 class="mt-2 font-semibold text-gray-800">Validasi Data</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Periksa NIK, nilai, grade, dan duplikasi.
                </p>
            </div>

            <div class="rounded-lg bg-gray-50 p-4">
                <span class="text-xs font-bold text-blue-600">TAHAP 03</span>
                <h3 class="mt-2 font-semibold text-gray-800">Import Data</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Data yang lolos validasi siap diproses.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
