@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('kpi-point-requests.index') }}"
                   class="transition hover:text-blue-600">
                    Pengajuan Point KPI
                </a>
                <span>/</span>
                <span class="text-blue-600">Buat Pengajuan</span>
            </div>

            <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                KPI POINT REQUEST
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Pengajuan Penambahan Point KPI
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Ajukan penambahan point KPI karyawan berdasarkan kontribusi atau pencapaian khusus.
            </p>
        </div>

        <a href="{{ route('kpi-point-requests.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- NOTIFICATION --}}
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="text-sm font-bold text-red-800">
                Periksa kembali data pengajuan:
            </p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kpi-point-requests.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf

        {{-- EMPLOYEE --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-sm font-bold text-slate-800">
                    01. Karyawan Penerima
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Tentukan karyawan yang menerima tambahan point KPI.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="employee_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Karyawan <span class="text-red-500">*</span>
                    </label>

                    <select id="employee_id"
                            name="employee_id"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih karyawan penerima</option>

                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected(old('employee_id') == $employee->id)>
                                {{ $employee->name }}
                                — {{ $employee->nik }}
                                — {{ $employee->position ?: 'Karyawan' }}
                            </option>
                        @endforeach
                    </select>

                    @error('employee_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-400">
                        Daftar hanya menampilkan karyawan aktif Departemen Kendali & Pengukuran.
                    </p>
                </div>

                <div>
                    <label for="kpi_period_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Periode KPI <span class="text-red-500">*</span>
                    </label>

                    <select id="kpi_period_id"
                            name="kpi_period_id"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih periode KPI</option>

                        @foreach($periods as $period)
                            <option value="{{ $period->id }}"
                                @selected(old('kpi_period_id') == $period->id)>
                                {{ $period->month_name ?? $period->month }}
                                {{ $period->year }}
                                — {{ ucfirst($period->status) }}
                            </option>
                        @endforeach
                    </select>

                    @error('kpi_period_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="event_date"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Kejadian <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           id="event_date"
                           name="event_date"
                           value="{{ old('event_date', now()->format('Y-m-d')) }}"
                           max="{{ now()->format('Y-m-d') }}"
                           required
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('event_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- POINT CATEGORY --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-sm font-bold text-slate-800">
                    02. Kategori dan Usulan Point
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Pilih kategori yang paling sesuai dengan kontribusi karyawan.
                </p>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <label for="kpi_point_rule_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Kategori Point KPI <span class="text-red-500">*</span>
                    </label>

                    <select id="kpi_point_rule_id"
                            name="kpi_point_rule_id"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih kategori pengajuan</option>

                        @foreach($rules as $rule)
                            <option value="{{ $rule->id }}"
                                    data-points="{{ $rule->suggested_points }}"
                                    data-guideline="{{ $rule->point_guideline }}"
                                    @selected(old('kpi_point_rule_id') == $rule->id)>
                                {{ $rule->rule_code }} — {{ $rule->rule_name }}
                                (Saran {{ number_format((float) $rule->suggested_points, 2) }} point)
                            </option>
                        @endforeach
                    </select>

                    @error('kpi_point_rule_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="guidelineBox"
                     class="hidden rounded-lg border border-blue-100 bg-blue-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-blue-700">
                        Pedoman Kategori
                    </p>
                    <p id="guidelineText"
                       class="mt-2 whitespace-pre-line text-sm leading-relaxed text-blue-900"></p>
                </div>

                <div class="max-w-sm">
                    <label for="proposed_points"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Jumlah Point yang Diusulkan <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <input type="number"
                               id="proposed_points"
                               name="proposed_points"
                               value="{{ old('proposed_points') }}"
                               min="0.01"
                               max="100"
                               step="0.01"
                               required
                               placeholder="Contoh: 2"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 pr-20 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">
                            POINT
                        </span>
                    </div>

                    @error('proposed_points')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-400">
                        Nilai ini merupakan usulan Section Head. Nilai akhir ditentukan oleh Deputy Department Head.
                    </p>
                </div>
            </div>
        </section>

        {{-- DESCRIPTION --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-sm font-bold text-slate-800">
                    03. Detail Kontribusi
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Jelaskan kontribusi atau pencapaian yang menjadi dasar pengajuan.
                </p>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <label for="title"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Judul Pengajuan <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           maxlength="255"
                           required
                           placeholder="Contoh: Perbaikan sistem instrumentasi pada area boiler"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi dan Alasan Pengajuan <span class="text-red-500">*</span>
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="6"
                              required
                              placeholder="Jelaskan kondisi awal, tindakan yang dilakukan karyawan, hasil yang dicapai, serta dampaknya terhadap operasional..."
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- EVIDENCE --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-sm font-bold text-slate-800">
                    04. Bukti Pendukung
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Lampirkan dokumentasi atau dokumen pendukung pengajuan.
                </p>
            </div>

            <div class="p-6">
                <label for="evidences"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Upload Bukti
                </label>

                <input type="file"
                       id="evidences"
                       name="evidences[]"
                       multiple
                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xlsx"
                       class="block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:rounded-l-lg file:border-0 file:bg-slate-100 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200">

                @error('evidences')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                @error('evidences.*')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-3 rounded-lg bg-slate-50 p-4">
                    <p class="text-xs font-semibold text-slate-600">
                        Ketentuan lampiran:
                    </p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-slate-500">
                        <li>Format: JPG, JPEG, PNG, PDF, DOC, DOCX, XLSX.</li>
                        <li>Maksimal 10 file dalam satu pengajuan.</li>
                        <li>Ukuran maksimal setiap file 5 MB.</li>
                        <li>Unggah bukti yang relevan dengan kontribusi karyawan.</li>
                    </ul>
                </div>

                <div id="selectedFiles"
                     class="mt-3 hidden rounded-lg border border-slate-200 p-3">
                    <p class="mb-2 text-xs font-bold text-slate-700">
                        File yang dipilih
                    </p>
                    <ul id="selectedFilesList"
                        class="space-y-1 text-xs text-slate-600"></ul>
                </div>
            </div>
        </section>

        {{-- INFORMATION --}}
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
            <div class="flex gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 font-bold text-amber-700">
                    !
                </div>

                <div>
                    <h3 class="text-sm font-bold text-amber-900">
                        Informasi Proses Persetujuan
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-amber-800">
                        Pengajuan yang disimpan akan berstatus Draft. Setelah dikirim,
                        pengajuan diteruskan kepada Deputy Department Head untuk ditinjau.
                        Point baru dianggap disetujui setelah mendapatkan persetujuan
                        Deputy Department Head.
                    </p>
                </div>
            </div>
        </div>

        {{-- ACTION --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('kpi-point-requests.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                Simpan sebagai Draft
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ruleSelect = document.getElementById('kpi_point_rule_id');
    const pointsInput = document.getElementById('proposed_points');
    const guidelineBox = document.getElementById('guidelineBox');
    const guidelineText = document.getElementById('guidelineText');

    const evidenceInput = document.getElementById('evidences');
    const selectedFiles = document.getElementById('selectedFiles');
    const selectedFilesList = document.getElementById('selectedFilesList');

    function updateRuleInformation() {
        const selectedOption = ruleSelect.options[ruleSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            guidelineBox.classList.add('hidden');
            guidelineText.textContent = '';
            return;
        }

        const suggestedPoints = selectedOption.dataset.points;
        const guideline = selectedOption.dataset.guideline;

        if (suggestedPoints && !pointsInput.value) {
            pointsInput.value = suggestedPoints;
        }

        if (guideline && guideline.trim() !== '') {
            guidelineText.textContent = guideline;
            guidelineBox.classList.remove('hidden');
        } else {
            guidelineText.textContent = 'Tidak ada pedoman tambahan untuk kategori ini.';
            guidelineBox.classList.remove('hidden');
        }
    }

    ruleSelect.addEventListener('change', function () {
        const selectedOption = ruleSelect.options[ruleSelect.selectedIndex];

        pointsInput.value = selectedOption.dataset.points || '';
        updateRuleInformation();
    });

    evidenceInput.addEventListener('change', function () {
        selectedFilesList.innerHTML = '';

        const files = Array.from(evidenceInput.files);

        if (files.length === 0) {
            selectedFiles.classList.add('hidden');
            return;
        }

        selectedFiles.classList.remove('hidden');

        files.forEach(function (file) {
            const item = document.createElement('li');
            const size = (file.size / 1024 / 1024).toFixed(2);

            item.textContent = file.name + ' (' + size + ' MB)';
            selectedFilesList.appendChild(item);
        });
    });

    updateRuleInformation();
});
</script>
@endsection
