
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('kpi-point-requests.index') }}"
           class="text-sm text-blue-600 hover:text-blue-800">
            ← Kembali ke Daftar Pengajuan
        </a>

        <h1 class="text-2xl font-bold text-slate-800 mt-3">
            Form Pengajuan Penambahan Point KPI
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Lengkapi informasi kegiatan dan pencapaian yang diajukan.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700 text-sm">
                Terdapat kesalahan pada formulir:
            </p>
            <ul class="list-disc pl-5 mt-2 text-sm text-red-600">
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

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">

            <div class="border-b border-slate-100 pb-4">
                <h2 class="font-semibold text-slate-800">
                    1. Informasi Pengajuan
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Tentukan periode dan kategori kegiatan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Karyawan Penerima Point
                        <span class="text-red-500">*</span>
                    </label>

                    <select name="employee_id"
                            required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">Pilih Karyawan</option>

                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected(old('employee_id') == $employee->id)>
                                {{ $employee->name }}
                                — {{ $employee->nik }}
                                ({{ $employee->position }})
                            </option>
                        @endforeach

                    </select>

                    <p class="text-xs text-slate-500 mt-2">
                        Pilih karyawan yang menerima penambahan point KPI.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Periode KPI <span class="text-red-500">*</span>
                    </label>

                    <select name="kpi_period_id" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Periode</option>
                        @foreach($periods as $period)
                            <option value="{{ $period->id }}"
                                @selected(old('kpi_period_id') == $period->id)>
                                {{ $period->period_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Kategori Penambahan Point <span class="text-red-500">*</span>
                    </label>

                    <select name="kpi_point_rule_id" id="pointRule"
                            required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Kategori</option>

                        @foreach($rules as $rule)
                            <option value="{{ $rule->id }}"
                                    data-points="{{ $rule->suggested_points }}"
                                    @selected(old('kpi_point_rule_id') == $rule->id)>
                                {{ $rule->rule_name }}
                            </option>
                        @endforeach
                    </select>

                    <p id="ruleGuideline"
                       class="text-xs text-slate-500 mt-2">
                        Pilih kategori untuk melihat pedoman penambahan point.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tanggal Kegiatan <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="event_date"
                           value="{{ old('event_date') }}"
                           max="{{ date('Y-m-d') }}"
                           required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Usulan Point <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="proposed_points"
                           id="proposedPoints"
                           value="{{ old('proposed_points') }}"
                           min="0.01"
                           max="100"
                           step="0.01"
                           required
                           placeholder="Contoh: 2"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                    <p class="text-xs text-slate-500 mt-2">
                        Nilai ini merupakan usulan dan belum menjadi point yang disetujui.
                    </p>
                </div>

            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">

            <div class="border-b border-slate-100 pb-4">
                <h2 class="font-semibold text-slate-800">
                    2. Detail Kegiatan
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Jelaskan pencapaian atau kontribusi yang dilakukan.
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Judul Kegiatan <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       maxlength="255"
                       required
                       placeholder="Contoh: Perbaikan transmitter pressure unit boiler"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Deskripsi Kegiatan <span class="text-red-500">*</span>
                </label>

                <textarea name="description"
                          rows="5"
                          required
                          placeholder="Jelaskan latar belakang, tindakan yang dilakukan, hasil, manfaat, dan kontribusi kegiatan..."
                          class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">

            <div>
                <h2 class="font-semibold text-slate-800">
                    3. Bukti Pendukung
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Bukti dapat berupa foto, dokumen, laporan pekerjaan, atau surat penugasan.
                </p>
            </div>

            <div class="rounded-lg border-2 border-dashed border-slate-300 p-6 text-center">
                <input type="file"
                       name="evidences[]"
                       id="evidences"
                       multiple
                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xlsx"
                       class="block w-full text-sm text-slate-600
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-lg file:border-0
                              file:text-sm file:font-semibold
                              file:bg-blue-50 file:text-blue-700
                              hover:file:bg-blue-100">

                <p class="text-xs text-slate-500 mt-3">
                    Format: JPG, PNG, PDF, DOC, DOCX, XLSX.
                    Maksimal 5 MB per file.
                </p>
            </div>

        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="{{ route('kpi-point-requests.index') }}"
               class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                Simpan Pengajuan
            </button>
        </div>

    </form>
</div>

<script>
    const pointRule = document.getElementById('pointRule');
    const proposedPoints = document.getElementById('proposedPoints');
    const ruleGuideline = document.getElementById('ruleGuideline');

    pointRule.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const points = selected.dataset.points;

        if (points !== undefined && points !== '') {
            proposedPoints.value = points;
        } else {
            proposedPoints.value = '';
        }
    });
</script>
@endsection
