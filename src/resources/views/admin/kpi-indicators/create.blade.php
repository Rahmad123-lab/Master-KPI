
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Tambah Indikator KPI
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Tambahkan indikator baru ke dalam master KPI departemen.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('admin.kpi-indicators.index') }}"
                class="hover:text-blue-600">
                Master Indikator
            </a>
            <span>/</span>
            <span class="font-medium text-slate-800">Tambah Indikator</span>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="font-semibold text-red-700">
                    Terdapat kesalahan pada input:
                </p>
                <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.kpi-indicators.store') }}"
            method="POST"
            class="space-y-6">

            @csrf

            <!-- Informasi Indikator -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        Informasi Indikator
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Masukkan identitas dan deskripsi indikator KPI.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <!-- Kode -->
                    <div>
                        <label for="indicator_code"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Kode Indikator
                        </label>

                        <input type="text"
                            id="indicator_code"
                            name="indicator_code"
                            value="{{ old('indicator_code') }}"
                            placeholder="Contoh: KPI-001"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        <p class="mt-1 text-xs text-slate-400">
                            Opsional, gunakan kode unik jika tersedia.
                        </p>
                    </div>

                    <!-- Nama -->
                    <div>
                        <label for="indicator_name"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Nama Indikator <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                            id="indicator_name"
                            name="indicator_name"
                            value="{{ old('indicator_name') }}"
                            required
                            placeholder="Masukkan nama indikator"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Kategori <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                            id="category"
                            name="category"
                            value="{{ old('category') }}"
                            required
                            placeholder="Contoh: Preventive Maintenance"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label for="unit"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Satuan Pengukuran
                        </label>

                        <input type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit') }}"
                            placeholder="Contoh: %, kali, jam, unit"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Target -->
                    <div>
                        <label for="target_value"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Target
                        </label>

                        <input type="number"
                            id="target_value"
                            name="target_value"
                            value="{{ old('target_value') }}"
                            min="0"
                            step="0.01"
                            placeholder="Contoh: 95"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label for="description"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Deskripsi / Metode Pengukuran
                        </label>

                        <textarea id="description"
                            name="description"
                            rows="4"
                            placeholder="Jelaskan indikator dan metode pengukurannya..."
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                    </div>

                </div>
            </div>

            <!-- Pengaturan Penilaian -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="font-bold text-slate-800">
                        Pengaturan Penilaian
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Tentukan bobot dan nilai maksimal indikator.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-3">

                    <!-- Bobot -->
                    <div>
                        <label for="weight"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Bobot (%) <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <input type="number"
                                id="weight"
                                name="weight"
                                value="{{ old('weight') }}"
                                required
                                min="0"
                                max="100"
                                step="0.01"
                                placeholder="Contoh: 20"
                                class="w-full rounded-lg border-slate-300 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                            <span class="absolute right-3 top-2.5 text-sm text-slate-400">%</span>
                        </div>
                    </div>

                    <!-- Max Score -->
                    <div>
                        <label for="max_score"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Nilai Maksimal <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                            id="max_score"
                            name="max_score"
                            value="{{ old('max_score', 100) }}"
                            required
                            min="0"
                            step="0.01"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order"
                            class="mb-2 block text-sm font-medium text-slate-700">
                            Urutan Tampilan
                        </label>

                        <input type="number"
                            id="sort_order"
                            name="sort_order"
                            value="{{ old('sort_order') }}"
                            min="0"
                            placeholder="Otomatis"
                            class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>
            </div>

            <!-- Status -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <label class="flex cursor-pointer items-start gap-3">
                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', '1') == '1')
                        class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                    <span>
                        <span class="block text-sm font-semibold text-slate-800">
                            Aktifkan indikator
                        </span>
                        <span class="mt-1 block text-xs text-slate-500">
                            Indikator aktif dapat digunakan dalam konfigurasi penilaian KPI.
                        </span>
                    </span>
                </label>

            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.kpi-indicators.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>

                    Simpan Indikator
                </button>

            </div>

        </form>
    </div>
</x-app-layout>
