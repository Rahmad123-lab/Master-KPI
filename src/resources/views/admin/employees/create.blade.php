@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('admin.employees.index') }}"
                   class="hover:text-blue-600">
                    Data Karyawan
                </a>

                <span>/</span>

                <span class="text-gray-800">Tambah Karyawan</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900">
                Tambah Karyawan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Tambahkan data karyawan baru ke dalam sistem Departemen Kendali dan Pengukuran Jikong.
            </p>
        </div>

        <a href="{{ route('admin.employees.index') }}"
           class="inline-flex items-center justify-center px-4 py-2.5
                  border border-gray-300 rounded-xl text-sm font-medium
                  text-gray-700 hover:bg-gray-50 transition">
            Kembali
        </a>
    </div>


    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <div class="text-red-600 font-bold">!</div>

                <div>
                    <h3 class="text-sm font-semibold text-red-800">
                        Terdapat kesalahan pada formulir
                    </h3>

                    <ul class="mt-2 text-sm text-red-700 list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif


    {{-- CREATE EMPLOYEE FORM --}}
    <form action="{{ route('admin.employees.store') }}"
          method="POST"
          class="space-y-6">

        @csrf


        {{-- INFORMASI IDENTITAS --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">
                    Informasi Identitas
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Masukkan identitas dasar karyawan.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- NIK --}}
                <div>
                    <label for="nik"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        NIK <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik') }}"
                        maxlength="30"
                        required
                        placeholder="Masukkan NIK karyawan"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                    <p class="text-xs text-gray-500 mt-1">
                        NIK digunakan sebagai identitas login.
                    </p>
                </div>


                {{-- NAMA --}}
                <div>
                    <label for="name"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

            </div>
        </div>


        {{-- INFORMASI PEKERJAAN --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">
                    Informasi Pekerjaan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Lengkapi informasi posisi dan penempatan karyawan.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- DIVISI --}}
                <div>
                    <label for="division"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Divisi
                    </label>

                    <input
                        type="text"
                        id="division"
                        name="division"
                        value="{{ old('division') }}"
                        placeholder="Contoh: Power Station"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>


                {{-- JABATAN --}}
                <div>
                    <label for="position"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Jabatan
                    </label>

                    <input
                        type="text"
                        id="position"
                        name="position"
                        value="{{ old('position') }}"
                        placeholder="Contoh: Instrument Engineer"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>


                {{-- LEVEL --}}
                <div>
                    <label for="level"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Level
                    </label>

                    <input
                        type="text"
                        id="level"
                        name="level"
                        value="{{ old('level') }}"
                        placeholder="Masukkan level karyawan"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>


                {{-- TANGGAL BERGABUNG --}}
                <div>
                    <label for="join_date"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Bergabung
                    </label>

                    <input
                        type="date"
                        id="join_date"
                        name="join_date"
                        value="{{ old('join_date') }}"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>


                {{-- STATUS KEPEGAWAIAN --}}
                <div>
                    <label for="employment_status"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Status Kepegawaian
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="employment_status"
                        name="employment_status"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        <option value="active"
                            @selected(old('employment_status', 'active') === 'active')>
                            Active
                        </option>

                        <option value="resigned"
                            @selected(old('employment_status') === 'resigned')>
                            Resigned
                        </option>

                    </select>
                </div>

            </div>
        </div>


        {{-- PENANGGUNG JAWAB KPI --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">
                    Penanggung Jawab KPI
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Tentukan Section Head yang bertanggung jawab atas penilaian karyawan.
                </p>
            </div>

            <div class="p-6 space-y-5">

                {{-- SECTION HEAD --}}
                <div>
                    <label for="kpi_supervisor_id"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Section Head
                    </label>

                    <select
                        id="kpi_supervisor_id"
                        name="kpi_supervisor_id"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        <option value="">Pilih Section Head</option>

                        @foreach ($sectionHeads as $head)
                            <option
                                value="{{ $head->id }}"
                                @selected(old('kpi_supervisor_id') == $head->id)>
                                {{ $head->name }} — {{ $head->nik }}
                            </option>
                        @endforeach

                    </select>

                    <p class="text-xs text-gray-500 mt-2">
                        Pilihan hanya menampilkan Section Head aktif yang memiliki kewenangan penilaian KPI.
                    </p>
                </div>


                {{-- KPI ASSESSOR --}}
                <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50 border border-blue-100">

                    <input
                        type="checkbox"
                        id="is_kpi_assessor"
                        name="is_kpi_assessor"
                        value="1"
                        @checked(old('is_kpi_assessor'))
                        class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                    <div>
                        <label for="is_kpi_assessor"
                               class="text-sm font-semibold text-gray-800">
                            Memiliki kewenangan sebagai penilai KPI
                        </label>

                        <p class="text-xs text-gray-600 mt-1">
                            Aktifkan hanya jika karyawan memiliki kewenangan khusus untuk melakukan penilaian KPI.
                        </p>
                    </div>

                </div>

            </div>
        </div>


        {{-- INFORMASI AKUN LOGIN --}}
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6">

            <h2 class="text-base font-semibold text-gray-900">
                Informasi Akun Login
            </h2>

            <div class="mt-4 space-y-3 text-sm text-gray-600">

                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <span>Email otomatis</span>

                    <span class="font-medium text-gray-900">
                        NIK@kpi-jikong.local
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <span>Password awal</span>

                    <span class="font-medium text-gray-900">
                        Dibuat secara otomatis
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <span>Ganti password saat login pertama</span>

                    <span class="font-medium text-green-700">
                        Wajib
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                    <span>Departemen</span>

                    <span class="font-medium text-gray-900">
                        Kendali & Pengukuran
                    </span>
                </div>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Password awal dibuat otomatis oleh sistem. Pastikan informasi akun diberikan kepada karyawan melalui mekanisme distribusi kredensial yang aman.
            </p>

        </div>


        {{-- FORM ACTION --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a
                href="{{ route('admin.employees.index') }}"
                class="inline-flex justify-center items-center px-5 py-3 rounded-xl border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">

                Batal
            </a>

            <button
                type="submit"
                class="inline-flex justify-center items-center px-6 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">

                Simpan Karyawan
            </button>

        </div>

    </form>

</div>
@endsection
