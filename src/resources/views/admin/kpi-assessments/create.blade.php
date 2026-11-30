
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1200px] space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('kpi-assessments.index') }}" class="hover:text-blue-600">
                Penilaian KPI
            </a>
            <span>/</span>
            <span class="text-blue-600">Buat Penilaian</span>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 5v14m-7-7h14"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">
                    KPI Management System
                </p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Buat Penilaian KPI
                </h1>
            </div>
        </div>

        <p class="mt-3 text-sm text-slate-500">
            Pilih periode dan karyawan yang menjadi tanggung jawab penilaian Anda.
        </p>
    </div>

    {{-- ERROR --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-bold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMATION --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
        <div class="flex gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                <path d="M12 11v5m0-8h.01"
                      stroke-width="1.8"
                      stroke-linecap="round"/>
            </svg>

            <div>
                <p class="text-sm font-bold text-blue-800">
                    Informasi pembuatan assessment
                </p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700">
                    Daftar karyawan akan menyesuaikan periode yang dipilih.
                    Assessment baru akan dibuat dengan status Draft dan menjadi
                    tanggung jawab Section Head sesuai pemetaan periode KPI.
                    Setiap karyawan hanya dapat memiliki satu assessment dalam satu periode.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('kpi-assessments.store') }}"
          method="POST"
          id="assessmentForm"
          class="space-y-6">

        @csrf

        {{-- PERIOD --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="mb-4">
                <h2 class="text-sm font-bold text-slate-800">
                    1. Pilih Periode KPI
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Tentukan periode penilaian yang akan dibuat.
                </p>
            </div>

            <div class="max-w-xl">
                <label for="period_id"
                       class="mb-2 block text-xs font-semibold text-slate-600">
                    Periode Penilaian <span class="text-red-500">*</span>
                </label>

                <select name="period_id"
                        id="period_id"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                    <option value="">Pilih periode KPI</option>

                    @foreach($periods as $period)
                        <option value="{{ $period->id }}"
                            {{ (string) old('period_id') === (string) $period->id ? 'selected' : '' }}>
                            {{ $period->period_name }}
                        </option>
                    @endforeach
                </select>

                @error('period_id')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- EMPLOYEE SELECTION --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- SECTION HEADER --}}
            <div class="border-b border-slate-200 p-5">

                <h2 class="text-sm font-bold text-slate-800">
                    2. Pilih Karyawan
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Daftar hanya menampilkan karyawan yang menjadi tanggung jawab Anda pada periode terpilih.
                </p>

                {{-- SEARCH --}}
                <div class="mt-4">
                    <label for="employeeSearch"
                           class="mb-2 block text-xs font-semibold text-slate-600">
                        Cari Karyawan
                    </label>

                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.8"/>
                            <path d="m16 16 5 5"
                                  stroke-width="1.8"
                                  stroke-linecap="round"/>
                        </svg>

                        <input type="text"
                               id="employeeSearch"
                               placeholder="Cari nama atau NIK karyawan..."
                               autocomplete="off"
                               class="w-full rounded-xl border border-slate-200 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                {{-- SELECT ALL & COUNTER --}}
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-600">
                        <input type="checkbox"
                               id="selectAll"
                               class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        Pilih semua hasil pencarian
                    </label>

                    <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700">
                        <span id="selectedCount">0</span> karyawan dipilih
                    </span>

                </div>
            </div>

            {{-- EMPLOYEE LIST --}}
            <div class="max-h-[520px] overflow-y-auto p-3">

                {{-- SELECT PERIOD NOTICE --}}
                <div id="selectPeriodNotice"
                     class="px-4 py-16 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                        <svg class="h-7 w-7"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path d="M4 7h16M7 3v8m10-8v8M5 11h14v9H5z"
                                  stroke-width="1.7"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <p class="mt-4 text-sm font-bold text-slate-700">
                        Pilih Periode KPI
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Pilih periode terlebih dahulu untuk melihat daftar karyawan.
                    </p>
                </div>

                {{-- EMPLOYEE ITEMS --}}
                @forelse($employees as $employee)

                    <label class="employee-item hidden flex cursor-pointer items-center gap-3 border-b border-slate-100 px-3 py-3 transition-all duration-200 last:border-b-0 hover:rounded-lg hover:border-blue-100 hover:bg-blue-50/60"
                           data-name="{{ strtolower($employee->name) }}"
                           data-nik="{{ strtolower($employee->nik ?? '') }}"
                           data-period-ids="{{ implode(',', $eligiblePeriodIds[$employee->id] ?? []) }}">

                        {{-- CHECKBOX --}}
                        <input type="checkbox"
                               name="employee_ids[]"
                               value="{{ $employee->id }}"
                               class="employee-checkbox h-4 w-4 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ in_array($employee->id, old('employee_ids', [])) ? 'checked' : '' }}>

                        {{-- AVATAR --}}
                        <div class="employee-avatar flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-slate-600 transition-colors duration-200">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>

                        {{-- EMPLOYEE INFORMATION --}}
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">
                                {{ $employee->name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                NIK: {{ $employee->nik }}
                                <span class="mx-1">·</span>
                                {{ $employee->position ?: 'Karyawan' }}
                            </p>
                        </div>

                        {{-- SELECTED BADGE --}}
                        <span class="employee-check hidden shrink-0 items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-[10px] font-bold text-blue-700">

                            <svg class="h-3 w-3"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"
                                      stroke-width="2"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>

                            Dipilih
                        </span>

                    </label>

                @empty

                    <div class="px-4 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm4 5a4 4 0 0 1 0 8"
                                      stroke-width="1.7"
                                      stroke-linecap="round"/>
                            </svg>
                        </div>

                        <p class="mt-4 text-sm font-bold text-slate-700">
                            Tidak Ada Karyawan
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Belum ditemukan karyawan aktif yang dapat dipilih.
                        </p>
                    </div>

                @endforelse

                {{-- NO RESULTS --}}
                <div id="noSearchResults"
                     class="hidden px-4 py-12 text-center">

                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.8"/>
                            <path d="m16 16 5 5"
                                  stroke-width="1.8"
                                  stroke-linecap="round"/>
                        </svg>
                    </div>

                    <p class="mt-3 text-sm font-semibold text-slate-700">
                        Karyawan tidak ditemukan
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Tidak ada karyawan yang sesuai dengan periode atau pencarian.
                    </p>
                </div>

            </div>

            {{-- VALIDATION --}}
            @error('employee_ids')
                <div class="border-t border-red-100 bg-red-50 px-5 py-3 text-xs text-red-600">
                    {{ $message }}
                </div>
            @enderror

        </section>

        {{-- ACTIONS --}}
        <div class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center">

            <a href="{{ route('kpi-assessments.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                Kembali
            </a>

            <button type="submit"
                    id="submitButton"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path d="M12 5v14m-7-7h14"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>

                Buat Assessment
            </button>

        </div>

    </form>

    {{-- FOOTER --}}
    <div class="flex justify-between gap-2 pb-2 text-[11px] text-slate-400">
        <span>Departemen Kendali dan Pengukuran Jikong</span>
        <span>KPI Management System © {{ date('Y') }}</span>
    </div>

</div>

{{-- EMPLOYEE SELECTION SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const periodSelect = document.getElementById('period_id');
    const searchInput = document.getElementById('employeeSearch');
    const selectAll = document.getElementById('selectAll');

    const checkboxes = Array.from(
        document.querySelectorAll('.employee-checkbox')
    );

    const items = Array.from(
        document.querySelectorAll('.employee-item')
    );

    const selectedCount = document.getElementById('selectedCount');
    const noResults = document.getElementById('noSearchResults');
    const selectPeriodNotice = document.getElementById('selectPeriodNotice');
    const form = document.getElementById('assessmentForm');

    /**
     * Update indikator dan jumlah karyawan terpilih.
     */
    function updateSelection() {

        const selected = checkboxes.filter(item =>
            item.checked && !item.disabled
        );

        selectedCount.textContent = selected.length;

        items.forEach(item => {

            const checkbox = item.querySelector('.employee-checkbox');
            const badge = item.querySelector('.employee-check');
            const avatar = item.querySelector('.employee-avatar');

            const isSelected = checkbox.checked;

            // Badge
            badge.classList.toggle('hidden', !isSelected);
            badge.classList.toggle('flex', isSelected);

            // Row
            item.classList.toggle('border-blue-200', isSelected);
            item.classList.toggle('bg-blue-50', isSelected);
            item.classList.toggle('rounded-lg', isSelected);

            // Avatar
            avatar.classList.toggle('bg-blue-100', isSelected);
            avatar.classList.toggle('text-blue-700', isSelected);

        });

        const visibleCheckboxes = items
            .filter(item => !item.classList.contains('hidden'))
            .map(item => item.querySelector('.employee-checkbox'));

        selectAll.checked =
            visibleCheckboxes.length > 0 &&
            visibleCheckboxes.every(item => item.checked);

        selectAll.indeterminate =
            visibleCheckboxes.some(item => item.checked) &&
            !visibleCheckboxes.every(item => item.checked);
    }

    /**
     * Filter karyawan berdasarkan periode dan pencarian.
     */
    function filterEmployees() {

        const keyword = searchInput.value.trim().toLowerCase();
        const selectedPeriod = periodSelect.value;

        let visibleCount = 0;

        // Tampilkan instruksi jika periode belum dipilih.
        selectPeriodNotice.classList.toggle(
            'hidden',
            selectedPeriod !== ''
        );

        items.forEach(item => {

            const name = item.dataset.name || '';
            const nik = item.dataset.nik || '';

            const allowedPeriods = (item.dataset.periodIds || '')
                .split(',')
                .filter(Boolean);

            const periodAllowed =
                selectedPeriod !== '' &&
                allowedPeriods.includes(selectedPeriod);

            const keywordMatched =
                name.includes(keyword) ||
                nik.includes(keyword);

            const visible = periodAllowed && keywordMatched;

            item.classList.toggle('hidden', !visible);

            const checkbox = item.querySelector('.employee-checkbox');

            // Hilangkan pilihan jika karyawan tidak tersedia pada periode.
            if (!periodAllowed) {
                checkbox.checked = false;
            }

            if (visible) {
                visibleCount++;
            }

        });

        // Pesan ketika tidak ada hasil.
        noResults.classList.toggle(
            'hidden',
            selectedPeriod === '' || visibleCount > 0
        );

        updateSelection();
    }

    /**
     * Event checkbox individual.
     */
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelection);
    });

    /**
     * Event perubahan periode.
     */
    periodSelect.addEventListener('change', function () {

        // Reset seluruh pilihan ketika periode diganti.
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });

        filterEmployees();
    });

    /**
     * Event pencarian.
     */
    searchInput.addEventListener('input', filterEmployees);

    /**
     * Pilih semua hasil yang sedang terlihat.
     */
    selectAll.addEventListener('change', function () {

        items.forEach(item => {

            if (item.classList.contains('hidden')) {
                return;
            }

            const checkbox = item.querySelector('.employee-checkbox');

            checkbox.checked = selectAll.checked;
        });

        updateSelection();
    });

    /**
     * Validasi sebelum submit.
     */
    form.addEventListener('submit', function (event) {

        const selected = checkboxes.filter(item => item.checked);
        const period = periodSelect.value;

        if (!period) {
            event.preventDefault();
            alert('Silakan pilih periode KPI terlebih dahulu.');
            return;
        }

        if (selected.length === 0) {
            event.preventDefault();
            alert('Silakan pilih minimal satu karyawan.');
        }

    });

    /**
     * Inisialisasi halaman.
     * Mempertahankan periode lama jika validasi sebelumnya gagal.
     */
    filterEmployees();

});
</script>
@endsection
