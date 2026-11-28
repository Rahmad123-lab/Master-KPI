
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1440px] space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
        <div>
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-blue-600">Periode KPI</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.8"/>
                        <path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">
                        KPI Management System
                    </p>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                        Periode KPI
                    </h1>
                </div>
            </div>

            <p class="mt-3 text-sm text-slate-500">
                Kelola dan pantau periode penilaian KPI bulanan Departemen Power Station.
            </p>
        </div>

        <button type="button"
                onclick="openPeriodModal()"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Tambah Periode
        </button>
    </div>


    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 9v4m0 4h.01M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

                <div>
                    <p class="text-sm font-bold text-red-800">Terjadi kesalahan</p>
                    <ul class="mt-1 list-inside list-disc text-xs text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif


    {{-- STATISTICS --}}
    <section>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Ringkasan Periode</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Status seluruh periode penilaian KPI.
                </p>
            </div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-semibold text-slate-500">
                DATA TERKINI
            </span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;"
     class="period-statistics">

            {{-- TOTAL --}}
            <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Periode</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.8"/>
                            <path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ $statistics['total'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Seluruh periode</p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-slate-400"></div>
            </div>

            {{-- DRAFT --}}
            <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Draft</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ $statistics['draft'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Belum dibuka</p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-amber-400"></div>
            </div>

            {{-- OPEN --}}
            <div class="relative overflow-hidden rounded-xl border border-blue-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Open</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold tracking-tight text-blue-600 tabular-nums">
                    {{ $statistics['open'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Sedang berjalan</p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
            </div>

            {{-- PUBLISHED --}}
            <div class="relative overflow-hidden rounded-xl border border-emerald-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Published</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="m5 12 4 4L19 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold tracking-tight text-emerald-600 tabular-nums">
                    {{ $statistics['published'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Sudah diterbitkan</p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-emerald-500"></div>
            </div>

            {{-- CLOSED --}}
            <div class="relative overflow-hidden rounded-xl border border-red-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Closed</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M8 11V7a4 4 0 1 1 8 0v4m-9 0h10a2 2 0 0 1 2 2v7H5v-7a2 2 0 0 1 2-2Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold tracking-tight text-red-600 tabular-nums">
                    {{ $statistics['closed'] }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">Telah ditutup</p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-red-500"></div>
            </div>

        </div>
    </section>


    {{-- TABLE --}}
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- TABLE HEADER --}}
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Periode Penilaian</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Kelola dan pantau seluruh periode KPI yang terdaftar.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="flex h-8 items-center rounded-lg bg-blue-50 px-3 text-xs font-semibold text-blue-700">
                    {{ $periods->total() }} Periode
                </span>
            </div>
        </div>


        {{-- TABLE CONTENT --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left">

                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-200">
                        <th class="w-16 px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            No.
                        </th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Periode Penilaian
                        </th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Bulan
                        </th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Tahun
                        </th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Status
                        </th>
                        <th class="px-5 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Tanggal Dibuat
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($periods as $index => $period)
                        <tr class="transition duration-150 hover:bg-blue-50/30">

                            <td class="px-5 py-4 text-xs font-medium text-slate-400">
                                {{ $periods->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.8"/>
                                            <path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <a href="{{ route('admin.kpi-periods.show', $period->id) }}"
                                        class="text-sm font-bold text-slate-800 transition hover:text-blue-600 hover:underline">
                                            {{ $period->period_name }}
                                        </a>

                                        <p class="mt-1 text-[10px] text-slate-400">
                                            ID #{{ $period->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-xs font-medium text-slate-600">
                                {{ $period->month }}
                            </td>

                            <td class="px-5 py-4 text-xs font-semibold text-slate-700">
                                {{ $period->year }}
                            </td>

                            <td class="px-5 py-4">
                                @if($period->status === 'draft')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-bold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Draft
                                    </span>
                                @elseif($period->status === 'open')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-bold text-blue-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                        Open
                                    </span>
                                @elseif($period->status === 'published')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-bold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Published
                                    </span>
                                @elseif($period->status === 'closed')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-[10px] font-bold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Closed
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-bold text-slate-600">
                                        {{ ucfirst($period->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $period->created_at?->format('d M Y, H:i') ?? '-' }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-20 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.5"/>
                                        <path d="M16 2v4M8 2v4M3 10h18M8 14h3m-3 3h8" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>

                                <h3 class="mt-5 text-sm font-bold text-slate-800">
                                    Belum Ada Periode KPI
                                </h3>

                                <p class="mx-auto mt-2 max-w-sm text-xs leading-relaxed text-slate-400">
                                    Belum ada periode penilaian yang terdaftar.
                                    Buat periode pertama untuk memulai pengelolaan KPI.
                                </p>

                                <button type="button"
                                        onclick="openPeriodModal()"
                                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-700">
                                    <span>+</span>
                                    Buat Periode Pertama
                                </button>

                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>


        {{-- PAGINATION --}}
        @if($periods->hasPages())
            <div class="flex flex-col justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
                <p class="text-xs text-slate-400">
                    Menampilkan {{ $periods->firstItem() }}–{{ $periods->lastItem() }}
                    dari {{ $periods->total() }} periode
                </p>

                {{ $periods->links() }}
            </div>
        @endif

    </section>


    {{-- FOOTER --}}
    <div class="flex flex-col justify-between gap-2 pb-2 text-[11px] text-slate-400 sm:flex-row">
        <span>Departemen Kendali dan Pengukuran Jikong</span>
        <span>KPI Management System © {{ date('Y') }}</span>
    </div>

</div>


{{-- CREATE PERIOD MODAL --}}
<div id="createPeriodModal"
     class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/50 p-4 backdrop-blur-sm">

    <div class="my-auto w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

        {{-- MODAL HEADER --}}
        <div class="relative overflow-hidden bg-slate-900 px-6 py-6">
            <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-blue-500/20 blur-2xl"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        Tambah Periode KPI
                    </h3>
                    <p class="mt-1 text-xs text-slate-300">
                        Buat periode penilaian bulanan baru.
                    </p>
                </div>

                <button type="button"
                        onclick="closePeriodModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 text-xl text-white transition hover:bg-white/10">
                    &times;
                </button>
            </div>
        </div>


        {{-- MODAL FORM --}}
        <form action="{{ route('admin.kpi-periods.store') }}" method="POST">
            @csrf

            <div class="space-y-5 p-6">

                <div>
                    <label for="month" class="mb-2 block text-xs font-bold text-slate-700">
                        Bulan Penilaian
                    </label>

                    <select name="month" id="month" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        <option value="">Pilih bulan</option>
                        @foreach([
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ] as $number => $name)
                            <option value="{{ $number }}"
                                {{ old('month') == $number ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div>
                    <label for="year" class="mb-2 block text-xs font-bold text-slate-700">
                        Tahun Penilaian
                    </label>

                    <input type="number"
                           name="year"
                           id="year"
                           min="2020"
                           max="2100"
                           value="{{ old('year', date('Y')) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>


                <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="1.7"/>
                            <path d="M12 11v5m0-8h.01" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>

                        <div>
                            <p class="text-xs font-bold text-blue-900">
                                Status awal: Draft
                            </p>
                            <p class="mt-1 text-[11px] leading-relaxed text-blue-700">
                                Periode baru belum aktif untuk penilaian.
                                Admin dapat mengatur statusnya pada tahap berikutnya.
                            </p>
                        </div>
                    </div>
                </div>

            </div>


            {{-- MODAL FOOTER --}}
            <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4">
                <button type="button"
                        onclick="closePeriodModal()"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                    Batal
                </button>

                <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700">
                    Simpan Periode
                </button>
            </div>

        </form>
    </div>
</div>


{{-- MODAL SCRIPT --}}
<script>
    function openPeriodModal() {
        const modal = document.getElementById('createPeriodModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePeriodModal() {
        const modal = document.getElementById('createPeriodModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePeriodModal();
        }
    });

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function () {
            openPeriodModal();
        });
    @endif
</script>
<style>
    @media (max-width: 1100px) {
        .period-statistics {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        }
    }

    @media (max-width: 640px) {
        .period-statistics {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }
</style>
@endsection
