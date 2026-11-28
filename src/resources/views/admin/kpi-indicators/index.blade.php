<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Master Indikator KPI
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola indikator Key Performance Indicator Departemen Kendali dan Pengukuran
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">
                    Daftar Indikator
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola target, kategori, dan bobot indikator KPI.
                </p>
            </div>

            <a href="{{ route('admin.kpi-indicators.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 5v14m-7-7h14"/>
                </svg>
                Tambah Indikator
            </a>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Summary -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Indikator</p>
                <p class="mt-2 text-3xl font-bold text-slate-800">
                    {{ $indicators->total() }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Indikator Aktif</p>
                <p class="mt-2 text-3xl font-bold text-green-600">
                    {{ \App\Models\KpiIndicator::where('is_active', true)->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Indikator Nonaktif</p>
                <p class="mt-2 text-3xl font-bold text-slate-500">
                    {{ \App\Models\KpiIndicator::where('is_active', false)->count() }}
                </p>
            </div>

        </div>

        <!-- Filter -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <form method="GET" action="{{ route('admin.kpi-indicators.index') }}"
                class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Indikator
                    </label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama, kode, atau kategori..."
                        class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Kategori
                    </label>
                    <select name="category"
                        class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                @selected(request('category') === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Status
                    </label>
                    <select name="status"
                        class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>
                            Aktif
                        </option>
                        <option value="inactive" @selected(request('status') === 'inactive')>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-4">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('admin.kpi-indicators.index') }}"
                        class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        <!-- Indicator Table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 p-5">
                <h3 class="font-bold text-slate-800">
                    Data Indikator KPI
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Daftar indikator yang digunakan dalam penilaian karyawan.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Kode</th>
                            <th class="px-5 py-4">Nama Indikator</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Target</th>
                            <th class="px-5 py-4">Bobot</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($indicators as $index => $indicator)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $indicators->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-600">
                                    {{ $indicator->indicator_code ?: '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $indicator->indicator_name }}
                                    </p>
                                    @if($indicator->description)
                                        <p class="mt-1 max-w-xs truncate text-xs text-slate-400">
                                            {{ $indicator->description }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                        {{ $indicator->category }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $indicator->target_value ?? '-' }}
                                    {{ $indicator->unit }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-700">
                                    {{ number_format((float) $indicator->weight, 2) }}%
                                </td>

                                <td class="px-5 py-4">
                                    @if($indicator->is_active)
                                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.kpi-indicators.edit', $indicator->id) }}"
                                            class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.kpi-indicators.destroy', $indicator->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus indikator ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-6 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 5h16M4 12h16M4 19h16"/>
                                        </svg>
                                    </div>

                                    <p class="mt-4 font-semibold text-slate-700">
                                        Belum ada indikator KPI
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Tambahkan indikator pertama untuk memulai pengelolaan KPI.
                                    </p>

                                    <a href="{{ route('admin.kpi-indicators.create') }}"
                                        class="mt-4 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                        Tambah Indikator
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            @if($indicators->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $indicators->links() }}
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
