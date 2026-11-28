
@extends('layouts.app')

@section('content')
@php
    $statusConfig = [
        'draft' => [
            'label' => 'Draft',
            'color' => '#92400e',
            'background' => '#fef3c7',
        ],
        'open' => [
            'label' => 'Dibuka',
            'color' => '#1d4ed8',
            'background' => '#dbeafe',
        ],
        'published' => [
            'label' => 'Dipublikasikan',
            'color' => '#047857',
            'background' => '#d1fae5',
        ],
        'closed' => [
            'label' => 'Ditutup',
            'color' => '#475569',
            'background' => '#e2e8f0',
        ],
    ];

    $currentStatus = $statusConfig[$period->status] ?? [
        'label' => ucfirst($period->status),
        'color' => '#475569',
        'background' => '#e2e8f0',
    ];
@endphp

<div style="max-width:1400px;margin:0 auto;">

    {{-- Header --}}
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:24px;">
        <div>
            <div style="font-size:13px;color:#64748b;margin-bottom:8px;">
                <a href="{{ route('admin.kpi-periods.index') }}"
                   style="color:#2563eb;text-decoration:none;">
                    Periode KPI
                </a>
                <span style="margin:0 8px;">/</span>
                Detail Periode
            </div>

            <h1 style="font-size:26px;font-weight:750;color:#172b4d;margin:0;">
                {{ $period->period_name }}
            </h1>

            <p style="font-size:14px;color:#64748b;margin:6px 0 0;">
                Detail dan ringkasan penilaian kinerja karyawan
            </p>
        </div>

        <a href="{{ route('admin.kpi-periods.index') }}"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border:1px solid #dbe2ea;border-radius:9px;background:#fff;color:#334155;text-decoration:none;font-size:13px;font-weight:600;">
            ← Kembali
        </a>
    </div>

        {{-- Period Status Management --}}
    <div style="background:#fff;border:1px solid #e5eaf0;border-radius:14px;padding:22px;margin-bottom:22px;">

        <div style="margin-bottom:16px;">
            <h2 style="font-size:16px;font-weight:700;color:#172b4d;margin:0;">
                Pengaturan Status Periode
            </h2>

            <p style="font-size:13px;color:#64748b;margin:5px 0 0;">
                Atur tahapan pelaksanaan periode KPI.
            </p>
        </div>

        @php
            $nextStatuses = [
                'draft' => [
                    'value' => 'open',
                    'label' => 'Buka Periode',
                    'description' => 'Izinkan proses penilaian KPI dimulai.',
                ],
                'open' => [
                    'value' => 'published',
                    'label' => 'Publikasikan Periode',
                    'description' => 'Publikasikan hasil penilaian KPI kepada karyawan.',
                ],
                'published' => [
                    'value' => 'closed',
                    'label' => 'Tutup Periode',
                    'description' => 'Akhiri periode KPI dan kunci pengelolaannya.',
                ],
            ];
        @endphp

        @if(isset($nextStatuses[$period->status]))
            <form
                method="POST"
                action="{{ route('admin.kpi-periods.update-status', $period->id) }}"
                onsubmit="return confirm('Apakah Anda yakin ingin mengubah status periode KPI ini?')"
            >
                @csrf
                @method('PATCH')

                <input
                    type="hidden"
                    name="status"
                    value="{{ $nextStatuses[$period->status]['value'] }}"
                >

                <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">

                    <div>
                        <div style="font-size:14px;font-weight:650;color:#334155;">
                            {{ $nextStatuses[$period->status]['label'] }}
                        </div>

                        <div style="font-size:12px;color:#64748b;margin-top:5px;">
                            {{ $nextStatuses[$period->status]['description'] }}
                        </div>
                    </div>

                    <button
                        type="submit"
                        style="background:#2563eb;color:#fff;border:0;border-radius:9px;padding:11px 18px;font-size:13px;font-weight:650;cursor:pointer;"
                    >
                        {{ $nextStatuses[$period->status]['label'] }}
                    </button>

                </div>
            </form>
        @else
            <div style="background:#f1f5f9;border-radius:9px;padding:14px;color:#475569;font-size:13px;">
                Periode ini sudah ditutup. Tidak tersedia perubahan status berikutnya.
            </div>
        @endif

    </div>

    {{-- Period Information --}}
    <div style="background:#fff;border:1px solid #e5eaf0;border-radius:14px;padding:24px;margin-bottom:22px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:22px;">
            <div>
                <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.6px;">
                    Informasi Periode
                </div>
                <div style="font-size:21px;font-weight:750;color:#172b4d;margin-top:8px;">
                    {{ $period->period_name }}
                </div>
            </div>

            <span style="display:inline-flex;align-items:center;padding:7px 13px;border-radius:20px;font-size:12px;font-weight:700;color:{{ $currentStatus['color'] }};background:{{ $currentStatus['background'] }};">
                {{ $currentStatus['label'] }}
            </span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;">
            <div>
                <div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Bulan</div>
                <div style="font-size:15px;font-weight:650;color:#334155;">
                    {{ \Carbon\Carbon::create()->month($period->month)->translatedFormat('F') }}
                </div>
            </div>

            <div>
                <div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Tahun</div>
                <div style="font-size:15px;font-weight:650;color:#334155;">
                    {{ $period->year }}
                </div>
            </div>

            <div>
                <div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Dibuat pada</div>
                <div style="font-size:15px;font-weight:650;color:#334155;">
                    {{ $period->created_at?->format('d M Y, H:i') ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics --}}
    <div style="margin-bottom:22px;">
        <h2 style="font-size:16px;font-weight:700;color:#172b4d;margin:0 0 14px;">
            Ringkasan Penilaian
        </h2>

        <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;">
            @php
                $statistics = [
                    [
                        'label' => 'Total Penilaian',
                        'value' => $assessmentStatistics['total'],
                        'color' => '#2563eb',
                        'background' => '#eff6ff',
                        'icon' => '▤',
                    ],
                    [
                        'label' => 'Draft',
                        'value' => $assessmentStatistics['draft'],
                        'color' => '#d97706',
                        'background' => '#fffbeb',
                        'icon' => '◷',
                    ],
                    [
                        'label' => 'Terverifikasi',
                        'value' => $assessmentStatistics['verified'],
                        'color' => '#0891b2',
                        'background' => '#ecfeff',
                        'icon' => '✓',
                    ],
                    [
                        'label' => 'Dipublikasikan',
                        'value' => $assessmentStatistics['published'],
                        'color' => '#059669',
                        'background' => '#ecfdf5',
                        'icon' => '↗',
                    ],
                ];
            @endphp

            @foreach ($statistics as $stat)
                <div style="background:#fff;border:1px solid #e5eaf0;border-radius:12px;padding:18px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                        <span style="font-size:12px;color:#64748b;font-weight:600;">
                            {{ $stat['label'] }}
                        </span>
                        <span style="width:32px;height:32px;border-radius:9px;background:{{ $stat['background'] }};color:{{ $stat['color'] }};display:flex;align-items:center;justify-content:center;font-size:17px;font-weight:700;">
                            {{ $stat['icon'] }}
                        </span>
                    </div>

                    <div style="font-size:28px;font-weight:750;color:#172b4d;">
                        {{ number_format($stat['value']) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Employee Information --}}
    {{-- Period Participants --}}
        <div style="background:#fff;border:1px solid #e5eaf0;border-radius:14px;padding:22px;margin-bottom:22px;">

            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
                <div>
                    <h2 style="font-size:16px;font-weight:700;color:#172b4d;margin:0;">
                        Peserta Periode KPI
                    </h2>

                    <p style="font-size:13px;color:#64748b;margin:5px 0 0;">
                        Kelola karyawan yang mengikuti penilaian KPI periode ini.
                    </p>
                </div>

                <a href="{{ route('admin.kpi-periods.participants.index', $period->id) }}"
                style="display:inline-flex;align-items:center;gap:7px;background:#2563eb;color:#fff;text-decoration:none;padding:10px 15px;border-radius:9px;font-size:12px;font-weight:650;">
                    + Kelola Peserta
                </a>
            </div>

            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">

                <div style="background:#f8fafc;border:1px solid #e8edf3;border-radius:11px;padding:18px;">
                    <div style="font-size:12px;color:#64748b;margin-bottom:8px;">
                        Peserta Terdaftar
                    </div>

                    <div style="font-size:28px;font-weight:750;color:#172b4d;">
                        {{ number_format($totalEmployees) }}
                    </div>

                    <div style="font-size:11px;color:#94a3b8;margin-top:4px;">
                        Karyawan aktif yang mengikuti periode ini
                    </div>
                </div>

                <div style="background:#eff6ff;border:1px solid #dbeafe;border-radius:11px;padding:18px;">
                    <div style="font-size:12px;color:#1d4ed8;margin-bottom:8px;">
                        Total Karyawan Aktif
                    </div>

                    <div style="font-size:28px;font-weight:750;color:#1d4ed8;">
                        {{ \App\Models\User::where('role', 'employee')->where('employment_status', 'active')->count() }}
                    </div>

                    <div style="font-size:11px;color:#3b82f6;margin-top:4px;">
                        Seluruh karyawan aktif dalam sistem
                    </div>
                </div>

            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:18px;padding-top:16px;border-top:1px solid #edf0f4;">

                <p style="font-size:12px;color:#64748b;margin:0;">
                    Peserta periode dapat ditentukan secara khusus sebelum penilaian dimulai.
                </p>

                <a href="{{ route('admin.kpi-import.index', ['periodId' => $period->id]) }}"
                style="display:inline-flex;align-items:center;gap:7px;background:#f1f5f9;color:#334155;text-decoration:none;padding:10px 15px;border-radius:9px;font-size:12px;font-weight:650;">
                    ↑ Import Excel KPI
                </a>

            </div>

        </div>

    {{-- Next Process --}}
    <div style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;padding:20px;">
        <div style="font-size:14px;font-weight:700;color:#334155;margin-bottom:6px;">
            Tahap Selanjutnya
        </div>
        <p style="font-size:13px;color:#64748b;line-height:1.6;margin:0;">
            Pastikan peserta periode sudah ditentukan sebelum membuka periode.
            Setelah periode dibuka, admin dapat mengimpor data KPI dari Excel,
            memverifikasi hasil penilaian, dan mempublikasikan hasil kepada karyawan.
        </p>
    </div>

</div>

<style>
    @media (max-width: 900px) {
        .period-detail-placeholder {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        div[style*="grid-template-columns:repeat(4"] {
            grid-template-columns:repeat(2,minmax(0,1fr)) !important;
        }

        div[style*="grid-template-columns:repeat(3"] {
            grid-template-columns:repeat(1,minmax(0,1fr)) !important;
        }
    }
</style>
@endsection
