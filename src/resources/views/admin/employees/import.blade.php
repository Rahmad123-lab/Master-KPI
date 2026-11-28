
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Import Data Karyawan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola data karyawan Departemen Kendali dan Pengukuran Jikong.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700">
                Terjadi kesalahan
            </p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   
{{-- Hasil Import --}}
@if(session('import_result'))
    @php
        $result = session('import_result');
    @endphp

    <div class="overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-sm">

        {{-- Success Header --}}
        <div class="border-b border-emerald-100 bg-emerald-50/70 px-6 py-5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Import Berhasil
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Data karyawan telah berhasil diproses ke sistem KPI.
                    </p>
                </div>

                <span class="ml-auto hidden rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 sm:inline-flex">
                    Selesai
                </span>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-3">

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-medium text-slate-500">
                    Akun Baru Dibuat
                </p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-emerald-600">
                    {{ $result['created'] }}
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Akun berhasil ditambahkan
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-medium text-slate-500">
                    Akun Dilewati
                </p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-700">
                    {{ $result['skipped_existing'] }}
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Akun sudah tersedia
                </p>
            </div>

            <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-4">
                <p class="text-sm font-medium text-slate-500">
                    Total Diproses
                </p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-blue-700">
                    {{ $result['total_processed'] }}
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Total data karyawan
                </p>
            </div>

        </div>

        {{-- Credential Download --}}
        @if(session('employee_credential_file'))
            <div class="px-6 pb-6">
                <div class="overflow-hidden rounded-xl border border-blue-200">

                    {{-- Credential Header --}}
                    <div class="flex items-center gap-3 bg-blue-50 px-5 py-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                            <svg class="h-6 w-6" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v3h8z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Kredensial Karyawan
                            </h3>
                            <p class="text-sm text-slate-500">
                                File akses akun karyawan baru tersedia
                            </p>
                        </div>

                        <span class="ml-auto rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Tersedia
                        </span>
                    </div>

                    {{-- Credential Body --}}
                    <div class="space-y-4 p-5">

                        <div>
                            <p class="text-sm leading-relaxed text-slate-600">
                                Unduh file CSV yang berisi NIK, nama karyawan,
                                dan password awal untuk seluruh akun baru.
                            </p>
                        </div>

                        {{-- Security Warning --}}
                        <div class="flex gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"
                                 fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 9v4m0 4h.01M10.3 3.86l-8 14A2 2 0 004 21h16a2 2 0 001.7-3.14l-8-14a2 2 0 00-3.4 0z"/>
                            </svg>

                            <div>
                                <p class="text-sm font-semibold text-amber-800">
                                    Penting: File hanya dapat diunduh satu kali
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-amber-700">
                                    Simpan file di lokasi yang aman. Jangan
                                    membagikan file secara terbuka. Bagikan
                                    password kepada masing-masing karyawan
                                    secara pribadi.
                                </p>
                            </div>
                        </div>

                        {{-- Download Button --}}
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <svg class="h-4 w-4" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M12 11c0-1.1.9-2 2-2s2 .9 2 2v2m-4-2V7a4 4 0 118 0v4m-9 2h10a2 2 0 012 2v5a2 2 0 01-2 2H7a2 2 0 01-2-2v-5a2 2 0 012-2z"/>
                                </svg>
                                <span>Format file: CSV</span>
                            </div>

                            <a href="{{ route('admin.employee-credentials.download', [
                                'file' => session('employee_credential_file')
                            ]) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                                <svg class="h-5 w-5" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v3h14v-3"/>
                                </svg>

                                Unduh Kredensial CSV
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        @endif

    </div>
@endif


    {{-- Informasi --}}
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
        <div class="flex gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <h3 class="font-semibold text-blue-900">
                    Petunjuk Import Data
                </h3>

                <ul class="mt-2 space-y-1 text-sm text-blue-800">
                    <li>• Gunakan file Excel master karyawan Power Station.</li>
                    <li>• Sheet yang digunakan adalah Kendali & Pengukuran.</li>
                    <li>• Departemen yang didukung: Kendali & Pengukuran dan Maintenance Listrik.</li>
                    <li>• Sistem akan memeriksa NIK, nama, departemen, dan tanggal bergabung.</li>
                    <li>• Data akan ditampilkan dalam preview sebelum disimpan.</li>
                    <li>• Akun baru akan mendapatkan password awal yang wajib diganti saat login pertama.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Form Upload --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">
                Upload File Excel
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pilih file master karyawan dalam format XLS atau XLSX.
            </p>
        </div>

        <form action="{{ route('admin.employees.import.preview') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5 p-6">

            @csrf

            <div>
                <label for="file"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    File Excel Karyawan
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    accept=".xlsx,.xls"
                    required
                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 text-sm text-slate-700
                           file:mr-4 file:border-0 file:bg-blue-600 file:px-4 file:py-3
                           file:text-sm file:font-semibold file:text-white
                           hover:file:bg-blue-700"
                >

                <p class="mt-2 text-xs text-slate-500">
                    Format XLS/XLSX. Ukuran maksimal 10 MB.
                </p>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                    Preview Data Karyawan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
