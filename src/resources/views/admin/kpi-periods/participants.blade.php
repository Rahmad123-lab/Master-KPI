@extends('layouts.app')

@section('content')
<div style="max-width:1400px;margin:0 auto;">

    {{-- HEADER --}}
    <div style="margin-bottom:24px;">
        <div style="font-size:13px;color:#64748b;margin-bottom:8px;">
            <a href="{{ route('admin.kpi-periods.index') }}" style="color:#2563eb;text-decoration:none;">Periode KPI</a>
            <span style="margin:0 8px;">/</span>
            <a href="{{ route('admin.kpi-periods.show', $period->id) }}" style="color:#2563eb;text-decoration:none;">{{ $period->period_name }}</a>
            <span style="margin:0 8px;">/</span>
            Peserta
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">
            <div>
                <h1 style="font-size:26px;font-weight:750;color:#172b4d;margin:0;">Peserta KPI</h1>
                <p style="font-size:14px;color:#64748b;margin:6px 0 0;">
                    Pengelolaan peserta penilaian {{ $period->period_name }}
                </p>
            </div>

            <a href="{{ route('admin.kpi-periods.show', $period->id) }}"
               style="padding:10px 16px;border:1px solid #dbe2ea;border-radius:9px;background:#fff;color:#334155;text-decoration:none;font-size:13px;font-weight:600;">
                ← Kembali ke Detail Periode
            </a>
        </div>
    </div>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div style="padding:14px 16px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;color:#047857;font-size:13px;margin-bottom:18px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:14px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;color:#b91c1c;font-size:13px;margin-bottom:18px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:14px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;color:#b91c1c;font-size:13px;margin-bottom:18px;">
            <strong>Periksa kembali data yang dikirim:</strong>
            <ul style="margin:8px 0 0;padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTICS --}}
    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:22px;">
        @foreach([
            ['label'=>'Total Peserta','value'=>$statistics['total'],'color'=>'#2563eb','bg'=>'#eff6ff'],
            ['label'=>'Kendali & Pengukuran','value'=>$statistics['kendali'],'color'=>'#0891b2','bg'=>'#ecfeff'],
            ['label'=>'Maintenance Listrik','value'=>$statistics['maintenance'],'color'=>'#7c3aed','bg'=>'#f5f3ff'],
            ['label'=>'Belum Terdaftar','value'=>$statistics['available'],'color'=>'#d97706','bg'=>'#fffbeb'],
        ] as $stat)
            <div style="background:#fff;border:1px solid #e5eaf0;border-radius:12px;padding:18px;">
                <div style="font-size:12px;color:#64748b;font-weight:600;margin-bottom:12px;">
                    {{ $stat['label'] }}
                </div>
                <div style="font-size:27px;font-weight:750;color:#172b4d;">
                    {{ number_format($stat['value']) }}
                </div>
                <div style="width:32px;height:4px;border-radius:5px;background:{{ $stat['color'] }};margin-top:12px;"></div>
            </div>
        @endforeach
    </div>

    {{-- ADD PARTICIPANTS --}}
    <div style="background:#fff;border:1px solid #e5eaf0;border-radius:14px;padding:22px;margin-bottom:22px;">
        <div style="margin-bottom:18px;">
            <h2 style="font-size:16px;font-weight:700;color:#172b4d;margin:0;">
                Tambahkan Peserta
            </h2>
            <p style="font-size:13px;color:#64748b;margin:5px 0 0;">
                Pilih karyawan aktif yang akan mengikuti penilaian periode ini.
            </p>
        </div>

        @if($period->status === 'draft')
            <form action="{{ route('admin.kpi-periods.participants.store', $period->id) }}" method="POST">
                @csrf

                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:15px;">
                    <input type="text"
                           id="employeeSearch"
                           placeholder="Cari NIK atau nama karyawan..."
                           style="flex:1;min-width:220px;padding:11px 13px;border:1px solid #dbe2ea;border-radius:8px;font-size:13px;">

                    <select id="employeeDepartment"
                            style="min-width:210px;padding:11px 13px;border:1px solid #dbe2ea;border-radius:8px;font-size:13px;background:#fff;">
                        <option value="">Semua Departemen</option>
                        <option value="Kendali & Pengukuran">Kendali & Pengukuran</option>
                        <option value="Maintenance Listrik">Maintenance Listrik</option>
                    </select>

                    <button type="button" id="selectAllEmployees"
                            style="padding:10px 14px;background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;border-radius:8px;font-size:12px;font-weight:650;cursor:pointer;">
                        Pilih Semua
                    </button>
                </div>

                <div style="border:1px solid #e5eaf0;border-radius:10px;overflow:hidden;">
                    <div style="padding:12px 15px;background:#f8fafc;border-bottom:1px solid #e5eaf0;display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;font-weight:700;color:#475569;">
                            Karyawan tersedia
                        </span>
                        <span id="selectedCount" style="font-size:12px;color:#2563eb;font-weight:700;">
                            0 dipilih
                        </span>
                    </div>

                    <div id="employeeList" style="max-height:340px;overflow-y:auto;">
                        @forelse($availableEmployees as $employee)
                            <label class="employee-item"
                                   data-search="{{ strtolower($employee->nik.' '.$employee->name) }}"
                                   data-department="{{ $employee->department }}"
                                   style="display:flex;align-items:center;gap:12px;padding:13px 15px;border-bottom:1px solid #f1f5f9;cursor:pointer;">

                                <input type="checkbox"
                                       name="employee_ids[]"
                                       value="{{ $employee->id }}"
                                       class="employee-checkbox"
                                       style="width:16px;height:16px;accent-color:#2563eb;">

                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:13px;font-weight:650;color:#334155;">
                                        {{ $employee->name }}
                                    </div>
                                    <div style="font-size:11px;color:#94a3b8;margin-top:3px;">
                                        {{ $employee->nik }} · {{ $employee->position ?? '-' }}
                                    </div>
                                </div>

                                <span style="font-size:11px;color:#64748b;background:#f1f5f9;padding:5px 9px;border-radius:6px;">
                                    {{ $employee->department }}
                                </span>
                            </label>
                        @empty
                            <div style="padding:30px;text-align:center;color:#94a3b8;font-size:13px;">
                                Semua karyawan aktif sudah terdaftar sebagai peserta.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;">
                    <span style="font-size:12px;color:#94a3b8;">
                        Hanya karyawan aktif yang ditampilkan.
                    </span>

                    <button type="submit"
                            style="padding:11px 20px;background:#2563eb;color:#fff;border:0;border-radius:8px;font-size:13px;font-weight:650;cursor:pointer;">
                        + Tambahkan Peserta Terpilih
                    </button>
                </div>
            </form>
        @else
            <div style="padding:15px;background:#fffbeb;border:1px solid #fde68a;border-radius:9px;color:#92400e;font-size:13px;">
                Periode sudah tidak berstatus Draft. Penambahan peserta dinonaktifkan.
            </div>
        @endif
    </div>

    {{-- PARTICIPANT TABLE --}}
    <div style="background:#fff;border:1px solid #e5eaf0;border-radius:14px;padding:22px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
            <div>
                <h2 style="font-size:16px;font-weight:700;color:#172b4d;margin:0;">
                    Daftar Peserta Terdaftar
                </h2>
                <p style="font-size:13px;color:#64748b;margin:5px 0 0;">
                    Karyawan yang sudah masuk dalam periode penilaian.
                </p>
            </div>
            <span style="font-size:12px;font-weight:700;color:#2563eb;background:#eff6ff;padding:7px 11px;border-radius:20px;">
                {{ $statistics['total'] }} Peserta
            </span>
        </div>

        <form method="GET" action="{{ route('admin.kpi-periods.participants.index', $period->id) }}"
              style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;">

            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Cari NIK atau nama..."
                   style="flex:1;min-width:200px;padding:10px 12px;border:1px solid #dbe2ea;border-radius:8px;font-size:13px;">

            <select name="department"
                    style="min-width:210px;padding:10px 12px;border:1px solid #dbe2ea;border-radius:8px;background:#fff;font-size:13px;">
                <option value="">Semua Departemen</option>
                <option value="Kendali & Pengukuran" @selected($department === 'Kendali & Pengukuran')>Kendali & Pengukuran</option>
                <option value="Maintenance Listrik" @selected($department === 'Maintenance Listrik')>Maintenance Listrik</option>
            </select>

            <button type="submit"
                    style="padding:10px 17px;background:#172b4d;color:#fff;border:0;border-radius:8px;font-size:12px;font-weight:650;cursor:pointer;">
                Filter
            </button>

            <a href="{{ route('admin.kpi-periods.participants.index', $period->id) }}"
               style="padding:10px 14px;border:1px solid #dbe2ea;border-radius:8px;color:#64748b;text-decoration:none;font-size:12px;">
                Reset
            </a>
        </form>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:700px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:12px;text-align:left;font-size:11px;color:#64748b;">NO</th>
                        <th style="padding:12px;text-align:left;font-size:11px;color:#64748b;">NIK</th>
                        <th style="padding:12px;text-align:left;font-size:11px;color:#64748b;">NAMA KARYAWAN</th>
                        <th style="padding:12px;text-align:left;font-size:11px;color:#64748b;">DEPARTEMEN</th>
                        <th style="padding:12px;text-align:left;font-size:11px;color:#64748b;">JABATAN</th>
                        <th style="padding:12px;text-align:center;font-size:11px;color:#64748b;">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($participants as $index => $employee)
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:13px 12px;font-size:12px;color:#64748b;">
                                {{ $participants->firstItem() + $index }}
                            </td>
                            <td style="padding:13px 12px;font-size:12px;color:#475569;">
                                {{ $employee->nik }}
                            </td>
                            <td style="padding:13px 12px;font-size:13px;font-weight:650;color:#334155;">
                                {{ $employee->name }}
                            </td>
                            <td style="padding:13px 12px;font-size:12px;color:#64748b;">
                                {{ $employee->department }}
                            </td>
                            <td style="padding:13px 12px;font-size:12px;color:#64748b;">
                                {{ $employee->position ?? '-' }}
                            </td>
                            <td style="padding:13px 12px;text-align:center;">
                                @if($period->status === 'draft')
                                    <form method="POST"
                                          action="{{ route('admin.kpi-periods.participants.destroy', [$period->id, $employee->kpiPeriodParticipants->firstWhere('kpi_period_id', $period->id)->id]) }}"
                                          onsubmit="return confirm('Hapus {{ addslashes($employee->name) }} dari peserta periode ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="padding:7px 11px;border:1px solid #fecaca;background:#fef2f2;color:#dc2626;border-radius:7px;font-size:11px;font-weight:650;cursor:pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size:11px;color:#94a3b8;">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:35px;text-align:center;color:#94a3b8;font-size:13px;">
                                Belum ada peserta terdaftar pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:18px;">
            {{ $participants->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('employeeSearch');
    const department = document.getElementById('employeeDepartment');
    const items = document.querySelectorAll('.employee-item');
    const checkboxes = document.querySelectorAll('.employee-checkbox');
    const selectAll = document.getElementById('selectAllEmployees');
    const selectedCount = document.getElementById('selectedCount');

    function updateList() {
        const keyword = search.value.toLowerCase().trim();
        const selectedDepartment = department.value;

        items.forEach(item => {
            const matchesSearch = item.dataset.search.includes(keyword);
            const matchesDepartment = !selectedDepartment ||
                item.dataset.department === selectedDepartment;

            item.style.display = matchesSearch && matchesDepartment ? 'flex' : 'none';
        });
    }

    function updateCount() {
        const count = document.querySelectorAll('.employee-checkbox:checked').length;
        selectedCount.textContent = count + ' dipilih';
    }

    search.addEventListener('input', updateList);
    department.addEventListener('change', updateList);

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateCount);
    });

    selectAll.addEventListener('click', function () {
        const visibleItems = Array.from(items).filter(item => item.style.display !== 'none');
        const allSelected = visibleItems.every(item =>
            item.querySelector('.employee-checkbox').checked
        );

        visibleItems.forEach(item => {
            item.querySelector('.employee-checkbox').checked = !allSelected;
        });

        updateCount();
        selectAll.textContent = allSelected ? 'Pilih Semua' : 'Batalkan Pilihan';
    });
});
</script>

<style>
@media (max-width: 900px) {
    div[style*="grid-template-columns:repeat(4"] {
        grid-template-columns:repeat(2,minmax(0,1fr)) !important;
    }
}

@media (max-width: 520px) {
    div[style*="grid-template-columns:repeat(4"] {
        grid-template-columns:1fr !important;
    }
}
</style>
@endsection
