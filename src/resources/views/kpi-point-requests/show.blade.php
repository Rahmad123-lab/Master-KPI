@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('kpi-point-requests.index') }}"
           class="text-sm text-blue-600 hover:text-blue-800">
            ← Kembali ke Daftar Pengajuan
        </a>

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mt-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Detail Pengajuan Point KPI
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Nomor: {{ $pointRequest->request_number }}
                </p>
            </div>

            @php
                $statusClass = match($pointRequest->status) {
                    'draft' => 'bg-slate-100 text-slate-700',
                    'submitted' => 'bg-amber-100 text-amber-700',
                    'approved' => 'bg-green-100 text-green-700',
                    'rejected' => 'bg-red-100 text-red-700',
                    default => 'bg-slate-100 text-slate-700',
                };

                $statusLabel = match($pointRequest->status) {
                    'draft' => 'Draft',
                    'submitted' => 'Menunggu Review',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    default => ucfirst($pointRequest->status),
                };
            @endphp

            <span class="inline-flex px-4 py-2 rounded-full text-sm font-semibold {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
        <h2 class="font-semibold text-slate-800 border-b pb-3">
            Informasi Pengajuan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-xs text-slate-500">Karyawan Penerima Point</p>
                <p class="font-medium text-slate-800 mt-1">
                    {{ $pointRequest->employee->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">NIK</p>
                <p class="font-medium text-slate-800 mt-1">
                    {{ $pointRequest->employee->nik ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Periode KPI</p>
                <p class="font-medium text-slate-800 mt-1">
                    {{ $pointRequest->period->period_name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Kategori</p>
                <p class="font-medium text-slate-800 mt-1">
                    {{ $pointRequest->rule->rule_name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Tanggal Kegiatan</p>
                <p class="font-medium text-slate-800 mt-1">
                    {{ $pointRequest->event_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Karyawan Penerima Po<p class="text-xs text-slate-500">Diajukan Oleh (Section Head)</p>int</p>
                <p class="font-medium text-slate-800 mt-1">
                    {{ $pointRequest->submitter->name ?? '-' }}
                </p>
            </div>

        </div>

        <div class="border-t pt-5">
            <p class="text-xs text-slate-500">Judul Kegiatan</p>
            <p class="font-semibold text-slate-800 mt-1">
                {{ $pointRequest->title }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-500">Deskripsi Kegiatan</p>
            <p class="text-sm text-slate-700 mt-2 whitespace-pre-line">
                {{ $pointRequest->description }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 border-b pb-3 mb-4">
            Informasi Point
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-slate-500">Usulan Point</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">
                    {{ number_format((float) $pointRequest->proposed_points, 2, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Point Disetujui</p>
                <p class="text-2xl font-bold text-green-600 mt-1">
                    {{ $pointRequest->approved_points !== null
                        ? number_format((float) $pointRequest->approved_points, 2, ',', '.')
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 border-b pb-3 mb-4">
            Bukti Pendukung
        </h2>

        
        @forelse($pointRequest->evidences as $evidence)
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 py-3 border-b last:border-0">

                <div>
                    <p class="text-sm font-medium text-slate-800">
                        {{ $evidence->file_name }}
                    </p>

                    <p class="text-xs text-slate-500 mt-1">
                        {{ number_format(($evidence->file_size ?? 0) / 1024, 1) }} KB
                    </p>

                    <p class="text-xs text-slate-500 mt-1">
                        Diunggah oleh:
                        {{ $evidence->uploader->name ?? '-' }}
                    </p>
                </div>

                <a href="{{ route('kpi-point-requests.evidences.download', [
                    $pointRequest->id,
                    $evidence->id
                ]) }}"
                class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Download
                </a>

            </div>
        @empty
            <p class="text-sm text-slate-500">
                Belum ada bukti pendukung.
            </p>
        @endforelse

    </div>

    @if($pointRequest->reviewer)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="font-semibold text-slate-800 border-b pb-3 mb-4">
                Hasil Review
            </h2>

            <p class="text-sm text-slate-700">
                Disetujui/Diperiksa Oleh:
{{ $pointRequest->reviewer->name }}
            </p>

            <p class="text-sm text-slate-700 mt-2">
                Waktu review:
                {{ $pointRequest->reviewed_at?->format('d/m/Y H:i') ?? '-' }}
            </p>

            <p class="text-sm text-slate-700 mt-2 whitespace-pre-line">
                Catatan: {{ $pointRequest->review_notes ?: '-' }}
            </p>
        </div>
    @endif

    @if($canSubmit)

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="font-semibold text-slate-800 mb-3">
                Kirim Pengajuan
            </h2>

            <p class="text-sm text-slate-500 mb-4">
                Pastikan data dan bukti pendukung sudah benar sebelum dikirim untuk review.
            </p>

            <form action="{{ route('kpi-point-requests.submit', $pointRequest->id) }}"
                  method="POST"
                  onsubmit="return confirm('Kirim pengajuan ini untuk ditinjau?')">
                @csrf

                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Kirim untuk Review
                </button>
            </form>
        </div>
    @endif

    @if($canReview)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            <h2 class="font-semibold text-slate-800">
                Review Pengajuan
            </h2>

            <form action="{{ route('kpi-point-requests.approve', $pointRequest->id) }}"
                  method="POST"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Point yang Disetujui
                    </label>

                    <input type="number"
                           name="approved_points"
                           min="0.01"
                           max="100"
                           step="0.01"
                           value="{{ old('approved_points', $pointRequest->proposed_points) }}"
                           required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Catatan Review
                    </label>

                    <textarea name="review_notes"
                              rows="3"
                              class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Catatan hasil pemeriksaan...">{{ old('review_notes') }}</textarea>
                </div>

                <button type="submit"
                        onclick="return confirm('Setujui pengajuan ini?')"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Setujui Pengajuan
                </button>
            </form>

            <div class="border-t border-slate-200 pt-5">
                <form action="{{ route('kpi-point-requests.reject', $pointRequest->id) }}"
                      method="POST"
                      onsubmit="return confirm('Tolak pengajuan ini?')"
                      class="space-y-3">
                    @csrf

                    <label class="block text-sm font-medium text-slate-700">
                        Alasan Penolakan
                    </label>

                    <textarea name="review_notes"
                              rows="3"
                              required
                              class="w-full rounded-lg border-slate-300 text-sm focus:border-red-500 focus:ring-red-500"
                              placeholder="Tuliskan alasan penolakan..."></textarea>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">
                        Tolak Pengajuan
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 border-b pb-3 mb-4">
            Riwayat Status
        </h2>

        @forelse($pointRequest->logs as $log)
            <div class="py-3 border-b last:border-0">
                <p class="text-sm font-semibold text-slate-800">
                    {{ ucfirst($log->new_status) }}
                </p>

                <p class="text-xs text-slate-500 mt-1">
                    {{ $log->actor->name ?? '-' }}
                    · {{ $log->created_at?->format('d/m/Y H:i') }}
                </p>

                @if($log->notes)
                    <p class="text-sm text-slate-600 mt-1">
                        {{ $log->notes }}
                    </p>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">
                Belum ada riwayat aktivitas.
            </p>
        @endforelse
    </div>

</div>
@endsection